<?php

namespace App\Http\Controllers;

use App\Models\Prediction;
use App\Models\Plant;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;

class PredictionController extends Controller
{
    private $pythonApiUrl;
    private $colabModelAvailable = false;
    
    public function __construct()
    {
        $this->pythonApiUrl = env('PYTHON_API_URL', 'http://127.0.0.1:5000');
        $this->checkColabModelAvailability();
    }
    
    /**
     * Check if the Google Colab trained model API is available
     */
    private function checkColabModelAvailability()
    {
        try {
            $response = Http::timeout(5)->get($this->pythonApiUrl . '/health');
            if ($response->successful()) {
                $data = $response->json();
                $this->colabModelAvailable = $data['status'] === 'healthy' && $data['model_ready'];
                
                if ($this->colabModelAvailable) {
                    Log::info('✓ Google Colab trained model is available and ready');
                } else {
                    Log::warning('⚠ Colab model API responded but model not ready');
                }
            } else {
                $this->colabModelAvailable = false;
                Log::warning('⚠ Colab model API not responding');
            }
        } catch (\Exception $e) {
            $this->colabModelAvailable = false;
            Log::warning('⚠ Colab model API unavailable: ' . $e->getMessage());
        }
    }

    public function store(Request $request)
    {
        Log::info('Prediction store method called', ['data' => $request->all()]);
        return $this->predict($request);
    }

    public function predict(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'batch_number' => 'required|string|max:255',
            'seed_type' => 'required|string|max:255',
            'plant_type' => 'nullable|string|max:255',
            'age_weeks' => 'required|numeric|min:0',
            'avg_height_in' => 'required|numeric|min:0',
            'stage_description' => 'nullable|string|max:255',
            'soil_type' => 'required|string|max:255',
            'fertilizer' => 'required|string|max:255',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 422)->header('Access-Control-Allow-Origin', '*')
                    ->header('Access-Control-Allow-Methods', 'GET, POST, PUT, DELETE, OPTIONS')
                    ->header('Access-Control-Allow-Headers', 'Content-Type, Authorization, X-Requested-With');
        }

        try {
            // Prepare data for ML prediction (height already in inches)
            $predictionData = [
                'seed_type' => $request->seed_type,
                'age_weeks' => $request->age_weeks,
                'avg_height_in' => $request->avg_height_in,
                'stage_description' => $request->stage_description ?? 'Growing',
                'soil_type' => $request->soil_type,
                'fertilizer' => $request->fertilizer
            ];

            $result = null;
            $source = '';

            // Check if Colab model API is available
            if (!$this->colabModelAvailable) {
                return response()->json([
                    'success' => false,
                    'message' => 'Google Colab trained model is not available. Please start the Python Flask API.',
                    'instructions' => [
                        'step_1' => 'Open terminal in project root',
                        'step_2' => 'Run: cd app\\Services\\ML',
                        'step_3' => 'Run: python flask_api.py',
                        'alternative' => 'Or double-click: app\\Services\\ML\\start_api.bat',
                        'note' => 'Make sure .pkl files are in app/Services/ML/ folder'
                    ]
                ], 503)->header('Access-Control-Allow-Origin', '*')
                        ->header('Access-Control-Allow-Methods', 'GET, POST, PUT, DELETE, OPTIONS')
                        ->header('Access-Control-Allow-Headers', 'Content-Type, Authorization, X-Requested-With');
            }

            // Use Google Colab trained model (Scikit-learn Random Forest)
            try {
                Log::info('🔬 Using Google Colab trained Random Forest model for prediction');
                
                $pythonResponse = Http::timeout(30)->post($this->pythonApiUrl . '/predict', [
                    'seed_type' => $predictionData['seed_type'],
                    'age_weeks' => $predictionData['age_weeks'],
                    'soil_type' => $predictionData['soil_type'],
                    'avg_height_in' => $predictionData['avg_height_in'],
                    'fertilizer' => $predictionData['fertilizer'],
                    'stage_description' => $predictionData['stage_description']
                ]);

                if ($pythonResponse->successful()) {
                    $pythonData = $pythonResponse->json();
                    if ($pythonData['success']) {
                        $result = $pythonData['prediction'];
                        $source = 'google_colab_trained_model';
                        Log::info('✓ Prediction successful using Colab trained model', [
                            'ready_to_sell' => $result['ready_to_sell'] ?? false,
                            'confidence' => $result['confidence'] ?? 0
                        ]);
                    } else {
                        throw new \Exception('Colab model API error: ' . ($pythonData['error'] ?? 'Unknown error'));
                    }
                } else {
                    throw new \Exception('Colab model API HTTP error: ' . $pythonResponse->status());
                }
            } catch (\Exception $e) {
                Log::error('❌ Colab model prediction failed: ' . $e->getMessage());
                
                return response()->json([
                    'success' => false,
                    'message' => 'Prediction failed: ' . $e->getMessage(),
                    'error_details' => [
                        'api_url' => $this->pythonApiUrl,
                        'error' => $e->getMessage()
                    ]
                ], 500)->header('Access-Control-Allow-Origin', '*')
                        ->header('Access-Control-Allow-Methods', 'GET, POST, PUT, DELETE, OPTIONS')
                        ->header('Access-Control-Allow-Headers', 'Content-Type, Authorization, X-Requested-With');
            }
            
            // Log prediction results
            Log::info('📊 Processing prediction result from Colab model', [
                'available_keys' => array_keys($result),
                'source' => $source,
                'ready_to_sell' => $result['ready_to_sell'] ?? false
            ]);
            
            // Store prediction in database
            try {
                $prediction = Prediction::create([
                    'user_id' => Auth::id() ?? null,
                    'batch_number' => $request->batch_number,
                    'plant_id' => $request->plant_id,
                    'seed_type' => $request->seed_type,
                    'plant_type' => $request->plant_type ?? $request->seed_type,
                    'age_weeks' => $request->age_weeks,
                    'avg_height_in' => $request->avg_height_in,
                    'stage_description' => $result['stage_description'] ?? $request->stage_description ?? 'Growing',
                    'soil_type' => $request->soil_type,
                    'fertilizer' => $request->fertilizer ?? 'None',
                    'ready_to_sell' => $result['ready_to_sell'] ?? false,
                    'readiness_status' => $result['status'] ?? 'Not Ready',
                    'recommendation' => $result['care_instructions'] ?? '',
                    'estimated_days_until_ready' => $result['estimated_days_until_ready'] ?? 0
                ]);
                
                Log::info('Prediction saved successfully', [
                    'prediction_id' => $prediction->id,
                    'batch_number' => $request->batch_number,
                    'seed_type' => $request->seed_type
                ]);

                // Append to CSV for model retraining
                try {
                    $csvPath = 'new_prediction_data.csv';
                    $readyToSell = ($result['ready_to_sell'] ?? false) ? 1 : 0;
                    
                    // Prepare the data row matching the dataset structure
                    // Cast everything to string for accurate comparison with CSV contents
                    $csvRow = [
                        (string)$request->seed_type,
                        (string)$request->age_weeks,
                        (string)($result['stage_description'] ?? $request->stage_description ?? 'Growing'),
                        (string)$request->avg_height_in,
                        (string)$request->soil_type,
                        (string)($request->fertilizer ?? ''),
                        (string)($result['care_instructions'] ?? ($result['recommendation'] ?? '')),
                        (string)$readyToSell
                    ];
                    
                    $fullPath = storage_path('app/' . $csvPath);
                    $isDuplicate = false;
                    $isNew = !file_exists($fullPath);

                    // Check if identical data already exists in the CSV to prevent duplicates
                    if (!$isNew) {
                        if (($handle = fopen($fullPath, "r")) !== FALSE) {
                            // Skip header
                            fgetcsv($handle);
                            while (($data = fgetcsv($handle)) !== FALSE) {
                                if ($data === $csvRow) {
                                    $isDuplicate = true;
                                    break;
                                }
                            }
                            fclose($handle);
                        }
                    }

                    if (!$isDuplicate) {
                        $fileHandle = fopen($fullPath, 'a');
                        if ($fileHandle) {
                            // Add headers if NEW file
                            if ($isNew) {
                                fputcsv($fileHandle, [
                                    'Seed_Type', 'Age_Weeks', 'Stage_Description', 'Avg_Height_in', 
                                    'Soil_Type', 'Fertilizer', 'Care_Instructions', 'Ready_to_Sell'
                                ]);
                            }
                            
                            fputcsv($fileHandle, $csvRow);
                            fclose($fileHandle);
                            Log::info('Prediction added to NEW retraining dataset CSV', ['path' => $fullPath]);
                        } else {
                            Log::warning('Could not open CSV file for appending', ['path' => $fullPath]);
                        }
                    } else {
                        Log::info('Duplicate prediction detected; skipping CSV entry to maintain dataset quality.');
                    }
                } catch (\Exception $e) {
                    Log::error('Failed to append to retraining dataset: ' . $e->getMessage());
                }
            } catch (\Exception $e) {
                Log::error('Failed to save prediction', [
                    'error' => $e->getMessage(),
                    'batch_number' => $request->batch_number
                ]);
            }
            
            // Update plant expected_date based on estimated_days_until_ready
            try {
                if (!empty($request->plant_id) && isset($result['estimated_days_until_ready'])) {
                    $days = (int)$result['estimated_days_until_ready'];
                    $expectedDate = now()->addDays($days)->toDateString();
                    Plant::where('id', $request->plant_id)->update(['expected_date' => $expectedDate]);
                } else if (!empty($request->batch_number) && isset($result['estimated_days_until_ready'])) {
                    $days = (int)$result['estimated_days_until_ready'];
                    $expectedDate = now()->addDays($days)->toDateString();
                    Plant::where('batch_number', $request->batch_number)->update(['expected_date' => $expectedDate]);
                }
            } catch (\Exception $e) {
                Log::warning('Failed updating expected_date on plants', [
                    'error' => $e->getMessage(),
                    'plant_id' => $request->plant_id,
                    'batch_number' => $request->batch_number
                ]);
            }
            
            return response()->json([
                'success' => true,
                'source' => $source,
                'model_info' => [
                    'name' => 'Google Colab Trained Random Forest',
                    'algorithm' => 'Scikit-learn RandomForestClassifier',
                    'features' => ['Age (Weeks)', 'Seed Type', 'Soil Type', 'Height (inches)'],
                    'trained_on' => 'Google Colab with plant_readiness_dataset.csv'
                ],
                'prediction' => [
                    'id' => $prediction->id ?? null,
                    'ready_to_sell' => $result['ready_to_sell'] ?? false,
                    'status' => $result['status'] ?? 'Unknown',
                    'stage_description' => $result['stage_description'] ?? '',
                    'confidence' => $result['confidence'] ?? 0,
                    'readiness_probability' => $result['readiness_probability'] ?? [
                        'not_ready' => 0,
                        'ready' => 0
                    ],
                    'care_instructions' => $result['care_instructions'] ?? '',
                    'current_fertilizer' => $predictionData['fertilizer'],
                    'recommended_fertilizer' => $result['recommended_fertilizer'] ?? $predictionData['fertilizer'],
                    'estimated_days_until_ready' => $result['estimated_days_until_ready'] ?? 0,
                    'predicted_height' => $result['predicted_height'] ?? $result['final_height'] ?? $predictionData['avg_height_in'],
                    'weekly_growth_rate' => $result['weekly_growth_rate'] ?? ['height' => 0],
                    'batch_number' => $request->batch_number,
                    'seed_type' => $request->seed_type,
                    'soil_type' => $request->soil_type,
                    'age_weeks' => $request->age_weeks,
                    'plant_type' => $request->plant_type
                ]
            ])->header('Access-Control-Allow-Origin', '*')
              ->header('Access-Control-Allow-Methods', 'GET, POST, PUT, DELETE, OPTIONS')
              ->header('Access-Control-Allow-Headers', 'Content-Type, Authorization, X-Requested-With');

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Prediction failed: ' . $e->getMessage()
            ], 500)->header('Access-Control-Allow-Origin', '*')
                    ->header('Access-Control-Allow-Methods', 'GET, POST, PUT, DELETE, OPTIONS')
                    ->header('Access-Control-Allow-Headers', 'Content-Type, Authorization, X-Requested-With');
        }
    }



    public function index(Request $request)
    {
        return $this->getPredictions($request);
    }

    public function show($id)
    {
        try {
            $prediction = Prediction::with('user')->find($id);
            
            if (!$prediction) {
                return response()->json([
                    'success' => false,
                    'message' => 'Prediction not found'
                ], 404);
            }

            // Check if user can access this prediction
            if (Auth::check()) {
                $user = Auth::user();
                if ($user->role !== 'admin' && $prediction->user_id !== $user->id) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Unauthorized access'
                    ], 403);
                }
            } else {
                // Anonymous users can only access anonymous predictions
                if ($prediction->user_id !== null) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Unauthorized access'
                    ], 403);
                }
            }

            return response()->json([
                'success' => true,
                'prediction' => $prediction
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error fetching prediction: ' . $e->getMessage()
            ], 500);
        }
    }

    public function destroy($id)
    {
        try {
            $prediction = Prediction::find($id);
            
            if (!$prediction) {
                return response()->json([
                    'success' => false,
                    'message' => 'Prediction not found'
                ], 404);
            }

            // Check if user can delete this prediction
            if (Auth::check()) {
                $user = Auth::user();
                if ($user->role !== 'admin' && $prediction->user_id !== $user->id) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Unauthorized access'
                    ], 403);
                }
            } else {
                // Anonymous users can only delete anonymous predictions
                if ($prediction->user_id !== null) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Unauthorized access'
                    ], 403);
                }
            }

            $prediction->delete();

            return response()->json([
                'success' => true,
                'message' => 'Prediction deleted successfully'
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error deleting prediction: ' . $e->getMessage()
            ], 500);
        }
    }

    public function getPredictions(Request $request)
    {
        $query = Prediction::with('user');
        
        // If user is authenticated, filter based on role
        if (Auth::check()) {
            $user = Auth::user();
            // Admins can see all predictions, customers see only their own
            if ($user->role !== 'admin') {
                $query->where('user_id', $user->id);
            }
        } else {
            // Anonymous users see only anonymous predictions (NULL user_id)
            $query->whereNull('user_id');
        }

        if ($request->has('limit')) {
            $limit = min((int)$request->limit, 50); // Max 50 records
            $predictions = $query->orderBy('created_at', 'desc')->limit($limit)->get();
        } else {
            $predictions = $query->orderBy('created_at', 'desc')->paginate(20);
        }

        return response()->json([
            'success' => true,
            'predictions' => $predictions
        ])->header('Access-Control-Allow-Origin', '*')
          ->header('Access-Control-Allow-Methods', 'GET, POST, PUT, DELETE, OPTIONS')
          ->header('Access-Control-Allow-Headers', 'Content-Type, Authorization, X-Requested-With');
    }

    public function getPlantTypes()
    {
        try {
            // Get plant types from dataset
            $plantTypes = [
                'Mango', 'Avocado', 'Cacao', 'Durian', 'Lanzones', 
                'Rambutan', 'Guava', 'Calamansi', 'Pomelo', 'Dalandan', 
                'Langka', 'Lemon'
            ];

            return response()->json([
                'success' => true,
                'plant_types' => $plantTypes
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to fetch plant types: ' . $e->getMessage()
            ], 500);
        }
    }

    public function getModelInfo()
    {
        try {
            if (!$this->colabModelAvailable) {
                return response()->json([
                    'success' => false,
                    'message' => 'Google Colab trained model API is not available.',
                    'instructions' => [
                        'step_1' => 'Ensure you have trained the model in Google Colab',
                        'step_2' => 'Export the .pkl files (rf_readiness_model.pkl, label_encoder_seed.pkl, label_encoder_soil.pkl)',
                        'step_3' => 'Place them in: app/Services/ML/',
                        'step_4' => 'Start the API: cd app\\Services\\ML && python flask_api.py',
                        'alternative' => 'Or double-click: app\\Services\\ML\\start_api.bat'
                    ]
                ], 503);
            }

            // Get model info from Google Colab trained model API
            $pythonResponse = Http::timeout(10)->get($this->pythonApiUrl . '/model-info');
            
            if ($pythonResponse->successful()) {
                $pythonData = $pythonResponse->json();
                if ($pythonData['success']) {
                    return response()->json([
                        'success' => true,
                        'model_info' => array_merge($pythonData['model_info'], [
                            'training_platform' => 'Google Colab',
                            'framework' => 'Scikit-learn',
                            'model_files' => [
                                'rf_readiness_model.pkl',
                                'label_encoder_seed.pkl',
                                'label_encoder_soil.pkl'
                            ]
                        ]),
                        'source' => 'google_colab_trained_model',
                        'api_status' => 'online'
                    ]);
                } else {
                    throw new \Exception('Colab model API error: ' . ($pythonData['error'] ?? 'Unknown error'));
                }
            } else {
                throw new \Exception('Colab model API HTTP error: ' . $pythonResponse->status());
            }

        } catch (\Exception $e) {
            Log::error('❌ Failed to fetch Colab model info: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Failed to fetch model info: ' . $e->getMessage()
            ], 500);
        }
    }
} 