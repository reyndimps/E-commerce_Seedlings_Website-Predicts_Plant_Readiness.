<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Plant;
use App\Models\Payment;
use App\Models\User;
use App\Services\SemaphoreSmsService;
use Carbon\Carbon;
use Illuminate\Support\Facades\Log;

class NotifyBatchReady extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'batch:notify-ready {--dry-run : Run without sending SMS}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Send SMS notifications to customers when their plant batches reach expected_date';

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
        $this->info('Checking for batches ready to sell...');
        
        $dryRun = $this->option('dry-run');
        
        if ($dryRun) {
            $this->warn('DRY RUN MODE - No SMS will be sent');
        }

        // Get today's date
        $today = Carbon::today();

        // Find all verified payments and check their reserved_plants for ready batches
        // This approach works even if plants are soft-deleted
        $payments = Payment::where('status', 'verified')
            ->get();

        $readyPayments = [];
        
        foreach ($payments as $payment) {
            $reservedPlants = $payment->reserved_plants ?? [];
            
            if (!is_array($reservedPlants)) {
                continue;
            }

            foreach ($reservedPlants as $reservedPlant) {
                // Check if this plant has an expected_date that is today or in the past
                // Fallback: if missing in JSON, fetch from Plant model (including archived)
                $expectedDateStr = $reservedPlant['expected_date'] ?? null;
                if (!$expectedDateStr && isset($reservedPlant['id'])) {
                    $plantModel = \App\Models\Plant::withTrashed()->find($reservedPlant['id']);
                    if ($plantModel && $plantModel->expected_date) {
                        $expectedDateStr = is_string($plantModel->expected_date)
                            ? $plantModel->expected_date
                            : Carbon::parse($plantModel->expected_date)->format('Y-m-d');
                        // Also backfill batch/seed_type when available
                        $reservedPlant['batch_number'] = $reservedPlant['batch_number'] ?? $plantModel->batch_number;
                        $reservedPlant['seed_type'] = $reservedPlant['seed_type'] ?? $plantModel->seed_type;
                    }
                }

                if ($expectedDateStr) {
                    try {
                        $expectedDate = Carbon::parse($expectedDateStr);
                        if ($expectedDate->lte($today)) {
                            $batchNumber = $reservedPlant['batch_number'] ?? 'N/A';
                            $seedType = $reservedPlant['seed_type'] ?? 'Unknown';
                            if (!isset($readyPayments[$batchNumber])) {
                                $readyPayments[$batchNumber] = [];
                            }
                            $readyPayments[$batchNumber][] = [
                                'payment' => $payment,
                                'reserved_plant' => $reservedPlant,
                                'expected_date' => $expectedDate->format('Y-m-d'),
                                'seed_type' => $seedType
                            ];
                        }
                    } catch (\Exception $e) {
                        continue;
                    }
                } 
            }
        }

        if (empty($readyPayments)) {
            $this->info('No batches are ready for pickup today.');
            return Command::SUCCESS;
        }

        $this->info("Found " . count($readyPayments) . " batch(es) ready for pickup.");

        $notificationsSent = 0;
        $notificationsFailed = 0;
        $skipped = 0;

        foreach ($readyPayments as $batchNumber => $readyItems) {
            $firstItem = $readyItems[0];
            $seedType = $firstItem['seed_type'];
            $this->line("Processing Batch {$batchNumber} ({$seedType})...");

            // Group by payment to avoid sending multiple SMS to same user
            $paymentsByUser = [];
            foreach ($readyItems as $item) {
                $payment = $item['payment'];
                $userId = $payment->user_id;
                
                if (!isset($paymentsByUser[$userId])) {
                    $paymentsByUser[$userId] = [
                        'payment' => $payment,
                        'items' => []
                    ];
                }
                $paymentsByUser[$userId]['items'][] = $item;
            }

            foreach ($paymentsByUser as $userId => $userData) {
                $payment = $userData['payment'];
                $firstItem = $userData['items'][0];
                
                $user = $payment->user;
                
                if (!$user) {
                    $this->warn("  Payment {$payment->id} has no associated user");
                    $skipped++;
                    continue;
                }

                if (!$user->phone) {
                    $this->warn("  User {$user->id} ({$user->name}) has no phone number");
                    $skipped++;
                    continue;
                }

                $this->line("  Notifying user: {$user->name} ({$user->phone})");

                if (!$dryRun) {
                    // Get expected_date from the reserved plant data
                    $expectedDateFormatted = $firstItem['expected_date'] ?? null;
                    
                    $result = $this->smsService->sendBatchReadyNotification(
                        $user->phone,
                        $user->name,
                        $batchNumber,
                        $firstItem['seed_type'],
                        $payment->reservation_code ?? '',
                        $expectedDateFormatted
                    );

                    if ($result['success']) {
                        $this->info("    ✓ SMS sent successfully");
                        $notificationsSent++;
                        
                        Log::info('Batch ready notification sent', [
                            'user_id' => $user->id,
                            'batch_number' => $batchNumber,
                            'phone' => $user->phone,
                            'reservation_code' => $payment->reservation_code
                        ]);
                    } else {
                        $this->error("    ✗ Failed to send SMS: {$result['message']}");
                        $notificationsFailed++;
                        
                        Log::error('Batch ready notification failed', [
                            'user_id' => $user->id,
                            'batch_number' => $batchNumber,
                            'phone' => $user->phone,
                            'error' => $result['message']
                        ]);
                    }
                } else {
                    $this->line("    [DRY RUN] Would send SMS to {$user->phone}");
                    $notificationsSent++;
                }
            }
        }

        $this->newLine();
        $this->info("Summary:");
        $this->line("  Batches checked: " . count($readyPayments));
        $this->line("  Batches skipped: {$skipped}");
        $this->line("  Notifications sent: {$notificationsSent}");
        
        if (!$dryRun) {
            $this->line("  Notifications failed: {$notificationsFailed}");
        }

        return Command::SUCCESS;
    }
}

