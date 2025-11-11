<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Http;

class CheckRecentMessages extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'sms:check-recent {--limit=10 : Number of recent messages to check}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Check the status of recent SMS messages sent';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $limit = $this->option('limit');
        $apiKey = config('services.semaphore.api_key');

        if (empty($apiKey)) {
            $this->error('✗ SEMAPHORE_API_KEY is not configured in .env file');
            return Command::FAILURE;
        }

        $this->info("Checking last {$limit} messages...");
        $this->newLine();

        try {
            $url = "https://semaphore.co/api/v4/messages";
            
            $response = Http::get($url, [
                'apikey' => $apiKey,
                'limit' => $limit
            ]);

            if ($response->successful()) {
                $data = $response->json();
                
                if (empty($data)) {
                    $this->warn('No messages found.');
                    return Command::SUCCESS;
                }

                $this->table(
                    ['Message ID', 'Recipient', 'Status', 'Network', 'Created At'],
                    collect($data)->map(function ($message) {
                        return [
                            $message['message_id'] ?? 'N/A',
                            $message['recipient'] ?? 'N/A',
                            $message['status'] ?? 'Unknown',
                            $message['network'] ?? 'N/A',
                            isset($message['created_at']) ? date('Y-m-d H:i:s', strtotime($message['created_at'])) : 'N/A'
                        ];
                    })->toArray()
                );
                
                $this->newLine();
                
                // Show status summary
                $statusCounts = collect($data)->groupBy('status')->map->count();
                $this->info('Status Summary:');
                foreach ($statusCounts as $status => $count) {
                    $color = match($status) {
                        'Sent', 'Delivered' => 'green',
                        'Failed', 'Rejected' => 'red',
                        'Pending' => 'yellow',
                        default => 'white'
                    };
                    $this->line("  {$status}: {$count}");
                }
                
                return Command::SUCCESS;
            } else {
                $this->error('Failed to retrieve messages');
                $this->line("Response: " . $response->body());
                return Command::FAILURE;
            }
        } catch (\Exception $e) {
            $this->error('Exception occurred: ' . $e->getMessage());
            return Command::FAILURE;
        }
    }
}

