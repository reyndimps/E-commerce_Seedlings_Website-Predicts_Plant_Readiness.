
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserDashboardController;
use Illuminate\Support\Facades\Response;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

Route::get('/test-auth', function () {
    return view('test-auth');
});

Route::get('/receipts/{filename}', function ($filename) {
    $name = basename($filename);
    if ($name === '' || $name !== $filename) {
        abort(404);
    }

    // 0) Laravel project root receipts
    $candidateProject = base_path('receipts/' . $name);
    if (file_exists($candidateProject)) {
        return response()->file($candidateProject);
    }

    // 0.5) Laravel storage/app/public/receipts (when using Storage::disk('public'))
    $candidateStoragePublic = storage_path('app/public/receipts/' . $name);
    if (file_exists($candidateStoragePublic)) {
        return response()->file($candidateStoragePublic);
    }

    // 0.6) Laravel public/storage/receipts (when storage:link or manual copy exists)
    $candidatePublicStorage = public_path('storage/receipts/' . $name);
    if (file_exists($candidatePublicStorage)) {
        return response()->file($candidatePublicStorage);
    }

    // 1) Laravel public/receipts
    $candidatePublic = public_path('receipts/' . $name);
    if (file_exists($candidatePublic)) {
        return response()->file($candidatePublic);
    }

    // 2) Project webroot receipts (one level above public)
    $webRoot = realpath(public_path('..')) ?: dirname(public_path());
    $candidateWebRoot = $webRoot . DIRECTORY_SEPARATOR . 'receipts' . DIRECTORY_SEPARATOR . $name;
    if (file_exists($candidateWebRoot)) {
        return response()->file($candidateWebRoot);
    }

    abort(404);
})->where('filename', '[^/]+');

// Guest-only routes (redirect if authenticated)
Route::middleware(['web', 'guest'])->group(function () {

    Route::get('/login', fn() => view('auth.login'))->name('login');
    Route::get('/register', fn() => view('auth.register'));
    Route::post('/login', [App\Http\Controllers\AuthController::class, 'webLogin']);
    Route::post('/register', [App\Http\Controllers\AuthController::class, 'register']);

    // Forgot password flow
    Route::get('/forgot-password', fn() => view('auth.forgot-password'));
    Route::post('/forgot-password/send-code', [App\Http\Controllers\AuthController::class, 'sendPasswordResetCodeWeb'])->name('password.send_code');
    Route::get('/forgot-password/verify-code', [App\Http\Controllers\AuthController::class, 'showVerifyCodePage'])->name('password.verify_code');
    Route::post('/forgot-password/verify-code', [App\Http\Controllers\AuthController::class, 'verifyResetCode'])->name('password.verify_code.submit');
    Route::get('/forgot-password/reset', [App\Http\Controllers\AuthController::class, 'showResetPasswordPage'])->name('password.reset');
    Route::post('/forgot-password/reset', [App\Http\Controllers\AuthController::class, 'resetPasswordWeb'])->name('password.reset_web');
});

// Admin protected routes
Route::middleware(['auth', 'role:admin', 'no-cache'])->group(function () {
    Route::get('/admin-dashboard', fn() => view('admin-dashboard'));
    Route::get('/admin-settings', fn() => view('admin-settings'));
    Route::get('/api/dashboard/data', [App\Http\Controllers\DashboardController::class, 'getDashboardData']);
    
    Route::get('/plant-inventory', function () {
        return view('plant-inventory');
    });

    Route::get('/add-plant', function () {
        return view('add-plant');
    });

    Route::get('/edit-plant', function () {
        return view('edit-plant');
    });

    Route::get('/nursery-management', function () {
        return view('nursery-management');
    });

    Route::get('/stocks-availability', function () {
        return view('stocks-availability');
    });

    // Progress logs standalone page
    Route::get('/progress-logs', function () {
        return view('progress-logs');
    });

    Route::get('/plant-progress/{id}', function ($id) {
        return view('plant-progress', ['plantId' => $id]);
    });

    Route::get('/events-calendar', function () {
        return view('events-calendar');
    });

    // Events Calendar data (expected dates and progress)
    Route::get('/api/events-calendar', [App\Http\Controllers\EventsCalendarController::class, 'events']);
    // Fallback reservations feed for calendar UI
    Route::get('/api/reservations', [App\Http\Controllers\EventsCalendarController::class, 'reservations']);
    Route::get('/api/predictions', [App\Http\Controllers\PredictionController::class, 'index']);

    Route::get('/plant-maturity-prediction', function () {
        return view('plant-maturity-prediction');
    });

    // Batch Progress Tracking page
    Route::get('/batch-progress-tracking', function () {
        return view('batch-progress-tracking');
    });

    Route::get('/recent-predictions', function () {
        return view('recent-predictions');
    });

    // Removed Growth Progression Calendar route

    Route::get('/customers', function () {
        return view('customers');
    });

    Route::get('/payment-management', function () {
        return view('payment-management');
    });

    Route::get('/sales-report', function () {
        return view('sales-report');
    });

    // Payment API endpoints (admin access)
    Route::get('/api/payments', [App\Http\Controllers\AdminPaymentController::class, 'index']);
    Route::get('/api/payments/{id}', [App\Http\Controllers\AdminPaymentController::class, 'show']);
    Route::post('/api/payments/{id}/verify', [App\Http\Controllers\AdminPaymentController::class, 'verify']);
    Route::post('/api/payments/{id}/complete', [App\Http\Controllers\AdminPaymentController::class, 'complete']);

});

// Shared routes (both admin and customer can access)
Route::middleware(['auth', 'authenticated-only', 'no-cache'])->group(function () {
    Route::get('/settings', function () {
        return view('settings');
    });
    // Change password via web session (no Sanctum token required)
    Route::post('/settings/change-password', [App\Http\Controllers\SettingsController::class, 'changePassword'])
        ->name('settings.change-password');
    
    // Update profile via web session (no Sanctum token required)
    Route::post('/settings/update-profile', [App\Http\Controllers\SettingsController::class, 'updateProfile'])
        ->name('settings.update-profile');

    // Admin settings routes
    Route::get('/api/admin-settings', [App\Http\Controllers\SettingsController::class, 'getAdminSettings']);
    Route::post('/api/admin-settings/preferences', [App\Http\Controllers\SettingsController::class, 'savePreferences']);
    Route::post('/api/admin-settings/options', [App\Http\Controllers\SettingsController::class, 'saveOptions']);
    
    // Logout route with proper session handling
    Route::get('/logout', [App\Http\Controllers\AuthController::class, 'webLogout']);
    Route::post('/logout', [App\Http\Controllers\AuthController::class, 'webLogout']);
});

// Customer-only protected routes (only customers can access)
Route::middleware(['auth', 'customer-only', 'no-cache'])->group(function () {
    
    Route::get('/api/user/plants', [UserDashboardController::class, 'getPlants']);

    Route::get('/reservation-cart', function () {
        return view('reservation-cart');
    });

    // Payment page for reservations
    Route::get('/reservation-payment', function () {
        return view('reservation-payment');
    });

    // Reservation review page
    Route::get('/reservation-review', function () {
        return view('reservation-review');
    });

    // Reservation page
    Route::get('/reservation', function () {
        return view('reservation');
    });

    // Payment API endpoints (customer-specific)
    Route::post('/api/payments', [App\Http\Controllers\PaymentController::class, 'store']);
    Route::get('/api/user/payments', [App\Http\Controllers\PaymentController::class, 'index']); // Customer can view their own payments
    Route::get('/api/user/payments/{id}', [App\Http\Controllers\PaymentController::class, 'show']); // Customer can view their own payment details
    Route::get('/api/payments/user/count', [App\Http\Controllers\PaymentController::class, 'getUserReservationCount']);
    
    // Additional payment routes for reservation review page
    Route::get('/api/payments/{id}', [App\Http\Controllers\PaymentController::class, 'show']);

    // Notification routes (protected)
    Route::get('/api/notifications', [App\Http\Controllers\NotificationController::class, 'index']);
    Route::post('/api/notifications/mark-read', [App\Http\Controllers\NotificationController::class, 'markAsRead']);
    Route::post('/api/notifications/mark-all-read', [App\Http\Controllers\NotificationController::class, 'markAllAsRead']);
});

// Public routes (accessible by everyone, no authentication required)
Route::get('/', function () {
    return view('welcome');
});

Route::get('/shop-plants', function () {
    return view('shop-plants');
});

Route::get('/plants-cart', function () {
    return view('plants-cart');
});

Route::get('/visit-us', function () {
    return view('visit-us');
});

// Contact form submission
Route::post('/contact', [App\Http\Controllers\ContactController::class, 'sendContactMessage']);

Route::get('/plant-details', function () {
    return view('plant-details');
});

Route::get('/about', function () {
    return view('about');
});

Route::get('/services', function () {
    return view('services');
});

Route::get('/blogs', function () {
    return view('blogs');
});

// Blog post routes
Route::get('/blog/establishing-young-cacao', function () {
    return view('blog.establishing-young-cacao');
});
Route::get('/blog/choosing-avocado-tree', function () {
    return view('blog.choosing-avocado-tree');
});
Route::get('/blog/preparing-site-durian', function () {
    return view('blog.preparing-site-durian');
});
Route::get('/blog/soil-basics-ph-organic-matter', function () {
    return view('blog.soil-basics-ph-organic-matter');
});

// Email verification page (should not be cached)
Route::middleware(['no-cache'])->group(function () {
    Route::get('/verify-email', function () {
        return view('auth.verify-email');
    });
    // Handle verification code submission for session login
    Route::post('/verify-email', [App\Http\Controllers\AuthController::class, 'verifyEmailWeb'])->name('verify-email.submit');
});

// Authentication check endpoint
Route::get('/check-auth', function () {
    return response()->json([
        'authenticated' => auth()->check(),
        'user_id' => auth()->id(),
        'session_id' => session()->getId()
    ]);
});

// Web-accessible user info endpoint (uses session auth)
Route::get('/api/auth/me', function () {
    if (auth()->check()) {
        return response()->json([
            'success' => true,
            'user' => auth()->user()
        ]);
    } else {
        return response()->json([
            'success' => false,
            'message' => 'Unauthenticated'
        ], 401);
    }
});

// Debug route to check authentication state
Route::get('/debug-auth', function () {
    return response()->json([
        'authenticated' => auth()->check(),
        'user' => auth()->user(),
        'session_data' => session()->all(),
        'guards' => config('auth.guards'),
        'default_guard' => config('auth.defaults.guard')
    ]);
});

// Auth test page
Route::get('/auth-test', function () {
    return view('auth-test');
});

// Catch-all route for SPA (if implementing a frontend framework later)
Route::fallback(function () {
    return view('welcome');
});
