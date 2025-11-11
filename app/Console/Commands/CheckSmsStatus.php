<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Http;

class CheckSmsStatus extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'sms:check-status {message_id : The message ID to check}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Check the delivery status of a sent SMS message';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $messageId = $this->argument('message_id');
        $apiKey = config('services.semaphore.api_key');

        if (empty($apiKey)) {
            $this->error('✗ SEMAPHORE_API_KEY is not configured in .env file');
            return Command::FAILURE;
        }

        $this->info("Checking status for Message ID: {$messageId}");
        $this->newLine();

        try {
            $url = "https://semaphore.co/api/v4/messages/{$messageId}";
            
            $response = Http::get($url, [
                'apikey' => $apiKey
            ]);

            if ($response->successful()) {
                $data = $response->json();
                
                $this->info('Message Status Details:');
                $this->newLine();
                
                if (isset($data['status'])) {
                    $status = $data['status'];
                    $statusColor = match($status) {
                        'Sent', 'Delivered' => 'info',
                        'Failed', 'Rejected' => 'error',
                        'Pending' => 'comment',
                        default => 'line'
                    };
                    
                    $this->line("Status: <fg={$statusColor}>{$status}</>");
                }
                
                if (isset($data['recipient'])) {
                    $this->line("Recipient: " . $data['recipient']);
                }
                
                if (isset($data['message'])) {
                    $this->line("Message: " . substr($data['message'], 0, 50) . '...');
                }
                
                if (isset($data['created_at'])) {
                    $this->line("Sent At: " . $data['created_at']);
                }
                
                if (isset($data['updated_at'])) {
                    $this->line("Last Updated: " . $data['updated_at']);
                }
                
                $this->newLine();
                $this->line("Full Response:");
                $this->line(json_encode($data, JSON_PRETTY_PRINT));
                
                return Command::SUCCESS;
            } else {
                $this->error('Failed to check message status');
                $this->line("Response: " . $response->body());
                return Command::FAILURE;
            }
        } catch (\Exception $e) {
            $this->error('Exception occurred: ' . $e->getMessage());
            return Command::FAILURE;
        }
    }
}

