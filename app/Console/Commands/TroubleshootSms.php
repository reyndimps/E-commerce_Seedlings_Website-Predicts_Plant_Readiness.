<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Services\SemaphoreSmsService;
use Illuminate\Support\Facades\Http;

class TroubleshootSms extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'sms:troubleshoot {phone : Phone number to troubleshoot}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Troubleshoot SMS delivery issues by testing different formats and checking account status';

    protected $smsService;

    /**
     * Create a new command instance.
     */
    public function __construct(SemaphoreSmsService $smsService)
    {
        parent::__construct();
        $this->smsService = $smsService;
    }

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $phone = $this->argument('phone');
        
        $this->info('SMS Delivery Troubleshooting Tool');
        $this->line("Testing phone number: {$phone}");
        $this->newLine();
        
        // Test 1: Check API Key
        $this->info('1. Checking API Configuration...');
        $apiKey = config('services.semaphore.api_key');
        if (empty($apiKey)) {
            $this->error('   ✗ API Key not configured');
            return Command::FAILURE;
        }
        $this->info('   ✓ API Key is configured');
        $this->newLine();
        
        // Test 2: Test different phone number formats
        $this->info('2. Testing phone number formats...');
        $formats = [
            $phone,
            '+63' . substr($phone, 1),
            '63' . substr($phone, 1),
            '0' . substr($phone, 1),
        ];
        
        foreach ($formats as $format) {
            $this->line("   Testing format: {$format}");
            $result = $this->smsService->sendSms($format, "Test message - format check");
            if ($result['success']) {
                $messageId = isset($result['message_id']) ? $result['message_id'] : 'N/A';
                $this->info("   ✓ Format '{$format}' accepted (Message ID: {$messageId})");
            } else {
                $this->error("   ✗ Format '{$format}' failed: {$result['message']}");
            }
        }
        $this->newLine();
        
        // Test 3: Check account status
        $this->info('3. Account Status Recommendations:');
        $this->line('   - Verify email address (done)');
        $this->line('   - Complete account profile (Billing Address, TIN)');
        $this->line('   - Check if account needs business verification');
        $this->line('   - Ensure account is not in trial/restricted mode');
        $this->newLine();
        
        // Test 4: Phone number validation
        $this->info('4. Phone Number Validation:');
        $normalized = preg_replace('/[^0-9]/', '', $phone);
        if (strlen($normalized) === 11 && substr($normalized, 0, 1) === '0') {
            $this->info('   ✓ Format appears correct (11 digits starting with 0)');
        } else {
            $this->warn('   ⚠ Format might be incorrect');
        }
        $this->line("   Normalized: {$normalized}");
        $this->line("   Network: Smart (as shown in API response)");
        $this->newLine();
        
        // Test 5: Recommendations
        $this->info('5. Troubleshooting Recommendations:');
        $this->warn('   • Contact Semaphore Support - Your messages are showing "Failed" status');
        $this->line('   • Verify the phone number is active and can receive SMS');
        $this->line('   • Check if the number is blocked or has SMS blocking enabled');
        $this->line('   • Try sending from Semaphore dashboard directly to test');
        $this->line('   • Check carrier settings (Smart network)');
        $this->line('   • Verify account has no restrictions after email verification');
        $this->newLine();
        
        $this->info('Troubleshooting complete. Check Semaphore dashboard or contact support for detailed failure reasons.');
        
        return Command::SUCCESS;
    }
}

