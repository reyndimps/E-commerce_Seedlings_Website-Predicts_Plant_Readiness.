<?php

namespace App\Http\Controllers;

use App\Models\BatchAlert;
use App\Models\Plant;
use App\Models\Payment;
use App\Models\RemovedPlantHistory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Validator;

class PlantController extends Controller
{
    public function index(Request $request)
    {
        $query = Plant::query()->orderBy('created_at', 'desc');
        if ($request->boolean('archived')) {
            $query->onlyTrashed();
        }
        $plants = $query->paginate(7);

        return response()->json([
            'success' => true,
            'plants' => $plants
        ])->header('Access-Control-Allow-Origin', '*')
          ->header('Access-Control-Allow-Methods', 'GET, POST, PUT, DELETE, OPTIONS')
          ->header('Access-Control-Allow-Headers', 'Content-Type, Accept, Authorization');
    }

    public function archive($id)
    {
        try {
            $plant = Plant::findOrFail($id);
            $plant->delete(); // soft delete
            return response()->json(['success' => true, 'message' => 'Plant archived']);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }

    public function restore($id)
    {
        try {
            $plant = Plant::withTrashed()->findOrFail($id);
            $plant->restore();
            return response()->json(['success' => true, 'message' => 'Plant restored']);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }

    public function getAllPlants()
    {
        // Fetch all plants
        $plants = Plant::orderBy('created_at', 'desc')->get();

        // Preload claimed payments to compute sold quantities from picked-up reservations
        $claimedPayments = Payment::where('status', 'claimed')->get();

        // Compute sold count per plant from verified reservations
        foreach ($plants as $plant) {
            $soldFromPayments = 0;

            foreach ($claimedPayments as $payment) {
                $reserved = $payment->reserved_plants ?? [];
                if (is_string($reserved)) {
                    $reserved = json_decode($reserved, true) ?: [];
                }

                if (!is_array($reserved)) {
                    continue;
                }

                foreach ($reserved as $item) {
                    if (isset($item['id']) && (int)$item['id'] === (int)$plant->id) {
                        $qty = isset($item['quantity']) ? (int)$item['quantity'] : 0;
                        $soldFromPayments += $qty;
                    }
                }
            }

            // Expose computed fields on the model for the API response
            $plant->sold_from_payments = $soldFromPayments;
            // Resolve image URL similar to nursery/progress pages
            if ($plant->image) {
                if (Str::startsWith($plant->image, ['http://', 'https://', '//'])) {
                    $plant->image_url = $plant->image;
                } elseif (Storage::disk('public')->exists($plant->image)) {
                    // storage/app/public -> /storage/...
                    $plant->image_url = Storage::url($plant->image);
                } elseif (file_exists(public_path($plant->image))) {
                    // public/images/... (like inventory page)
                    $plant->image_url = asset($plant->image);
                } else {
                    $plant->image_url = asset($plant->image);
                }
            } else {
                $plant->image_url = null;
            }
        }

        return response()->json([
            'success' => true,
            'plants' => $plants
        ])->header('Access-Control-Allow-Origin', '*')
          ->header('Access-Control-Allow-Methods', 'GET, POST, PUT, DELETE, OPTIONS')
          ->header('Access-Control-Allow-Headers', 'Content-Type, Accept, Authorization');
    }

    public function getPlantsWithProgress()
    {
        try {
            // Get all plants with their latest progress data in a single query
            $plants = Plant::with(['plantProgress' => function($query) {
                $query->orderBy('created_at', 'desc')->limit(1);
            }])->orderBy('created_at', 'desc')->get();

            // Transform the data to include progress information
            $plantsWithProgress = $plants->map(function($plant) {
                $latestProgress = $plant->plantProgress->first();
                
                return [
                    'id' => $plant->id,
                    'seed_type' => $plant->seed_type,
                    'varieties' => $plant->varieties,
                    'price' => $plant->price,
                    'stock' => $plant->stock,
                    'display_stock' => $plant->display_stock,
                    'image' => $plant->image,
                    'status' => $plant->status,
                    'date_planted' => $plant->date_planted,
                    'batch_number' => $plant->batch_number,
                    'expected_date' => $plant->expected_date,
                    'created_at' => $plant->created_at,
                    'updated_at' => $plant->updated_at,
                    // Latest progress data
                    'latest_height' => $latestProgress ? $latestProgress->height : 0,
                    'latest_soil_type' => $latestProgress ? $latestProgress->soil_type : 'Not set',
                    'latest_watering_frequency' => $latestProgress ? $latestProgress->watering_frequency : 'Not set',
                    'latest_fertilizer_type' => $latestProgress ? $latestProgress->fertilizer_type : 'Not set',
                    'last_progress_update' => $latestProgress ? $latestProgress->record_date : null,
                ];
            });

            return response()->json([
                'success' => true,
                'plants' => $plantsWithProgress
            ])->header('Access-Control-Allow-Origin', '*')
              ->header('Access-Control-Allow-Methods', 'GET, POST, PUT, DELETE, OPTIONS')
              ->header('Access-Control-Allow-Headers', 'Content-Type, Accept, Authorization');
        } catch (\Exception $e) {
            \Log::error('Error fetching plants with progress: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Failed to fetch plants with progress data'
            ], 500);
        }
    }

    public function store(Request $request)
    {
        // Debug: Log the incoming request data
        \Log::info('Plant store request data:', $request->all());
        
        $validator = Validator::make($request->all(), [
            'seed_type' => 'required|string|max:255',
            'varieties' => 'required|string|max:100',
            'soil_type' => 'required|string|max:255',
            'price' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'display_stock' => 'nullable|integer|min:0',
            'description' => 'nullable|string',
            // image can be uploaded file OR a static asset path provided via image_path
            'image' => 'nullable',
            'image_path' => 'nullable|string|max:255',
            'date_planted' => 'required|date' // Always required for new plants
        ]);

        if ($validator->fails()) {
            \Log::error('Plant validation failed:', $validator->errors()->toArray());
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            // Generate batch number automatically
            $batchNumber = Plant::generateBatchNumber($request->seed_type);
            
            $data = [
                'seed_type' => $request->seed_type,
                'varieties' => $request->varieties,
                'soil_type' => $request->soil_type,
                'price' => $request->price,
                'stock' => $request->stock,
                'status' => 'Not Available', // Force default on create
                'date_planted' => $request->date_planted,
                'batch_number' => $batchNumber,
                'description' => $request->description
            ];

            // Handle image upload or provided asset path
            if ($request->hasFile('image')) {
                $image = $request->file('image');
                $imageName = time() . '_' . $image->getClientOriginalName();
                $imagePath = $image->storeAs('plants', $imageName, 'public');
                $data['image'] = $imagePath;
            } elseif ($request->filled('image_path')) {
                // Store provided relative path (e.g., images/mango-fruit.png)
                $data['image'] = $request->input('image_path');
            }

            $plant = Plant::create($data);

            \Log::info('Plant created successfully:', $plant->toArray());

            return response()->json([
                'success' => true,
                'plant' => $plant,
                'message' => 'Plant added successfully'
            ], 201)->header('Access-Control-Allow-Origin', '*')
                    ->header('Access-Control-Allow-Methods', 'GET, POST, PUT, DELETE, OPTIONS')
                    ->header('Access-Control-Allow-Headers', 'Content-Type, Accept, Authorization');

        } catch (\Exception $e) {
            \Log::error('Plant creation failed:', ['error' => $e->getMessage(), 'trace' => $e->getTraceAsString()]);
            return response()->json([
                'success' => false,
                'message' => 'Failed to create plant: ' . $e->getMessage()
            ], 500)->header('Access-Control-Allow-Origin', '*')
                    ->header('Access-Control-Allow-Methods', 'GET, POST, PUT, DELETE, OPTIONS')
                    ->header('Access-Control-Allow-Headers', 'Content-Type, Accept, Authorization');
        }
    }

    public function show($id)
    {
        $plant = Plant::findOrFail($id);

        return response()->json([
            'success' => true,
            'plant' => $plant
        ])->header('Access-Control-Allow-Origin', '*')
          ->header('Access-Control-Allow-Methods', 'GET, POST, PUT, DELETE, OPTIONS')
          ->header('Access-Control-Allow-Headers', 'Content-Type, Accept, Authorization');
    }

    public function update(Request $request, $id)
    {
        $plant = Plant::findOrFail($id);

        $validator = Validator::make($request->all(), [
            'seed_type' => 'required|string|max:255',
            'varieties' => 'required|string|max:100',
            'soil_type' => 'required|string|max:255',
            'price' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'display_stock' => 'nullable|integer|min:0',
            'description' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'status' => 'nullable|string|in:Available,Limited Stock,Out of Stock,Not Available,Grafted,Sold',
            'date_planted' => 'required|date' // Always required
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            $data = [
                'seed_type' => $request->seed_type,
                'varieties' => $request->varieties,
                'soil_type' => $request->soil_type,
                'price' => $request->price,
                'stock' => $request->stock,
                'status' => $request->status ?? 'Not Available', // Default to "Not Available"
                'date_planted' => $request->date_planted,
                'description' => $request->description,
                'expected_date' => $request->expected_date ?? null
            ];

            // Handle image upload
            if ($request->hasFile('image')) {
                // Delete old image if exists
                if ($plant->image) {
                    Storage::disk('public')->delete($plant->image);
                }
                
                $image = $request->file('image');
                $imageName = time() . '_' . $image->getClientOriginalName();
                $imagePath = $image->storeAs('plants', $imageName, 'public');
                $data['image'] = $imagePath;
            }

            $plant->update($data);

            return response()->json([
                'success' => true,
                'plant' => $plant,
                'message' => 'Plant updated successfully'
            ])->header('Access-Control-Allow-Origin', '*')
              ->header('Access-Control-Allow-Methods', 'GET, POST, PUT, DELETE, OPTIONS')
              ->header('Access-Control-Allow-Headers', 'Content-Type, Accept, Authorization');

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to update plant: ' . $e->getMessage()
            ], 500)->header('Access-Control-Allow-Origin', '*')
                    ->header('Access-Control-Allow-Methods', 'GET, POST, PUT, DELETE, OPTIONS')
                    ->header('Access-Control-Allow-Headers', 'Content-Type, Accept, Authorization');
        }
    }

    // Handle PUT requests with file uploads
    public function updateWithFile(Request $request, $id)
    {
        return $this->update($request, $id);
    }

    public function destroy($id)
    {
        try {
            $plant = Plant::findOrFail($id);
            
            // Check if there are any predictions using this seed type
            if ($plant->predictions()->count() > 0) {
                return response()->json([
                    'success' => false,
                    'message' => 'Cannot delete plant: It has associated predictions'
                ], 422)->header('Access-Control-Allow-Origin', '*')
                        ->header('Access-Control-Allow-Methods', 'GET, POST, PUT, DELETE, OPTIONS')
                        ->header('Access-Control-Allow-Headers', 'Content-Type, Accept, Authorization');
            }
            
            // Delete image if exists
            if ($plant->image) {
                Storage::disk('public')->delete($plant->image);
            }
            
            $plant->delete();

            return response()->json([
                'success' => true,
                'message' => 'Plant deleted successfully'
            ])->header('Access-Control-Allow-Origin', '*')
              ->header('Access-Control-Allow-Methods', 'GET, POST, PUT, DELETE, OPTIONS')
              ->header('Access-Control-Allow-Headers', 'Content-Type, Accept, Authorization');

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to delete plant: ' . $e->getMessage()
            ], 500)->header('Access-Control-Allow-Origin', '*')
                    ->header('Access-Control-Allow-Methods', 'GET, POST, PUT, DELETE, OPTIONS')
                    ->header('Access-Control-Allow-Headers', 'Content-Type, Accept, Authorization');
        }
    }


    public function getVarieties()
    {
        $varieties = Plant::select('varieties')
            ->distinct()
            ->pluck('varieties');

        return response()->json([
            'success' => true,
            'varieties' => $varieties
        ])->header('Access-Control-Allow-Origin', '*')
          ->header('Access-Control-Allow-Methods', 'GET, POST, PUT, DELETE, OPTIONS')
          ->header('Access-Control-Allow-Headers', 'Content-Type, Accept, Authorization');
    }

    public function updateBatch(Request $request)
    {
        try {
            \Log::info('UpdateBatch called with data:', $request->all());
            
            $validator = Validator::make($request->all(), [
                'batch_number' => 'required|string',
                'dead_plants_count' => 'required|integer|min:0',
                'plant_status' => 'required|string|in:available,not_available',
                'height' => 'nullable|numeric|min:0',
                'fertilizer_type' => 'nullable|string',
                'soil_type' => 'nullable|string',
                'notes' => 'nullable|string'
            ]);

            if ($validator->fails()) {
                \Log::error('Validation failed:', $validator->errors()->toArray());
                return response()->json([
                    'success' => false,
                    'errors' => $validator->errors()
                ], 422);
            }

            // Find all plants in the batch
            $plants = Plant::where('batch_number', $request->batch_number)->get();
            \Log::info('Found plants for batch ' . $request->batch_number . ':', $plants->toArray());
            
            if ($plants->isEmpty()) {
                return response()->json([
                    'success' => false,
                    'message' => 'No plants found for batch: ' . $request->batch_number
                ], 404);
            }

            // Log removed plants if any dead plants were reported
            if ($request->dead_plants_count > 0 && $plants->isNotEmpty()) {
                $firstPlant = $plants->first();
                
                // Determine current stage based on plant data
                $currentStage = $this->determineCurrentStage($firstPlant);
                
                \App\Models\RemovedPlantHistory::create([
                    'batch_number' => $request->batch_number,
                    'plant_type' => $firstPlant->seed_type,
                    'quantity' => $request->dead_plants_count,
                    'stage' => $currentStage,
                    'removed_date' => now()
                ]);
                
                \Log::info('Logged removed plants to history', [
                    'batch' => $request->batch_number,
                    'quantity' => $request->dead_plants_count
                ]);
            }

            // Update each plant in the batch
            foreach ($plants as $plant) {
                // Calculate new stock after deducting dead plants
                $newStock = max(0, $plant->stock - $request->dead_plants_count);
                
                // Update plant status and stock
                $plant->update([
                    'status' => $request->plant_status === 'available' ? 'Available' : 'Not Available',
                    'stock' => $newStock
                ]);

                // Create a new progress record if there are updates
                if ($request->height || $request->fertilizer_type || $request->soil_type) {
                    $plant->plantProgress()->create([
                        'height' => $request->height,
                        'fertilizer_type' => $request->fertilizer_type,
                        'soil_type' => $request->soil_type,
                        'notes' => $request->notes,
                        'record_date' => now()
                    ]);
                }
            }

            return response()->json([
                'success' => true,
                'message' => 'Batch updated successfully',
                'updated_plants' => $plants->count(),
                'dead_plants_deducted' => $request->dead_plants_count
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to update batch: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Mark all plants in a batch as grafted
     */
    public function markBatchAsGrafted($batchNumber)
    {
        try {
            // Find all plants in the batch
            $plants = Plant::where('batch_number', $batchNumber)->get();
            
            if ($plants->isEmpty()) {
                return response()->json([
                    'success' => false,
                    'message' => 'No plants found for batch: ' . $batchNumber
                ], 404);
            }

            // Update all plants in the batch to "Grafted" status
            $updatedCount = Plant::where('batch_number', $batchNumber)
                ->update(['status' => 'Grafted']);

            return response()->json([
                'success' => true,
                'message' => "Batch {$batchNumber} has been marked as grafted successfully",
                'updated_plants' => $updatedCount
            ]);

        } catch (\Exception $e) {
            \Log::error('Error marking batch as grafted:', [
                'batch_number' => $batchNumber,
                'error' => $e->getMessage()
            ]);
            
            return response()->json([
                'success' => false,
                'message' => 'Failed to mark batch as grafted: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Mark all plants in a batch as sold
     */
    public function markBatchAsSold($batchNumber)
    {
        try {
            // Find all plants in the batch
            $plants = Plant::where('batch_number', $batchNumber)->get();
            
            if ($plants->isEmpty()) {
                return response()->json([
                    'success' => false,
                    'message' => 'No plants found for batch: ' . $batchNumber
                ], 404);
            }

            // Update all plants in the batch to "Sold" status and set stock to 0
            $updatedCount = Plant::where('batch_number', $batchNumber)
                ->update([
                    'status' => 'Sold',
                    'stock' => 0,
                    'display_stock' => 0
                ]);

            return response()->json([
                'success' => true,
                'message' => "Batch {$batchNumber} has been marked as sold successfully",
                'updated_plants' => $updatedCount
            ]);

        } catch (\Exception $e) {
            \Log::error('Error marking batch as sold:', [
                'batch_number' => $batchNumber,
                'error' => $e->getMessage()
            ]);
            
            return response()->json([
                'success' => false,
                'message' => 'Failed to mark batch as sold: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Determine the current growth stage based on plant data
     */
    private function determineCurrentStage($plant)
    {
        // Get the latest progress record to determine stage
        $latestProgress = $plant->plantProgress()->latest('record_date')->first();
        
        if ($latestProgress && $latestProgress->height) {
            $height = $latestProgress->height;
            $ageWeeks = $plant->date_planted ? 
                now()->diffInWeeks($plant->date_planted) : 0;
            
            // Simple stage determination based on height and age
            if ($height < 2) {
                return 'Seed Preparation';
            } elseif ($height < 4) {
                return 'Germination';
            } elseif ($height < 6) {
                return 'Cotyledon Stage';
            } elseif ($height < 8) {
                return 'First True Leaves';
            } elseif ($height < 12) {
                return 'Seedling Establishment';
            } elseif ($height < 20) {
                return 'Vegetative Growth';
            } elseif ($height < 28) {
                return 'Stem Thickening';
            } elseif ($height < 35) {
                return 'Grafting Ready';
            } else {
                return 'Market Ready';
            }
        }
        
        // Default stage if no progress data
        return 'Growing';
    }

    /**
     * Update inventory fields (sold, rejected, dead)
     */
    public function updateInventory(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'batch_number' => 'required|string',
            'plants_sold' => 'required|integer|min:0',
            'plants_rejected' => 'required|integer|min:0',
            'plants_dead' => 'required|integer|min:0'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            // Find all plants in the batch
            $plants = Plant::where('batch_number', $request->batch_number)->get();
            
            if ($plants->isEmpty()) {
                return response()->json([
                    'success' => false,
                    'message' => 'No plants found for batch: ' . $request->batch_number
                ], 404);
            }

            // Track previous values (use first plant as representative for batch-level counters)
            $baseline = $plants->first();
            $previousDead = (int) ($baseline->plants_dead ?? 0);
            $previousRejected = (int) ($baseline->plants_rejected ?? 0);
            $previousSold = (int) ($baseline->plants_sold ?? 0);

            // Compute removal delta (do not let stock increase if counts go down)
            $newRemoved = (int) $request->plants_dead + (int) $request->plants_rejected + (int) $request->plants_sold;
            $previousRemoved = $previousDead + $previousRejected + $previousSold;
            $deltaRemoved = $newRemoved - $previousRemoved;
            $newStock = max(0, (int) $baseline->stock - max(0, $deltaRemoved));

            // Update inventory fields and stock for all plants in the batch
            Plant::where('batch_number', $request->batch_number)
                ->update([
                    'stock' => $newStock,
                    'plants_sold' => $request->plants_sold,
                    'plants_rejected' => $request->plants_rejected,
                    'plants_dead' => $request->plants_dead
                ]);

            // Auto-create an alert when sold count reaches milestones (e.g., 10, 20, 30...)
            $newSold = (int) $request->plants_sold;
            if ($newSold > $previousSold) {
                $threshold = 10;
                $nextMilestone = ((int) floor($previousSold / $threshold) + 1) * $threshold;
                for ($milestone = $nextMilestone; $milestone <= $newSold; $milestone += $threshold) {
                    BatchAlert::create([
                        'kind' => 'space',
                        'batch_number' => (string) $request->batch_number,
                        'seed_type' => $baseline->seed_type ?? null,
                        'message' => 'Batch ' . (string) $request->batch_number . ' • ' . ($baseline->seed_type ?? '') . ' has ' . $milestone . ' new spaces available for planting',
                    ]);
                }
            }

            // Persist removal history for any newly marked dead plants
            $deadDelta = max(0, (int) $request->plants_dead - $previousDead);
            if ($deadDelta > 0) {
                RemovedPlantHistory::create([
                    'batch_number' => $request->batch_number,
                    'plant_type' => $baseline->seed_type ?? 'Unknown',
                    'quantity' => $deadDelta,
                    'stage' => 'Dead',
                    'removed_date' => now()->toDateString(),
                ]);
            }

            // Persist history for newly rejected plants (optional but useful for audit)
            $rejectedDelta = max(0, (int) $request->plants_rejected - $previousRejected);
            if ($rejectedDelta > 0) {
                RemovedPlantHistory::create([
                    'batch_number' => $request->batch_number,
                    'plant_type' => $baseline->seed_type ?? 'Unknown',
                    'quantity' => $rejectedDelta,
                    'stage' => 'Rejected',
                    'removed_date' => now()->toDateString(),
                ]);
            }

            return response()->json([
                'success' => true,
                'message' => 'Inventory updated successfully',
                'updated_plants' => $plants->count(),
                'stock' => $newStock
            ]);

        } catch (\Exception $e) {
            \Log::error('Error updating inventory:', [
                'batch_number' => $request->batch_number,
                'error' => $e->getMessage()
            ]);
            
            return response()->json([
                'success' => false,
                'message' => 'Failed to update inventory: ' . $e->getMessage()
            ], 500);
        }
    }
} 