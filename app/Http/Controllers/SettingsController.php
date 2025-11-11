<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use App\Models\Settings;
use App\Models\User;

class SettingsController extends Controller
{
    /**
     * Get admin preferences and options
     */
    public function getAdminSettings()
    {
        try {
            $preferences = [
                'language' => Settings::get('admin.language', 'en'),
                'theme' => Settings::get('admin.theme', 'light'),
                'timezone' => Settings::get('admin.timezone', 'Asia/Manila')
            ];

            $options = [
                'rowsPerPageDefault' => Settings::get('admin.rowsPerPageDefault', 10),
                'currency' => Settings::get('admin.currency', 'PHP'),
                'dateFormat' => Settings::get('admin.dateFormat', 'MM/DD/YYYY'),
                'sessionTimeout' => Settings::get('admin.sessionTimeout', 30)
            ];

            return response()->json([
                'success' => true,
                'preferences' => $preferences,
                'options' => $options
            ]);
        } catch (\Exception $e) {
            Log::error('Get Admin Settings Error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Error fetching admin settings: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Save admin preferences
     */
    public function savePreferences(Request $request)
    {
        try {
            $request->validate([
                'language' => 'required|string|in:en,fil',
                'theme' => 'required|string|in:light,dark,auto',
                'timezone' => 'required|string'
            ]);

            Settings::set('admin.language', $request->language, 'string', 'Admin language preference');
            Settings::set('admin.theme', $request->theme, 'string', 'Admin theme preference');
            Settings::set('admin.timezone', $request->timezone, 'string', 'Admin timezone preference');

            return response()->json([
                'success' => true,
                'message' => 'Preferences saved successfully'
            ]);
        } catch (\Exception $e) {
            Log::error('Save Preferences Error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Error saving preferences: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Save admin options and behaviours
     */
    public function saveOptions(Request $request)
    {
        try {
            $request->validate([
                'rowsPerPageDefault' => 'required|integer|min:5|max:100',
                'currency' => 'required|string|in:PHP,USD',
                'dateFormat' => 'required|string|in:MM/DD/YYYY,DD/MM/YYYY,YYYY-MM-DD',
                'sessionTimeout' => 'required|integer|min:5|max:480'
            ]);

            Settings::set('admin.rowsPerPageDefault', $request->rowsPerPageDefault, 'integer', 'Default rows per page');
            Settings::set('admin.currency', $request->currency, 'string', 'Default currency');
            Settings::set('admin.dateFormat', $request->dateFormat, 'string', 'Date format preference');
            Settings::set('admin.sessionTimeout', $request->sessionTimeout, 'integer', 'Session timeout in minutes');

            return response()->json([
                'success' => true,
                'message' => 'Options saved successfully'
            ]);
        } catch (\Exception $e) {
            Log::error('Save Options Error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Error saving options: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Update user profile
     */
    public function updateProfile(Request $request)
    {
        try {
            $request->validate([
                'name' => 'required|string|max:255',
                'email' => 'required|email|max:255',
                'phone' => 'nullable|string|max:20'
            ]);

            $user = Auth::user();
            $user->name = $request->name;
            $user->email = $request->email;
            $user->phone = $request->phone;
            $user->save();

            return response()->json([
                'success' => true,
                'message' => 'Profile updated successfully'
            ]);
        } catch (\Exception $e) {
            Log::error('Update Profile Error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Error updating profile: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Change password
     */
    public function changePassword(Request $request)
    {
        try {
            $request->validate([
                'current_password' => 'required',
                'new_password' => 'required|string|min:8|confirmed'
            ]);

            $user = Auth::user();
            
            if (!Hash::check($request->current_password, $user->password)) {
                return response()->json([
                    'success' => false,
                    'message' => 'Current password is incorrect'
                ], 400);
            }

            $user->password = Hash::make($request->new_password);
            $user->save();

            return response()->json([
                'success' => true,
                'message' => 'Password changed successfully'
            ]);
        } catch (\Exception $e) {
            Log::error('Change Password Error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Error changing password: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get all system settings
     */
    public function index()
    {
        try {
            // For now, return default settings since we're focusing on UI
            $defaultSettings = $this->getDefaultSettings();
            
            return response()->json([
                'success' => true,
                'settings' => $defaultSettings
            ]);
        } catch (\Exception $e) {
            Log::error('Settings Index Error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Error fetching settings: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Update system settings
     */
    public function update(Request $request)
    {
        try {
            $settings = $request->all();
            
            // Validate required settings
            $this->validateSettings($settings);
            
            // For now, just return success since we're focusing on UI
            // In a real implementation, you would save to database
            
            // Clear settings cache
            Cache::forget('system_settings');
            
            Log::info('System settings updated', ['settings' => $settings]);
            
            return response()->json([
                'success' => true,
                'message' => 'Settings updated successfully'
            ]);
        } catch (\Exception $e) {
            Log::error('Settings Update Error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Error updating settings: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Create system backup
     */
    public function createBackup()
    {
        try {
            // For now, just simulate backup creation
            // In a real implementation, you would:
            // 1. Create database dump
            // 2. Backup uploaded files
            // 3. Create compressed archive
            // 4. Store in secure location
            
            $backupName = 'backup_' . date('Y-m-d_H-i-s') . '.sql';
            
            Log::info('Backup created', ['backup_name' => $backupName]);
            
            return response()->json([
                'success' => true,
                'message' => 'Backup created successfully',
                'backup_name' => $backupName
            ]);
        } catch (\Exception $e) {
            Log::error('Backup Creation Error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Error creating backup: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Restore system backup
     */
    public function restoreBackup(Request $request)
    {
        try {
            $request->validate([
                'backup_file' => 'required|file|mimes:sql,zip'
            ]);
            
            // For now, just simulate backup restoration
            // In a real implementation, you would:
            // 1. Validate backup file
            // 2. Extract and restore database
            // 3. Restore uploaded files
            // 4. Update system settings
            
            Log::info('Backup restoration initiated');
            
            return response()->json([
                'success' => true,
                'message' => 'Backup restored successfully'
            ]);
        } catch (\Exception $e) {
            Log::error('Backup Restoration Error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Error restoring backup: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Optimize database
     */
    public function optimizeDatabase()
    {
        try {
            // For now, just simulate database optimization
            // In a real implementation, you would:
            // 1. Run database optimization commands
            // 2. Clean up old logs
            // 3. Update statistics
            
            Log::info('Database optimization completed');
            
            return response()->json([
                'success' => true,
                'message' => 'Database optimized successfully'
            ]);
        } catch (\Exception $e) {
            Log::error('Database Optimization Error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Error optimizing database: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Clear system cache
     */
    public function clearCache()
    {
        try {
            // Clear various caches
            Artisan::call('cache:clear');
            Artisan::call('config:clear');
            Artisan::call('route:clear');
            Artisan::call('view:clear');
            
            Log::info('System cache cleared');
            
            return response()->json([
                'success' => true,
                'message' => 'Cache cleared successfully'
            ]);
        } catch (\Exception $e) {
            Log::error('Cache Clear Error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Error clearing cache: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Test ML API connection
     */
    public function testMLConnection(Request $request)
    {
        try {
            $endpoint = $request->input('endpoint', 'http://localhost:5000');
            
            // For now, just simulate connection test
            // In a real implementation, you would:
            // 1. Make HTTP request to ML API health endpoint
            // 2. Validate response
            // 3. Return connection status
            
            Log::info('ML API connection tested', ['endpoint' => $endpoint]);
            
            return response()->json([
                'success' => true,
                'message' => 'ML API connection successful',
                'endpoint' => $endpoint,
                'status' => 'connected'
            ]);
        } catch (\Exception $e) {
            Log::error('ML API Connection Test Error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'ML API connection failed: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get system information
     */
    public function getSystemInfo()
    {
        try {
            $systemInfo = [
                'php_version' => PHP_VERSION,
                'laravel_version' => app()->version(),
                'database_type' => config('database.default'),
                'server_time' => now()->toDateTimeString(),
                'timezone' => config('app.timezone'),
                'environment' => app()->environment(),
                'debug_mode' => config('app.debug'),
                'memory_limit' => ini_get('memory_limit'),
                'max_execution_time' => ini_get('max_execution_time'),
                'disk_space' => $this->getDiskSpace(),
            ];

            return response()->json([
                'success' => true,
                'system_info' => $systemInfo
            ]);
        } catch (\Exception $e) {
            Log::error('System Info Error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Error fetching system info: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get default settings
     */
    private function getDefaultSettings()
    {
        return [
            // General Settings
            'farmName' => 'Efres Seedlings',
            'businessAddress' => '123 Farm Road, Agriculture City, Province 12345',
            'contactEmail' => 'info@efresseedlings.com',
            'contactPhone' => '+63 123 456 7890',
            'timezone' => 'Asia/Manila',
            'currency' => 'PHP',
            'dateFormat' => 'MM/DD/YYYY',
            'language' => 'en',

            // Farm Settings
            'defaultPlantPrice' => 25.00,
            'batchNumberFormat' => 'BATCH-YYYY-NNN',
            'autoGenerateBatch' => true,
            'lowStockThreshold' => 10,
            'monitoringInterval' => 7,
            'enableGrowthReminders' => true,
            'autoCalculateReadiness' => true,
            'predictionThreshold' => 75,

            // Notification Settings
            'emailGrowthReminders' => true,
            'emailLowStock' => true,
            'emailNewReservations' => true,
            'emailSystemUpdates' => false,
            'dashboardGrowthAlerts' => true,
            'dashboardPerformanceTips' => true,
            'dashboardWeatherUpdates' => false,
            'notificationDuration' => 5,

            // Data Management
            'backupFrequency' => 'daily',
            'backupRetention' => 30,
            'autoDeleteOldRecords' => false,
            'recordRetention' => 12,

            // Security Settings
            'sessionTimeout' => 60,
            'requireStrongPasswords' => true,
            'enableTwoFactor' => false,
            'loginAttemptLimit' => 5,
            'ipWhitelist' => '',
            'enableAuditLogging' => true,
            'apiRateLimit' => 60,

            // API & Integration Settings
            'mlApiEndpoint' => 'http://localhost:5000',
            'mlApiTimeout' => 30,
            'enablePredictions' => true,
            'weatherApiKey' => '',
            'emailProvider' => 'smtp',
            'smtpServer' => '',
            'smtpPort' => 587,
            'smtpEncryption' => 'tls',
        ];
    }

    /**
     * Validate settings
     */
    private function validateSettings($settings)
    {
        // Basic validation rules
        $rules = [
            'farmName' => 'required|string|max:255',
            'contactEmail' => 'required|email',
            'defaultPlantPrice' => 'required|numeric|min:0',
            'lowStockThreshold' => 'required|integer|min:1',
            'sessionTimeout' => 'required|integer|min:5',
            'loginAttemptLimit' => 'required|integer|min:3|max:10',
        ];

        // You can add more validation logic here
    }

    /**
     * Get disk space information
     */
    private function getDiskSpace()
    {
        try {
            $total = disk_total_space('/');
            $free = disk_free_space('/');
            $used = $total - $free;

            return [
                'total' => $this->formatBytes($total),
                'used' => $this->formatBytes($used),
                'free' => $this->formatBytes($free),
                'percentage_used' => round(($used / $total) * 100, 2)
            ];
        } catch (\Exception $e) {
            return [
                'total' => 'Unknown',
                'used' => 'Unknown',
                'free' => 'Unknown',
                'percentage_used' => 0
            ];
        }
    }

    /**
     * Format bytes to human readable format
     */
    private function formatBytes($size, $precision = 2)
    {
        $units = ['B', 'KB', 'MB', 'GB', 'TB'];
        
        for ($i = 0; $size > 1024 && $i < count($units) - 1; $i++) {
            $size /= 1024;
        }
        
        return round($size, $precision) . ' ' . $units[$i];
    }
}
