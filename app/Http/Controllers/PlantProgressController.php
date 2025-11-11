<?php

namespace App\Http\Controllers;

use App\Models\Plant;
use App\Models\PlantProgress;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Log;

class PlantProgressController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $progress = PlantProgress::with('plant')
            ->orderBy('record_date', 'desc')
            ->paginate(15);

        return response()->json([
            'success' => true,
            'progress' => $progress
        ]);
    }

    /**
     * Get all progress records with plant data for logs page (optimized)
     */
    public function getAllWithPlants()
    {
        try {
            $progress = PlantProgress::with('plant')
                ->whereHas('plant') // Only get progress records that have an associated plant
                ->orderBy('record_date', 'desc')
                ->orderBy('created_at', 'desc')
                ->get();

            // Transform the data to match the expected format
            $logs = $progress->map(function($progressRecord) {
                return [
                    'plant' => [
                        'id' => $progressRecord->plant->id,
                        'seed_type' => $progressRecord->plant->seed_type,
                        'batch_number' => $progressRecord->plant->batch_number,
                        'image' => $progressRecord->plant->image
                    ],
                    'p' => [
                        'id' => $progressRecord->id,
                        'record_date' => $progressRecord->record_date,
                        'height' => $progressRecord->height,
                        'fertilizer_type' => $progressRecord->fertilizer_type,
                        'created_at' => $progressRecord->created_at
                    ]
                ];
            });

            return response()->json([
                'success' => true,
                'logs' => $logs
            ]);
        } catch (\Exception $e) {
            \Log::error('Error fetching progress logs: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Failed to fetch progress logs'
            ], 500);
        }
    }

    /**
     * Get progress records grouped by batch number.
     */
    public function getByBatch($batchNumber = null)
    {
        $query = PlantProgress::with('plant');
        
        if ($batchNumber) {
            $query->whereHas('plant', function($q) use ($batchNumber) {
                $q->where('batch_number', $batchNumber);
            });
        }
        
        $progress = $query->orderBy('record_date', 'desc')->get();
        
        return response()->json([
            'success' => true,
            'progress' => $progress
        ]);
    }

    /**
     * Get all unique batch numbers with their progress summary.
     */
    public function getBatchSummary()
    {
        $batches = Plant::select('batch_number', 'seed_type', 'plant_type')
            ->whereNotNull('batch_number')
            ->withCount(['plantProgress as total_records'])
            ->with(['plantProgress' => function($query) {
                $query->latest('record_date');
            }])
            ->get()
            ->map(function($plant) {
                $latestProgress = $plant->plantProgress->first();
                return [
                    'batch_number' => $plant->batch_number,
                    'seed_type' => $plant->seed_type,
                    'plant_type' => $plant->plant_type,
                    'total_records' => $plant->total_records,
                    'latest_height' => $latestProgress ? $latestProgress->height : null,
                    'latest_record_date' => $latestProgress ? $latestProgress->record_date : null,
                    'plant_id' => $plant->id
                ];
            });

        return response()->json([
            'success' => true,
            'batches' => $batches
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'plant_id' => 'required|exists:plants,id',
            'record_date' => 'required|date',
            'height' => 'nullable|numeric|min:0|max:999.99',
            'fertilizer_type' => 'nullable|string|max:100'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            // Check if a progress record already exists for this plant on this date
            $existingProgress = PlantProgress::where('plant_id', $request->plant_id)
                ->where('record_date', $request->record_date)
                ->first();

            if ($existingProgress) {
                // Update existing record instead of creating duplicate
                $existingProgress->update($request->only([
                    'height', 'fertilizer_type'
                ]));

                return response()->json([
                    'success' => true,
                    'progress' => $existingProgress->load('plant'),
                    'message' => 'Progress record updated successfully (duplicate prevented)',
                    'is_update' => true
                ], 200);
            }

            // Create new record if no duplicate exists
            $progress = PlantProgress::create($request->all());

            return response()->json([
                'success' => true,
                'progress' => $progress->load('plant'),
                'message' => 'Progress record created successfully',
                'is_update' => false
            ], 201);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to create progress record: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        $progress = PlantProgress::with('plant')->findOrFail($id);

        return response()->json([
            'success' => true,
            'progress' => $progress
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $progress = PlantProgress::findOrFail($id);

        $validator = Validator::make($request->all(), [
            'record_date' => 'sometimes|required|date',
            'height' => 'nullable|numeric|min:0|max:999.99',
            'fertilizer_type' => 'nullable|string|max:100'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            $progress->update($request->all());

            return response()->json([
                'success' => true,
                'progress' => $progress->load('plant'),
                'message' => 'Progress record updated successfully'
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to update progress record: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        try {
            $progress = PlantProgress::findOrFail($id);
            $progress->delete();

            return response()->json([
                'success' => true,
                'message' => 'Progress record deleted successfully'
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to delete progress record: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get progress records for a specific plant.
     */
    public function getForPlant($plantId)
    {
        $progress = PlantProgress::where('plant_id', $plantId)
            ->with('plant')
            ->orderBy('record_date', 'desc')
            ->orderBy('created_at', 'desc')
            ->get();

        return response()->json([
            'success' => true,
            'progress' => $progress
        ]);
    }

    /**
     * Get the latest progress record for a plant.
     */
    public function getLatest($plantId)
    {
        $latest = PlantProgress::where('plant_id', $plantId)
            ->with('plant')
            ->latest('record_date')
            ->first();

        return response()->json([
            'success' => true,
            'latest' => $latest
        ]);
    }

    /**
     * Get progress statistics for a plant.
     */
    public function getStatistics($plantId)
    {
        $progress = PlantProgress::where('plant_id', $plantId)
            ->orderBy('record_date', 'asc')
            ->get();

        if ($progress->isEmpty()) {
            return response()->json([
                'success' => true,
                'statistics' => [
                    'total_records' => 0,
                    'latest_height' => 0,
                    'latest_health_status' => null,
                    'growth_trend' => 'No data',
                    'average_growth_rate' => 0
                ]
            ]);
        }

        $latest = $progress->first();
        $first = $progress->last();
        
        $totalDays = $first->record_date->diffInDays($latest->record_date);
        $heightGrowth = $latest->height - $first->height;
        $averageGrowthRate = $totalDays > 0 ? $heightGrowth / $totalDays : 0;

        $statistics = [
            'total_records' => $progress->count(),
            'latest_height' => $latest->height ?? 0,
            'latest_health_status' => $latest->health_status,
            'growth_trend' => $averageGrowthRate > 0 ? 'Growing' : ($averageGrowthRate < 0 ? 'Declining' : 'Stable'),
            'average_growth_rate' => round($averageGrowthRate, 2)
        ];

        return response()->json([
            'success' => true,
            'statistics' => $statistics
        ]);
    }

    /**
     * Get expected weekly height timeline from the dataset CSV for a specific plant.
     * Builds Week 1..currentWeek based on plant.date_planted.
     */
    public function getExpectedTimeline($plantId)
    {
        try {
            $plant = Plant::findOrFail($plantId);

            $seedType = (string) ($plant->seed_type ?? '');
            $soilType = (string) ($plant->soil_type ?? '');

            $normalizeSeed = function ($value) {
                $v = strtolower(trim((string) $value));
                return $v;
            };

            $normalizeSoil = function ($value) {
                $v = strtolower(trim((string) $value));
                $v = str_replace([' soil'], [''], $v);
                $v = preg_replace('/\s+/', ' ', $v);
                return trim($v);
            };

            $seedKey = $normalizeSeed($seedType);
            $soilKey = $normalizeSoil($soilType);

            if (!$plant->date_planted) {
                return response()->json([
                    'success' => false,
                    'message' => 'Plant has no date_planted set.'
                ], 422);
            }

            $plantedDate = $plant->date_planted instanceof \DateTimeInterface
                ? $plant->date_planted
                : new \DateTime((string) $plant->date_planted);

            $today = new \DateTime('today');
            $planted = new \DateTime($plantedDate->format('Y-m-d'));
            $diffDays = max(0, (int) $planted->diff($today)->format('%a'));
            $currentWeek = max(1, (int) ceil($diffDays / 7));

            $datasetPath = storage_path('app/plant_readiness_dataset.csv');
            if (!file_exists($datasetPath)) {
                return response()->json([
                    'success' => false,
                    'message' => 'Dataset not found: ' . $datasetPath
                ], 500);
            }

            $handle = fopen($datasetPath, 'r');
            if ($handle === false) {
                return response()->json([
                    'success' => false,
                    'message' => 'Unable to open dataset.'
                ], 500);
            }

            $headers = fgetcsv($handle);
            if (!$headers || !is_array($headers)) {
                fclose($handle);
                return response()->json([
                    'success' => false,
                    'message' => 'Dataset headers missing or invalid.'
                ], 500);
            }

            $headerIndex = array_flip($headers);
            foreach (['Seed_Type', 'Soil_Type', 'Age_Weeks', 'Avg_Height_in'] as $required) {
                if (!array_key_exists($required, $headerIndex)) {
                    fclose($handle);
                    return response()->json([
                        'success' => false,
                        'message' => 'Dataset missing required column: ' . $required
                    ], 500);
                }
            }

            $expectedByWeek = [];
            $expectedByWeekSeedOnly = [];
            while (($row = fgetcsv($handle)) !== false) {
                if (count($row) < count($headers)) {
                    continue;
                }

                $rowSeedRaw = (string) ($row[$headerIndex['Seed_Type']] ?? '');
                $rowSoilRaw = (string) ($row[$headerIndex['Soil_Type']] ?? '');
                $rowSeed = $normalizeSeed($rowSeedRaw);
                $rowSoil = $normalizeSoil($rowSoilRaw);
                if ($rowSeed === '' || $rowSoil === '') {
                    continue;
                }

                if ($rowSeed !== $seedKey) {
                    continue;
                }

                $ageWeeks = (int) round((float) ($row[$headerIndex['Age_Weeks']] ?? 0));
                if ($ageWeeks <= 0) {
                    continue;
                }

                $height = (float) ($row[$headerIndex['Avg_Height_in']] ?? 0);

                // Always collect seed-only fallback
                if (!isset($expectedByWeekSeedOnly[$ageWeeks])) {
                    $expectedByWeekSeedOnly[$ageWeeks] = [];
                }
                $expectedByWeekSeedOnly[$ageWeeks][] = $height;

                // Collect soil-specific if soil matches (or if plant has no soil set)
                if ($soilKey === '' || $rowSoil === $soilKey) {
                    if (!isset($expectedByWeek[$ageWeeks])) {
                        $expectedByWeek[$ageWeeks] = [];
                    }
                    $expectedByWeek[$ageWeeks][] = $height;
                }
            }
            fclose($handle);

            // If we found no soil-specific matches, fall back to seed-only expected heights
            if (empty($expectedByWeek) && !empty($expectedByWeekSeedOnly)) {
                $expectedByWeek = $expectedByWeekSeedOnly;
            }

            // Build Week 1..currentWeek using average height if multiple rows exist for the week
            $timeline = [];
            for ($w = 1; $w <= $currentWeek; $w++) {
                $values = $expectedByWeek[$w] ?? [];
                $expected = null;
                if (count($values) > 0) {
                    $expected = array_sum($values) / count($values);
                    $expected = round($expected, 2);
                }
                $timeline[] = [
                    'week' => $w,
                    'expected_height_in' => $expected,
                ];
            }

            return response()->json([
                'success' => true,
                'seed_type' => $seedType,
                'soil_type' => $soilType,
                'current_week' => $currentWeek,
                'timeline' => $timeline
            ]);
        } catch (\Exception $e) {
            Log::error('getExpectedTimeline error', [
                'plant_id' => $plantId,
                'message' => $e->getMessage(),
            ]);
            return response()->json([
                'success' => false,
                'message' => 'Failed to build expected timeline: ' . $e->getMessage()
            ], 500);
        }
    }
}
