<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Http;

class DiagnoseFailedSms extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'sms:diagnose {phone : Phone number to diagnose}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Diagnose why SMS messages are failing for a specific phone number';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $phone = $this->argument('phone');
        $apiKey = config('services.semaphore.api_key');

        if (empty($apiKey)) {
            $this->error('✗ SEMAPHORE_API_KEY is not configured');
            return Command::FAILURE;
        }

        // Normalize phone number
        $normalized = preg_replace('/[^0-9]/', '', $phone);
        if (strlen($normalized) === 11 && substr($normalized, 0, 1) === '0') {
            $normalized = '63' . substr($normalized, 1);
        } elseif (strlen($normalized) === 10) {
            $normalized = '63' . $normalized;
        }

        $this->info('SMS Failure Diagnosis Report');
        $this->line("Phone Number: {$phone} (Normalized: {$normalized})");
        $this->newLine();

        try {
            // Get recent messages to this number
            $url = "https://api.semaphore.co/api/v4/messages";
            
            $response = Http::get($url, [
                'apikey' => $apiKey,
                'limit' => 50
            ]);

            if ($response->successful()) {
                $messages = $response->json();
                
                // Filter messages for this number
                $failedMessages = collect($messages)->filter(function ($msg) use ($normalized) {
                    $recipient = $msg['recipient'] ?? '';
                    return $recipient === $normalized && ($msg['status'] ?? '') === 'Failed';
                });

                if ($failedMessages->isEmpty()) {
                    $this->info('No failed messages found for this number in recent history.');
                    return Command::SUCCESS;
                }

                $this->warn("Found {$failedMessages->count()} failed message(s) for this number:");
                $this->newLine();

                // Show details of failed messages
                $this->table(
                    ['Message ID', 'Status', 'Network', 'Date', 'Message Preview'],
                    $failedMessages->take(5)->map(function ($msg) {
                        return [
                            $msg['message_id'] ?? 'N/A',
                            $msg['status'] ?? 'Unknown',
                            $msg['network'] ?? 'N/A',
                            isset($msg['created_at']) ? date('M d, H:i', strtotime($msg['created_at'])) : 'N/A',
                            isset($msg['message']) ? substr($msg['message'], 0, 30) . '...' : 'N/A'
                        ];
                    })->toArray()
                );

                $this->newLine();
                $this->info('Possible Reasons for Failure:');
                $this->newLine();

                // Check patterns
                $network = $failedMessages->first()['network'] ?? 'Unknown';
                $this->line("1. Network: {$network}");
                $this->comment('   → Smart network may have filtering or the number might be blocked');

                $this->newLine();
                $this->line('2. Account Profile Issues:');
                $this->comment('   → Check if Billing Address is filled in Account Settings');
                $this->comment('   → Verify TIN field (can use placeholder: 000-000-000)');
                $this->comment('   → Incomplete profiles may cause delivery failures');

                $this->newLine();
                $this->line('3. Phone Number Issues:');
                $this->comment('   → Number might be inactive or disconnected');
                $this->comment('   → DND (Do Not Disturb) service might be enabled');
                $this->comment('   → Number might be blocked by carrier');
                $this->comment('   → Try testing with a different number to isolate the issue');

                $this->newLine();
                $this->line('4. Carrier/Network Filtering:');
                $this->comment('   → Smart network may filter promotional/bulk messages');
                $this->comment('   → Messages might be caught in spam filters');
                $this->comment('   → Network congestion or maintenance');

                $this->newLine();
                $this->warn('RECOMMENDED ACTIONS:');
                $this->newLine();
                $this->line('1. Complete Semaphore Account Profile:');
                $this->line('   • Go to semaphore.co → Account Settings');
                $this->line('   • Fill in Billing Address (required)');
                $this->line('   • Fill in TIN (use 000-000-000 if not available)');
                $this->line('   • Save changes');
                $this->newLine();
                
                $this->line('2. Test Phone Number:');
                $this->line('   • Verify the number is active and can receive SMS');
                $this->line('   • Test receiving SMS from other sources');
                $this->line('   • Check if DND is enabled');
                $this->line('   • Try a different phone number');
                $this->newLine();
                
                $this->line('3. Contact Semaphore Support:');
                $this->line('   • Click "Support" button in dashboard');
                $this->line('   • Provide: Phone number, Message IDs, Account email');
                $this->line('   • Ask for specific failure reason for this number');
                $this->line('   • Request account activation check');

                return Command::SUCCESS;
            } else {
                $this->error('Failed to retrieve message history');
                return Command::FAILURE;
            }
        } catch (\Exception $e) {
            $this->error('Exception: ' . $e->getMessage());
            return Command::FAILURE;
        }
    }
}

