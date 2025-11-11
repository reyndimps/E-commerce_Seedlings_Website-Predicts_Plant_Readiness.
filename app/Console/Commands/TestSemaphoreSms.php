<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Services\SemaphoreSmsService;

class TestSemaphoreSms extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'sms:test 
                            {phone : Phone number to send test SMS (e.g., 09123456789 or +639123456789)}
                            {--message= : Custom message to send}
                            {--reservation : Test reservation SMS message}
                            {--batch-ready : Test batch ready notification SMS}
                            {--pickup-reminder : Test pickup reminder SMS message}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Test Semaphore SMS API by sending a test message';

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
        $customMessage = $this->option('message');

        $this->info('📱 Testing Semaphore SMS API...');
        $this->line("Phone Number: {$phone}");
        
        // Show what type of test is being run
        if ($this->option('reservation')) {
            $this->comment('📋 Testing: Reservation Confirmation SMS');
        } elseif ($this->option('batch-ready')) {
            $this->comment('🌱 Testing: Batch Ready Notification SMS');
        } elseif ($this->option('pickup-reminder')) {
            $this->comment('⏰ Testing: Pickup Reminder SMS');
        } else {
            $this->comment('🧪 Testing: General SMS');
        }
        $this->newLine();
        
        // Check if API key is configured
        $apiKey = config('services.semaphore.api_key');
        if (empty($apiKey)) {
            $this->error('✗ SEMAPHORE_API_KEY is not configured in .env file');
            return Command::FAILURE;
        }
        
        $this->comment('Note: Ensure your Semaphore account email is verified, otherwise SMS may not be delivered even if credits are deducted.');
        $this->newLine();

        // Determine message based on options
        if ($customMessage) {
            $message = $customMessage;
        } elseif ($this->option('reservation')) {
            // Test reservation confirmation SMS
            $message = "Hello Test Customer! Your reservation has been confirmed. Reservation Code: TEST123. Total: P1,000.00. Please proceed with payment. Visit us at Cawa-cawa Purok 9, Catalunan Pequeno, Davao City. Thank you!";
        } elseif ($this->option('batch-ready')) {
            // Test batch ready notification
            $message = "Hello Test Customer! Your Mango plants (Batch MNG01) are now ready for pickup at Efres Seedlings. Reservation: TEST123. Visit us at Cawa-cawa Purok 9, Catalunan Pequeno, Davao City. Thank you!";
        } elseif ($this->option('pickup-reminder')) {
            // Test pickup reminder notification
            $message = "Hello Test Customer! Friendly reminder: your Mango plants (Batch MNG01) are still reserved and ready for pickup at Efres Seedlings. Reservation: TEST123. Visit us at Cawa-cawa Purok 9, Catalunan Pequeno, Davao City. Thank you!";
        } else {
            // Default test message
            $message = "Hello! This is a test SMS from Efres Seedlings. Your plant batch (Batch TEST01 - Mango) is now ready for pickup. Reservation: TEST123. Visit us at Cawa-cawa Purok 9, Catalunan Pequeno, Davao City. Thank you!";
        }

        $this->line("Message:");
        $this->line($message);
        $this->newLine();

        $this->info('Sending SMS...');
        
        try {
            $result = $this->smsService->sendSms($phone, $message);

            if ($result['success']) {
                $this->newLine();
                $this->info('✓ SMS sent successfully!');
                
                if (isset($result['message_id'])) {
                    $this->line("📨 Message ID: " . $result['message_id']);
                    $this->line("💡 To check status, run: php artisan sms:check-status " . $result['message_id']);
                }
                
                if (isset($result['status'])) {
                    $statusColor = match($result['status']) {
                        'Sent', 'Delivered' => 'green',
                        'Pending' => 'yellow',
                        'Failed', 'Rejected' => 'red',
                        default => 'white'
                    };
                    $this->line("📊 Delivery Status: <fg={$statusColor}>" . $result['status'] . "</>");
                }
                
                if (isset($result['warning'])) {
                    $this->newLine();
                    $this->warn('⚠️  IMPORTANT WARNING:');
                    $this->line($result['warning']);
                    $this->line("Please verify your email in the Semaphore dashboard to ensure messages are delivered.");
                }
                
                $this->newLine();
                $this->info('✅ SMS sent successfully!');
                $this->line("Check the phone ({$phone}) to see if the message was received.");
                $this->newLine();
                $this->line("Full Response:");
                if (isset($result['data'])) {
                    $this->line(json_encode($result['data'], JSON_PRETTY_PRINT));
                }

                return Command::SUCCESS;
            } else {
                $this->newLine();
                $this->error('✗ Failed to send SMS');
                $this->line("Error: " . ($result['message'] ?? 'Unknown error'));
                
                if (isset($result['error'])) {
                    $this->line("Details: " . json_encode($result['error'], JSON_PRETTY_PRINT));
                }

                return Command::FAILURE;
            }
        } catch (\Exception $e) {
            $this->newLine();
            $this->error('✗ Exception occurred');
            $this->line("Error: " . $e->getMessage());
            $this->line("File: " . $e->getFile() . ":" . $e->getLine());
            
            return Command::FAILURE;
        }
    }
}

