<?php

namespace App\Console\Commands;

use App\Services\ML\RandomForestPredictor;
use Illuminate\Console\Command;

class TestMLService extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'ml:test';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Test the ML service for plant readiness prediction';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('Testing ML Service...');
        
        try {
            $predictor = new RandomForestPredictor();
            
            // Test model info
            $modelInfo = $predictor->getModelInfo();
            $this->info('Model Info:');
            $this->line(json_encode($modelInfo, JSON_PRETTY_PRINT));
            
            // Test prediction
            $testData = [
                'seed_type' => 'Mango',
                'age_weeks' => 25.0,
                'avg_height_cm' => 45.0,
                'leaf_count' => 15,
                'soil_type' => 'Sandy Soil',
                'fertilizer' => 'Complete (14-14-14)'
            ];
            
            $this->info("\nTesting prediction with sample data:");
            $this->line(json_encode($testData, JSON_PRETTY_PRINT));
            
            $prediction = $predictor->predictReadiness($testData);
            
            $this->info("\nPrediction Result:");
            $this->line(json_encode($prediction, JSON_PRETTY_PRINT));
            
            $this->info("\n✅ ML Service test completed successfully!");
            
        } catch (\Exception $e) {
            $this->error("❌ ML Service test failed: " . $e->getMessage());
            return 1;
        }
        
        return 0;
    }
}
