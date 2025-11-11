<?php

namespace App\Http\Controllers;

use App\Models\Plant;
use App\Models\User;
use App\Models\Payment;
use App\Models\PlantProgress;
use App\Models\Prediction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class DashboardController extends Controller
{
    /**
     * Get comprehensive dashboard data in a single optimized call
     */
    public function getDashboardData()
    {
        try {
            \Log::info('Dashboard data requested');
            
            // Get all data in parallel using database queries
            $plants = Plant::all();
            $users = User::where('role', '!=', 'admin')->get();
            $payments = Payment::all();
            $predictions = Prediction::all();
            
            \Log::info('Dashboard data counts:', [
                'plants' => $plants->count(),
                'users' => $users->count(),
                'payments' => $payments->count(),
                'predictions' => $predictions->count()
            ]);
            
            // Calculate plant metrics
            $totalPlants = $plants->count();
            $availablePlants = $plants->where('status', 'available')->count();
            $plantTypes = $plants->pluck('seed_type')->unique()->count();
            $growingBatches = $plants->pluck('batch_number')->unique()->count();
            
            // Calculate customer metrics
            $totalCustomers = $users->count();
            $verifiedCustomers = $users->whereNotNull('email_verified_at')->count();
            $newCustomersThisMonth = $users->where('created_at', '>=', Carbon::now()->startOfMonth())->count();
            
            // Calculate sales metrics
            $claimedPayments = $payments->where('status', 'claimed');
            $monthlyRevenue = $claimedPayments->where('created_at', '>=', Carbon::now()->startOfMonth())->sum('total_amount');
            $lastMonthRevenue = $claimedPayments->whereBetween('created_at', [
                Carbon::now()->subMonth()->startOfMonth(),
                Carbon::now()->subMonth()->endOfMonth()
            ])->sum('total_amount');
            
            $revenueGrowth = $lastMonthRevenue > 0 
                ? round((($monthlyRevenue - $lastMonthRevenue) / $lastMonthRevenue) * 100, 1)
                : ($monthlyRevenue > 0 ? 100 : 0);
            
            // Calculate reservation metrics
            $pendingReservations = $payments->where('status', 'pending')->count();
            $activeReservations = $payments->where('status', 'verified')->count();
            $todayReservations = $payments->where('created_at', '>=', Carbon::now()->startOfDay())->count();
            
            // Calculate AI & Analytics metrics
            $recentPredictions = $predictions->count();
            $readyToHarvest = $predictions->where('ready_to_sell', true)->count();
            
            // Get sales trend data (last 6 months)
            $salesTrendData = $this->getSalesTrendData();
            
            // Get payment status data
            $paymentStatusData = $this->getPaymentStatusData();
            
            // Get recent activities
            $recentActivities = $this->getRecentActivities();
            
            return response()->json([
                'success' => true,
                'data' => [
                    'metrics' => [
                        'totalPlants' => $totalPlants,
                        'availablePlants' => $availablePlants,
                        'plantTypes' => $plantTypes,
                        'growingBatches' => $growingBatches,
                        'totalCustomers' => $totalCustomers,
                        'verifiedCustomers' => $verifiedCustomers,
                        'newCustomersThisMonth' => $newCustomersThisMonth,
                        'monthlyRevenue' => $monthlyRevenue,
                        'revenueGrowth' => $revenueGrowth,
                        'pendingReservations' => $pendingReservations,
                        'activeReservations' => $activeReservations,
                        'todayReservations' => $todayReservations,
                        'recentPredictions' => $recentPredictions,
                        'readyToHarvest' => $readyToHarvest,
                    ],
                    'charts' => [
                        'salesTrend' => $salesTrendData,
                        'paymentStatus' => $paymentStatusData
                    ],
                    'activities' => $recentActivities
                ]
            ]);
        } catch (\Exception $e) {
            \Log::error('Dashboard data error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Failed to load dashboard data'
            ], 500);
        }
    }
    
    /**
     * Get sales trend data for the last 6 months
     */
    private function getSalesTrendData()
    {
        $months = [];
        $revenues = [];
        
        for ($i = 5; $i >= 0; $i--) {
            $date = Carbon::now()->subMonths($i);
            $months[] = $date->format('M');
            
            $revenue = Payment::where('status', 'claimed')
                ->whereYear('created_at', $date->year)
                ->whereMonth('created_at', $date->month)
                ->sum('total_amount');
            
            $revenues[] = round($revenue, 2);
        }
        
        return [
            'labels' => $months,
            'values' => $revenues
        ];
    }
    
    /**
     * Get payment status data for chart
     */
    private function getPaymentStatusData()
    {
        $paymentStatuses = Payment::select('status', DB::raw('count(*) as count'))
            ->groupBy('status')
            ->get();
        
        $statusData = [];
        
        foreach ($paymentStatuses as $status) {
            $statusData[] = [
                'status' => ucfirst($status->status),
                'count' => $status->count
            ];
        }
        
        // If no payments exist, return default data
        if (empty($statusData)) {
            $statusData = [
                ['status' => 'No payments', 'count' => 1]
            ];
        }
        
        return $statusData;
    }
    
    /**
     * Get recent activities
     */
    private function getRecentActivities()
    {
        $activities = [];
        
        // Recent payments
        $recentPayments = Payment::with('user')
            ->orderBy('created_at', 'desc')
            ->limit(3)
            ->get();
        
        foreach ($recentPayments as $payment) {
            $activities[] = [
                'type' => 'payment',
                'message' => "New payment from {$payment->user->name}",
                'amount' => $payment->total_amount,
                'status' => $payment->status,
                'date' => $payment->created_at->format('M j, Y g:i A')
            ];
        }
        
        // Recent plant progress
        $recentProgress = PlantProgress::with('plant')
            ->orderBy('created_at', 'desc')
            ->limit(2)
            ->get();
        
        foreach ($recentProgress as $progress) {
            $activities[] = [
                'type' => 'progress',
                'message' => "Growth update for {$progress->plant->seed_type}",
                'height' => $progress->height,
                'date' => $progress->created_at->format('M j, Y g:i A')
            ];
        }
        
        return collect($activities)->sortByDesc('date')->values()->take(5)->toArray();
    }
}