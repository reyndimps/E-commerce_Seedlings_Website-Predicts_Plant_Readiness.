<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Plant;
use App\Models\PlantProgress;
use App\Models\Prediction;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class AnalyticsController extends Controller
{
    public function getMetrics(Request $request)
    {
        $timeRange = $request->get('timeRange', 30);
        $startDate = Carbon::now()->subDays($timeRange);

        try {
            // Get total plants
            $totalPlants = Plant::count();
            
            // Get plants growth percentage (comparing with previous period)
            $previousStartDate = $startDate->copy()->subDays($timeRange);
            $currentPeriodPlants = Plant::where('created_at', '>=', $startDate)->count();
            $previousPeriodPlants = Plant::whereBetween('created_at', [$previousStartDate, $startDate])->count();
            
            $plantsGrowth = $previousPeriodPlants > 0 
                ? round((($currentPeriodPlants - $previousPeriodPlants) / $previousPeriodPlants) * 100, 1)
                : 0;

            // Calculate average growth rate from plant progress
            $avgGrowthRate = PlantProgress::selectRaw('AVG(height) as avg_height')
                ->where('record_date', '>=', $startDate)
                ->first();
            
            $avgGrowthRateValue = $avgGrowthRate ? round($avgGrowthRate->avg_height, 1) . ' cm' : '0 cm';

            // Calculate growth trend
            $recentGrowth = PlantProgress::selectRaw('AVG(height) as avg_height')
                ->where('record_date', '>=', Carbon::now()->subDays(7))
                ->first();
            
            $previousGrowth = PlantProgress::selectRaw('AVG(height) as avg_height')
                ->whereBetween('record_date', [Carbon::now()->subDays(14), Carbon::now()->subDays(7)])
                ->first();
            
            $growthTrend = $previousGrowth && $previousGrowth->avg_height > 0
                ? round((($recentGrowth->avg_height - $previousGrowth->avg_height) / $previousGrowth->avg_height) * 100, 1)
                : 0;

            // Get active batches
            $activeBatches = Plant::whereNotNull('batch_number')
                ->where('date_planted', '>=', Carbon::now()->subDays(365))
                ->distinct('batch_number')
                ->count('batch_number');

            // Calculate batch progress (plants ready to sell vs total)
            $readyToSell = Plant::where('ready_to_sell', true)->count();
            $totalActivePlants = Plant::where('date_planted', '>=', Carbon::now()->subDays(365))->count();
            $batchProgress = $totalActivePlants > 0 ? round(($readyToSell / $totalActivePlants) * 100) : 0;

            // Calculate average maturity time
            $maturePlants = Plant::where('ready_to_sell', true)
                ->whereNotNull('date_planted')
                ->get();
            
            $avgMaturityDays = $maturePlants->avg(function($plant) {
                return Carbon::parse($plant->date_planted)->diffInDays(Carbon::now());
            });
            
            $avgMaturityTime = $avgMaturityDays ? round($avgMaturityDays) . ' days' : '180 days';

            // Calculate maturity efficiency (based on predictions vs actual)
            $predictions = Prediction::where('created_at', '>=', $startDate)->get();
            $accuratePredictions = $predictions->filter(function($pred) {
                return $pred->ready_to_sell && $pred->confidence > 80;
            })->count();
            
            $maturityEfficiency = $predictions->count() > 0 
                ? round(($accuratePredictions / $predictions->count()) * 100)
                : 92;

            return response()->json([
                'success' => true,
                'data' => [
                    'totalPlants' => $totalPlants,
                    'plantsGrowth' => ($plantsGrowth >= 0 ? '+' : '') . $plantsGrowth . '%',
                    'avgGrowthRate' => $avgGrowthRateValue,
                    'growthTrend' => ($growthTrend >= 0 ? '+' : '') . $growthTrend . '%',
                    'activeBatches' => $activeBatches,
                    'batchProgress' => $batchProgress . '%',
                    'avgMaturityTime' => $avgMaturityTime,
                    'maturityEfficiency' => $maturityEfficiency . '%'
                ]
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error fetching analytics data: ' . $e->getMessage()
            ], 500);
        }
    }

    public function getGrowthTrend(Request $request)
    {
        $timeRange = $request->get('timeRange', 30);
        $startDate = Carbon::now()->subDays($timeRange);

        try {
            $growthData = PlantProgress::selectRaw('
                    DATE(record_date) as date,
                    AVG(height) as avg_height,
                    COUNT(*) as record_count
                ')
                ->where('record_date', '>=', $startDate)
                ->groupBy('date')
                ->orderBy('date')
                ->get();

            $labels = [];
            $data = [];

            foreach ($growthData as $record) {
                $labels[] = Carbon::parse($record->date)->format('M d');
                $data[] = round($record->avg_height, 1);
            }

            return response()->json([
                'success' => true,
                'data' => [
                    'labels' => $labels,
                    'data' => $data
                ]
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error fetching growth trend data: ' . $e->getMessage()
            ], 500);
        }
    }

    public function getPlantTypePerformance(Request $request)
    {
        $metric = $request->get('metric', 'growth_rate');

        try {
            $performanceData = [];

            if ($metric === 'growth_rate') {
                $performanceData = PlantProgress::selectRaw('
                        plants.seed_type,
                        AVG(plant_progress.height) as avg_height,
                        COUNT(*) as record_count
                    ')
                    ->join('plants', 'plant_progress.plant_id', '=', 'plants.id')
                    ->groupBy('plants.seed_type')
                    ->orderBy('avg_height', 'desc')
                    ->limit(5)
                    ->get();

                $labels = $performanceData->pluck('seed_type')->toArray();
                $data = $performanceData->pluck('avg_height')->map(function($height) {
                    return round($height, 1);
                })->toArray();

            } elseif ($metric === 'maturity_time') {
                $performanceData = Plant::selectRaw('
                        seed_type,
                        AVG(DATEDIFF(CURRENT_DATE, date_planted)) as avg_maturity_days
                    ')
                    ->where('ready_to_sell', true)
                    ->whereNotNull('date_planted')
                    ->groupBy('seed_type')
                    ->orderBy('avg_maturity_days', 'asc')
                    ->limit(5)
                    ->get();

                $labels = $performanceData->pluck('seed_type')->toArray();
                $data = $performanceData->pluck('avg_maturity_days')->map(function($days) {
                    return round($days);
                })->toArray();

            } else { // success_rate
                $performanceData = Plant::selectRaw('
                        seed_type,
                        COUNT(*) as total_plants,
                        SUM(CASE WHEN ready_to_sell = 1 THEN 1 ELSE 0 END) as ready_plants
                    ')
                    ->groupBy('seed_type')
                    ->having('total_plants', '>', 0)
                    ->get();

                $labels = $performanceData->pluck('seed_type')->toArray();
                $data = $performanceData->map(function($plant) {
                    return round(($plant->ready_plants / $plant->total_plants) * 100);
                })->toArray();
            }

            return response()->json([
                'success' => true,
                'data' => [
                    'labels' => $labels,
                    'data' => $data
                ]
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error fetching plant type performance: ' . $e->getMessage()
            ], 500);
        }
    }

    public function getTopBatches()
    {
        try {
            $topBatches = Plant::selectRaw('
                    batch_number,
                    seed_type,
                    COUNT(*) as plant_count,
                    AVG(CASE WHEN ready_to_sell = 1 THEN 1 ELSE 0 END) * 100 as success_rate
                ')
                ->whereNotNull('batch_number')
                ->groupBy('batch_number', 'seed_type')
                ->having('plant_count', '>', 0)
                ->orderBy('success_rate', 'desc')
                ->limit(5)
                ->get();

            $batches = [];
            foreach ($topBatches as $batch) {
                // Calculate average growth rate for this batch
                $avgGrowth = PlantProgress::selectRaw('AVG(height) as avg_height')
                    ->join('plants', 'plant_progress.plant_id', '=', 'plants.id')
                    ->where('plants.batch_number', $batch->batch_number)
                    ->first();

                $batches[] = [
                    'batch' => $batch->batch_number,
                    'performance' => round($batch->success_rate) . '%',
                    'growth' => $avgGrowth ? round($avgGrowth->avg_height, 1) . ' cm' : '0 cm',
                    'status' => $batch->success_rate >= 90 ? 'Excellent' : 
                               ($batch->success_rate >= 75 ? 'Good' : 'Average')
                ];
            }

            return response()->json([
                'success' => true,
                'data' => $batches
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error fetching top batches: ' . $e->getMessage()
            ], 500);
        }
    }

    public function getInsightsAndRecommendations()
    {
        try {
            // Generate insights based on data analysis
            $insights = [];
            $recommendations = [];

            // Insight 1: Growth rate analysis
            $recentGrowth = PlantProgress::selectRaw('AVG(height) as avg_height')
                ->where('record_date', '>=', Carbon::now()->subDays(7))
                ->first();
            
            $previousGrowth = PlantProgress::selectRaw('AVG(height) as avg_height')
                ->whereBetween('record_date', [Carbon::now()->subDays(14), Carbon::now()->subDays(7)])
                ->first();

            if ($recentGrowth && $previousGrowth && $recentGrowth->avg_height > $previousGrowth->avg_height) {
                $growthImprovement = round((($recentGrowth->avg_height - $previousGrowth->avg_height) / $previousGrowth->avg_height) * 100, 1);
                $insights[] = [
                    'icon' => 'fas fa-arrow-up text-green-600',
                    'text' => "Overall growth rate improved by {$growthImprovement}% this week"
                ];
            }

            // Insight 2: Plant type performance
            $bestPerformer = Plant::selectRaw('seed_type, COUNT(*) as count')
                ->where('ready_to_sell', true)
                ->groupBy('seed_type')
                ->orderBy('count', 'desc')
                ->first();

            if ($bestPerformer) {
                $insights[] = [
                    'icon' => 'fas fa-seedling text-blue-600',
                    'text' => "{$bestPerformer->seed_type} seedlings showing highest success rate"
                ];
            }

            // Insight 3: Batch performance
            $needsAttention = Plant::selectRaw('batch_number, seed_type')
                ->where('ready_to_sell', false)
                ->where('date_planted', '<=', Carbon::now()->subDays(200))
                ->groupBy('batch_number', 'seed_type')
                ->first();

            if ($needsAttention) {
                $insights[] = [
                    'icon' => 'fas fa-exclamation-triangle text-orange-600',
                    'text' => "Batch {$needsAttention->batch_number} ({$needsAttention->seed_type}) needs attention - delayed maturity"
                ];
            }

            // Recommendations based on data
            $lowGrowthPlants = PlantProgress::selectRaw('plants.seed_type, AVG(plant_progress.height) as avg_height')
                ->join('plants', 'plant_progress.plant_id', '=', 'plants.id')
                ->where('plant_progress.record_date', '>=', Carbon::now()->subDays(30))
                ->groupBy('plants.seed_type')
                ->having('avg_height', '<', 20)
                ->first();

            if ($lowGrowthPlants) {
                $recommendations[] = [
                    'priority' => 'High',
                    'text' => "Increase fertilizer application for {$lowGrowthPlants->seed_type} plants"
                ];
            }

            $drySoilPlants = PlantProgress::where('soil_type', 'Dry')
                ->where('record_date', '>=', Carbon::now()->subDays(7))
                ->count();

            if ($drySoilPlants > 5) {
                $recommendations[] = [
                    'priority' => 'Medium',
                    'text' => 'Consider adjusting watering schedule for plants in dry soil conditions'
                ];
            }

            $recommendations[] = [
                'priority' => 'Low',
                'text' => 'Monitor temperature fluctuations in greenhouse'
            ];

            return response()->json([
                'success' => true,
                'data' => [
                    'insights' => $insights,
                    'recommendations' => $recommendations
                ]
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error generating insights: ' . $e->getMessage()
            ], 500);
        }
    }
}
