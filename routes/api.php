<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\PlantController;
use App\Http\Controllers\PlantProgressController;
use App\Http\Controllers\PredictionController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\BatchAlertController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

// Public routes
Route::get('/health', function () {
    return response()->json(['status' => 'healthy', 'timestamp' => now()]);
});

// CSRF token route
Route::get('/csrf-token', function () {
    return response()->json(['token' => csrf_token()]);
});

// Authentication routes
Route::prefix('auth')->group(function () {
    // New unified authentication routes
    Route::post('/register', [AuthController::class, 'register']);
    Route::post('/login', [AuthController::class, 'login']);
    Route::post('/resend-verification', [AuthController::class, 'resendVerification']);
    Route::post('/verify-email', [AuthController::class, 'verifyEmailCode']);
    
    // Legacy routes for backward compatibility (deprecated)
    Route::post('/register/farmer', [AuthController::class, 'registerFarmer']);
    Route::post('/register/customer', [AuthController::class, 'registerCustomer']);
    Route::post('/login/farmer', [AuthController::class, 'loginFarmer']);
    Route::post('/login/customer', [AuthController::class, 'loginCustomer']);
    
    Route::middleware('auth:sanctum')->group(function () {
        Route::post('/logout', [AuthController::class, 'logout']);
        Route::get('/me', [AuthController::class, 'me']);
        Route::post('/update-profile', [AuthController::class, 'updateProfile']);
        Route::post('/change-password', [AuthController::class, 'changePassword']);
    });
});

// Public plant routes (no CSRF required for API)
Route::get('/plants/featured', [PlantController::class, 'getFeaturedPlants']);
Route::get('/plants/categories', [PlantController::class, 'getCategories']);
Route::get('/plants/types', [PlantController::class, 'getPlantTypes']);
Route::get('/plants', [PlantController::class, 'index']);
Route::get('/plants/all', [PlantController::class, 'getAllPlants']);
Route::get('/plants/with-progress', [PlantController::class, 'getPlantsWithProgress']);
Route::put('/plants/update-batch', [PlantController::class, 'updateBatch']); // For batch updates - must be before /plants/{id}
Route::get('/plants/{id}', [PlantController::class, 'show']);
Route::post('/plants', [PlantController::class, 'store']);
Route::put('/plants/{id}', [PlantController::class, 'update']);
Route::post('/plants/{id}/update', [PlantController::class, 'update']); // For file uploads
Route::delete('/plants/{id}', [PlantController::class, 'destroy']);
// Archive/Restore
Route::post('/plants/{id}/archive', [PlantController::class, 'archive']);
Route::post('/plants/{id}/restore', [PlantController::class, 'restore']);

// Nursery management routes (now using plants data)
// Note: SeedlingController routes removed as controller doesn't exist

// Growing conditions routes (controller removed) - keeping placeholders for compatibility
Route::get('/growing-conditions', fn() => response()->json(['success'=>true,'data'=>[]]));
Route::post('/growing-conditions', fn() => response()->json(['success'=>true]));
Route::get('/growing-conditions/{id}', fn($id) => response()->json(['success'=>true,'data'=>null]));
Route::put('/growing-conditions/{id}', fn($id) => response()->json(['success'=>true]));
Route::delete('/growing-conditions/{id}', fn($id) => response()->json(['success'=>true]));
Route::get('/growing-conditions/plant/{plantId}', fn($plantId) => response()->json(['success'=>true,'data'=>[]]));

// Plant progress routes
Route::get('/plant-progress', [PlantProgressController::class, 'index']);
Route::get('/plant-progress/all-with-plants', [PlantProgressController::class, 'getAllWithPlants']);
Route::post('/plant-progress', [PlantProgressController::class, 'store']);
Route::get('/plant-progress/{id}', [PlantProgressController::class, 'show']);
Route::put('/plant-progress/{id}', [PlantProgressController::class, 'update']);
Route::delete('/plant-progress/{id}', [PlantProgressController::class, 'destroy']);
Route::get('/plant-progress/plant/{plantId}', [PlantProgressController::class, 'getForPlant']);
Route::get('/plant-progress/plant/{plantId}/latest', [PlantProgressController::class, 'getLatest']);
Route::get('/plant-progress/plant/{plantId}/statistics', [PlantProgressController::class, 'getStatistics']);
Route::get('/plant-progress/plant/{plantId}/expected-timeline', [PlantProgressController::class, 'getExpectedTimeline']);

// Batch-related routes
Route::get('/plant-progress/batch/{batchNumber?}', [PlantProgressController::class, 'getByBatch']);
Route::get('/plant-progress/batches/summary', [PlantProgressController::class, 'getBatchSummary']);

// Batch management routes
Route::post('/plants/batch/{batchNumber}/mark-as-grafted', [PlantController::class, 'markBatchAsGrafted']);
Route::post('/plants/batch/{batchNumber}/mark-as-sold', [PlantController::class, 'markBatchAsSold']);

// Batch alerts (server-triggered)
Route::get('/batch-alerts/poll', [BatchAlertController::class, 'poll']);

// Inventory management routes
Route::post('/plants/update-inventory', [PlantController::class, 'updateInventory']);

// Plants Record Logs / Monitoring routes
Route::prefix('book-record')->group(function () {
    Route::get('/records', [App\Http\Controllers\BookRecordController::class, 'apiGetRecords']);
    Route::post('/records', [App\Http\Controllers\BookRecordController::class, 'store']);
    Route::put('/records/{id}', [App\Http\Controllers\BookRecordController::class, 'update']);
    Route::delete('/records/{id}', [App\Http\Controllers\BookRecordController::class, 'destroy']);
    Route::get('/statistics', [App\Http\Controllers\BookRecordController::class, 'getStatistics']);
    Route::get('/export', [App\Http\Controllers\BookRecordController::class, 'export']);
});

// Prediction routes (allow both authenticated and anonymous users)
Route::prefix('predictions')->group(function () {
    Route::post('/', [PredictionController::class, 'store']);
    Route::get('/', [PredictionController::class, 'index']);
    Route::get('/{id}', [PredictionController::class, 'show']);
    Route::delete('/{id}', [PredictionController::class, 'destroy']);
});

// Analytics routes
Route::prefix('analytics')->group(function () {
    Route::get('/metrics', [App\Http\Controllers\AnalyticsController::class, 'getMetrics']);
    Route::get('/growth-trend', [App\Http\Controllers\AnalyticsController::class, 'getGrowthTrend']);
    Route::get('/plant-type-performance', [App\Http\Controllers\AnalyticsController::class, 'getPlantTypePerformance']);
    Route::get('/top-batches', [App\Http\Controllers\AnalyticsController::class, 'getTopBatches']);
    Route::get('/insights-recommendations', [App\Http\Controllers\AnalyticsController::class, 'getInsightsAndRecommendations']);
});

// Customer routes
Route::prefix('customers')->group(function () {
    Route::get('/', [App\Http\Controllers\CustomerController::class, 'index']);
    Route::get('/statistics', [App\Http\Controllers\CustomerController::class, 'statistics']);
    Route::get('/search', [App\Http\Controllers\CustomerController::class, 'search']);
    Route::get('/{id}', [App\Http\Controllers\CustomerController::class, 'show']);
    Route::put('/{id}', [App\Http\Controllers\CustomerController::class, 'update']);
    Route::delete('/{id}', [App\Http\Controllers\CustomerController::class, 'destroy']);
});

// Reservation routes removed - using Payment model instead


// Settings routes
Route::prefix('settings')->group(function () {
    Route::get('/', [App\Http\Controllers\SettingsController::class, 'index']);
    Route::post('/', [App\Http\Controllers\SettingsController::class, 'update']);
    Route::post('/backup', [App\Http\Controllers\SettingsController::class, 'createBackup']);
    Route::post('/restore', [App\Http\Controllers\SettingsController::class, 'restoreBackup']);
    Route::post('/optimize-database', [App\Http\Controllers\SettingsController::class, 'optimizeDatabase']);
    Route::post('/clear-cache', [App\Http\Controllers\SettingsController::class, 'clearCache']);
    Route::post('/test-ml-connection', [App\Http\Controllers\SettingsController::class, 'testMLConnection']);
    Route::get('/system-info', [App\Http\Controllers\SettingsController::class, 'getSystemInfo']);
});

// Harvest schedule routes
Route::get('/harvest-schedule', [App\Http\Controllers\HarvestScheduleController::class, 'getHarvestSchedule']);
Route::get('/harvest-schedule/upcoming', [App\Http\Controllers\HarvestScheduleController::class, 'getUpcomingHarvests']);

// Additional prediction routes
Route::get('/plant-types', [PredictionController::class, 'getPlantTypes']);
Route::get('/model-info', [PredictionController::class, 'getModelInfo']);

// Removed plants history routes
Route::get('/removed-plants/history', [App\Http\Controllers\RemovedPlantHistoryController::class, 'index']);
Route::post('/removed-plants/history', [App\Http\Controllers\RemovedPlantHistoryController::class, 'store']);

// Protected routes
Route::middleware('auth:sanctum')->group(function () {

    // Dashboard routes
    Route::middleware('role:admin')->group(function () {
        Route::get('/dashboard/admin', [DashboardController::class, 'adminDashboard']);
        Route::get('/dashboard/data', [DashboardController::class, 'getDashboardData']);
        Route::get('/dashboard/analytics', [DashboardController::class, 'getAnalytics']);
    });
    
    Route::middleware('role:customer')->group(function () {
        Route::get('/dashboard/customer', [DashboardController::class, 'customerDashboard']);
        Route::get('/user/plants', [PlantController::class, 'index']);
    });
    
});

// File upload routes (admin only)
Route::middleware(['auth:sanctum', 'role:admin'])->group(function () {
    Route::post('/upload/image', function (Request $request) {
        $request->validate([
            'image' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048'
        ]);
        
        $path = $request->file('image')->store('uploads', 'public');
        
        return response()->json([
            'success' => true,
            'path' => $path,
            'url' => asset('storage/' . $path)
        ]);
    });
});

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

// Payment routes moved to web.php for proper session-based authentication