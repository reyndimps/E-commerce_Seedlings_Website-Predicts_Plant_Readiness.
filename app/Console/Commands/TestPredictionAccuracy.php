<?php

namespace App\Console\Commands;

use App\Services\ML\PlantReadinessPredictor;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Storage;

class TestPredictionAccuracy extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'ml:test-accuracy {--detailed : Show detailed results for each test case}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Test the accuracy of plant readiness predictions against the dataset';

    private $predictor;
    private $testResults = [];
    private $totalTests = 0;
    private $correctPredictions = 0;

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('🧪 Testing Plant Readiness Prediction Accuracy');
        $this->info('=============================================');
        
        try {
            $this->predictor = new PlantReadinessPredictor();
            
            if (!$this->predictor->isTrained()) {
                $this->error('❌ ML model is not trained. Cannot test accuracy.');
                return 1;
            }
            
            $this->info('✅ ML model is trained and ready for testing');
            
            // Load test data from dataset
            $testData = $this->loadTestData();
            $this->info("📊 Loaded {$testData['total']} test cases from dataset");
            
            // Run accuracy tests
            $this->runAccuracyTests($testData['data']);
            
            // Calculate and display results
            $this->displayResults();
            
            // Run specific test cases
            $this->runSpecificTestCases();
            
            $this->info("\n🎉 Accuracy testing completed!");
            
        } catch (\Exception $e) {
            $this->error("❌ Accuracy test failed: " . $e->getMessage());
            return 1;
        }
        
        return 0;
    }
    
    /**
     * Load test data from the dataset
     */
    private function loadTestData()
    {
        $datasetPath = storage_path('app/plant_readiness_dataset.csv');
        
        if (!file_exists($datasetPath)) {
            throw new \Exception("Dataset not found at: {$datasetPath}");
        }
        
        $data = [];
        $handle = fopen($datasetPath, 'r');
        $headers = fgetcsv($handle);
        
        while (($row = fgetcsv($handle)) !== false) {
            if (count($row) === count($headers)) {
                $record = array_combine($headers, $row);
                $data[] = [
                    'seed_type' => $record['Seed_Type'],
                    'age_weeks' => (float) $record['Age_Weeks'],
                    'avg_height_in' => (float) $record['Avg_Height_in'],
                    'leaf_count' => (int) $record['Leaf_Count'],
                    'soil_type' => $record['Soil_Type'],
                    'fertilizer' => $record['Fertilizer'],
                    'expected_ready' => (int) $record['Ready_to_Sell'],
                    'stage_description' => $record['Stage_Description']
                ];
            }
        }
        
        fclose($handle);
        
        return [
            'data' => $data,
            'total' => count($data)
        ];
    }
    
    /**
     * Run accuracy tests on the dataset
     */
    private function runAccuracyTests($testData)
    {
        $this->info("\n🔍 Running accuracy tests...");
        
        foreach ($testData as $index => $testCase) {
            $this->totalTests++;
            
            try {
                // Make prediction
                $prediction = $this->predictor->predictReadiness($testCase);
                $predictedReady = $prediction['ready_to_sell'];
                $expectedReady = (bool) $testCase['expected_ready'];
                
                // Check if prediction is correct
                $isCorrect = $predictedReady === $expectedReady;
                if ($isCorrect) {
                    $this->correctPredictions++;
                }
                
                // Store test result
                $this->testResults[] = [
                    'index' => $index + 1,
                    'seed_type' => $testCase['seed_type'],
                    'age_weeks' => $testCase['age_weeks'],
                    'height' => $testCase['avg_height_cm'],
                    'leaves' => $testCase['leaf_count'],
                    'soil' => $testCase['soil_type'],
                    'expected' => $expectedReady ? 'Ready' : 'Not Ready',
                    'predicted' => $predictedReady ? 'Ready' : 'Not Ready',
                    'confidence' => $prediction['confidence'],
                    'correct' => $isCorrect,
                    'prediction_score' => $prediction['prediction_score'] ?? 0
                ];
                
                if ($this->option('detailed') && !$isCorrect) {
                    $expected = $expectedReady ? 'Ready' : 'Not Ready';
                    $predicted = $predictedReady ? 'Ready' : 'Not Ready';
                    $this->warn("❌ Test Case #" . ($index + 1) . ": {$testCase['seed_type']} - Expected: {$expected}, Predicted: {$predicted}");
                }
                
            } catch (\Exception $e) {
                $this->warn("⚠️  Test case #" . ($index + 1) . " failed: " . $e->getMessage());
            }
        }
    }
    
    /**
     * Display test results
     */
    private function displayResults()
    {
        $accuracy = $this->totalTests > 0 ? ($this->correctPredictions / $this->totalTests) * 100 : 0;
        
        $this->info("\n📈 ACCURACY TEST RESULTS");
        $this->info("========================");
        $this->info("Total Test Cases: {$this->totalTests}");
        $this->info("Correct Predictions: {$this->correctPredictions}");
        $this->info("Accuracy: " . number_format($accuracy, 2) . "%");
        
        // Accuracy interpretation
        if ($accuracy >= 90) {
            $this->info("🎉 Excellent accuracy! Model is performing very well.");
        } elseif ($accuracy >= 80) {
            $this->info("✅ Good accuracy! Model is performing well.");
        } elseif ($accuracy >= 70) {
            $this->info("⚠️  Fair accuracy. Consider model improvements.");
        } else {
            $this->info("❌ Poor accuracy. Model needs significant improvements.");
        }
        
        // Show confusion matrix
        $this->displayConfusionMatrix();
        
        // Show accuracy by plant type
        $this->displayAccuracyByPlantType();
    }
    
    /**
     * Display confusion matrix
     */
    private function displayConfusionMatrix()
    {
        $truePositives = $falsePositives = $trueNegatives = $falseNegatives = 0;
        
        foreach ($this->testResults as $result) {
            $expected = $result['expected'] === 'Ready';
            $predicted = $result['predicted'] === 'Ready';
            
            if ($expected && $predicted) {
                $truePositives++;
            } elseif (!$expected && $predicted) {
                $falsePositives++;
            } elseif (!$expected && !$predicted) {
                $trueNegatives++;
            } elseif ($expected && !$predicted) {
                $falseNegatives++;
            }
        }
        
        $this->info("\n📊 CONFUSION MATRIX");
        $this->info("===================");
        $this->info("True Positives (Ready → Ready): {$truePositives}");
        $this->info("False Positives (Not Ready → Ready): {$falsePositives}");
        $this->info("True Negatives (Not Ready → Not Ready): {$trueNegatives}");
        $this->info("False Negatives (Ready → Not Ready): {$falseNegatives}");
        
        // Calculate precision and recall
        $precision = $truePositives + $falsePositives > 0 ? 
                    $truePositives / ($truePositives + $falsePositives) : 0;
        $recall = $truePositives + $falseNegatives > 0 ? 
                 $truePositives / ($truePositives + $falseNegatives) : 0;
        $f1Score = $precision + $recall > 0 ? 
                   2 * ($precision * $recall) / ($precision + $recall) : 0;
        
        $this->info("\n📈 PERFORMANCE METRICS");
        $this->info("=====================");
        $this->info("Precision: " . number_format($precision * 100, 2) . "%");
        $this->info("Recall: " . number_format($recall * 100, 2) . "%");
        $this->info("F1-Score: " . number_format($f1Score * 100, 2) . "%");
    }
    
    /**
     * Display accuracy by plant type
     */
    private function displayAccuracyByPlantType()
    {
        $plantTypeStats = [];
        
        foreach ($this->testResults as $result) {
            $plantType = $result['seed_type'];
            if (!isset($plantTypeStats[$plantType])) {
                $plantTypeStats[$plantType] = ['total' => 0, 'correct' => 0];
            }
            $plantTypeStats[$plantType]['total']++;
            if ($result['correct']) {
                $plantTypeStats[$plantType]['correct']++;
            }
        }
        
        $this->info("\n🌱 ACCURACY BY PLANT TYPE");
        $this->info("=========================");
        
        foreach ($plantTypeStats as $plantType => $stats) {
            $accuracy = $stats['total'] > 0 ? ($stats['correct'] / $stats['total']) * 100 : 0;
            $this->info("{$plantType}: " . number_format($accuracy, 1) . "% ({$stats['correct']}/{$stats['total']})");
        }
    }
    
    /**
     * Run specific test cases for validation
     */
    private function runSpecificTestCases()
    {
        $this->info("\n🧪 SPECIFIC TEST CASES");
        $this->info("=====================");
        
        // Test case 1: Young plant (should not be ready)
        $youngPlant = [
            'seed_type' => 'Mango',
            'age_weeks' => 5.0,
            'avg_height_cm' => 8.0,
            'leaf_count' => 3,
            'soil_type' => 'Sandy Soil',
            'fertilizer' => 'Urea (46-0-0)'
        ];
        
        $this->runTestCase("Young Plant (5 weeks)", $youngPlant, false);
        
        // Test case 2: Mature plant (should be ready)
        $maturePlant = [
            'seed_type' => 'Mango',
            'age_weeks' => 30.0,
            'avg_height_cm' => 50.0,
            'leaf_count' => 18,
            'soil_type' => 'Sandy Soil',
            'fertilizer' => 'Organic Compost'
        ];
        
        $this->runTestCase("Mature Plant (30 weeks)", $maturePlant, true);
        
        // Test case 3: Borderline case
        $borderlinePlant = [
            'seed_type' => 'Avocado',
            'age_weeks' => 25.0,
            'avg_height_cm' => 40.0,
            'leaf_count' => 12,
            'soil_type' => 'Loam',
            'fertilizer' => 'Complete (14-14-14)'
        ];
        
        $this->runTestCase("Borderline Plant (25 weeks)", $borderlinePlant, null);
    }
    
    /**
     * Run a specific test case
     */
    private function runTestCase($name, $plantData, $expectedResult)
    {
        try {
            $prediction = $this->predictor->predictReadiness($plantData);
            $predictedReady = $prediction['ready_to_sell'];
            $confidence = $prediction['confidence'];
            $score = $prediction['prediction_score'] ?? 0;
            
            $this->info("\n🔬 {$name}:");
            $this->info("   Input: {$plantData['age_weeks']} weeks, {$plantData['avg_height_cm']}cm, {$plantData['leaf_count']} leaves");
            $this->info("   Prediction: " . ($predictedReady ? 'Ready' : 'Not Ready'));
            $this->info("   Confidence: {$confidence}%");
            $this->info("   Score: " . number_format($score, 3));
            
            if ($expectedResult !== null) {
                $isCorrect = $predictedReady === $expectedResult;
                $status = $isCorrect ? '✅ Correct' : '❌ Incorrect';
                $this->info("   Expected: " . ($expectedResult ? 'Ready' : 'Not Ready') . " - {$status}");
            }
            
        } catch (\Exception $e) {
            $this->error("   ❌ Test failed: " . $e->getMessage());
        }
    }
}
