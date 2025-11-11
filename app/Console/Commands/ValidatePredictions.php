<?php

namespace App\Console\Commands;

use App\Services\ML\PredictionValidator;
use Illuminate\Console\Command;

class ValidatePredictions extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'ml:validate {--plant-id= : Validate specific plant ID} {--batch= : Validate specific batch number} {--all : Validate all plants}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Validate plant readiness predictions against actual plant data';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('🔍 Validating Plant Readiness Predictions');
        $this->info('========================================');
        
        try {
            $validator = new PredictionValidator();
            
            // Determine what to validate
            $plantId = $this->option('plant-id');
            $batchNumber = $this->option('batch');
            $validateAll = $this->option('all');
            
            if (!$plantId && !$batchNumber && !$validateAll) {
                $this->error('Please specify --plant-id, --batch, or --all');
                return 1;
            }
            
            // Run validation
            $results = $validator->validatePredictions($plantId, $batchNumber);
            
            if (empty($results)) {
                $this->warn('No plants found for validation');
                return 0;
            }
            
            $this->info("📊 Validated " . count($results) . " plant predictions");
            
            // Display results
            $this->displayValidationResults($results, $validator);
            
            $this->info("\n✅ Validation completed!");
            
        } catch (\Exception $e) {
            $this->error("❌ Validation failed: " . $e->getMessage());
            return 1;
        }
        
        return 0;
    }
    
    /**
     * Display validation results
     */
    private function displayValidationResults($results, $validator)
    {
        // Get statistics
        $stats = $validator->getValidationStats($results);
        $plantTypeStats = $validator->getAccuracyByPlantType($results);
        $confidenceAnalysis = $validator->getConfidenceAnalysis($results);
        
        // Display overall statistics
        $this->displayOverallStats($stats);
        
        // Display accuracy by plant type
        $this->displayPlantTypeStats($plantTypeStats);
        
        // Display confidence analysis
        $this->displayConfidenceAnalysis($confidenceAnalysis);
        
        // Display individual results
        $this->displayIndividualResults($results);
    }
    
    /**
     * Display overall statistics
     */
    private function displayOverallStats($stats)
    {
        $this->info("\n📈 OVERALL STATISTICS");
        $this->info("====================");
        $this->info("Total Predictions: {$stats['total_predictions']}");
        $this->info("Correct Predictions: {$stats['correct_predictions']}");
        $this->info("Accuracy: " . number_format($stats['accuracy'], 2) . "%");
        $this->info("Precision: " . number_format($stats['precision'], 2) . "%");
        $this->info("Recall: " . number_format($stats['recall'], 2) . "%");
        $this->info("F1-Score: " . number_format($stats['f1_score'], 2) . "%");
        
        // Interpretation
        if ($stats['accuracy'] >= 90) {
            $this->info("🎉 Excellent accuracy! Model is performing very well.");
        } elseif ($stats['accuracy'] >= 80) {
            $this->info("✅ Good accuracy! Model is performing well.");
        } elseif ($stats['accuracy'] >= 70) {
            $this->info("⚠️  Fair accuracy. Consider model improvements.");
        } else {
            $this->info("❌ Poor accuracy. Model needs significant improvements.");
        }
    }
    
    /**
     * Display accuracy by plant type
     */
    private function displayPlantTypeStats($plantTypeStats)
    {
        $this->info("\n🌱 ACCURACY BY PLANT TYPE");
        $this->info("=========================");
        
        foreach ($plantTypeStats as $plantType => $stats) {
            $accuracy = $stats['accuracy'];
            $status = $accuracy >= 80 ? '✅' : ($accuracy >= 60 ? '⚠️' : '❌');
            $this->info("{$status} {$plantType}: " . number_format($accuracy, 1) . "% ({$stats['correct']}/{$stats['total']})");
        }
    }
    
    /**
     * Display confidence analysis
     */
    private function displayConfidenceAnalysis($confidenceAnalysis)
    {
        $this->info("\n🎯 CONFIDENCE ANALYSIS");
        $this->info("=====================");
        
        foreach ($confidenceAnalysis as $range => $stats) {
            if ($stats['total'] > 0) {
                $accuracy = $stats['accuracy'];
                $status = $accuracy >= 80 ? '✅' : ($accuracy >= 60 ? '⚠️' : '❌');
                $this->info("{$status} {$range}%: " . number_format($accuracy, 1) . "% ({$stats['correct']}/{$stats['total']})");
            }
        }
    }
    
    /**
     * Display individual results
     */
    private function displayIndividualResults($results)
    {
        $this->info("\n📋 INDIVIDUAL RESULTS");
        $this->info("====================");
        
        $table = [];
        foreach ($results as $result) {
            $table[] = [
                'Plant ID' => $result['plant_id'],
                'Batch' => $result['batch_number'],
                'Type' => $result['seed_type'],
                'Age (wks)' => number_format($result['age_weeks'], 1),
                'Height (cm)' => $result['height'],
                'Leaves' => $result['leaf_count'],
                'Predicted' => $result['predicted_ready'] ? 'Ready' : 'Not Ready',
                'Actual' => $result['actual_ready'] ? 'Ready' : 'Not Ready',
                'Confidence' => $result['confidence'] . '%',
                'Correct' => $result['is_correct'] ? '✅' : '❌'
            ];
        }
        
        $this->table(
            ['Plant ID', 'Batch', 'Type', 'Age (wks)', 'Height (cm)', 'Leaves', 'Predicted', 'Actual', 'Confidence', 'Correct'],
            $table
        );
    }
}
