<?php

namespace App\Console\Commands;

use App\Models\Payment;
use App\Services\SemaphoreSmsService;
use Carbon\Carbon;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;

class RemindReservationPickup extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'reservation:remind-pickup
                            {--dry-run : Run without sending SMS}
                            {--phone= : Override phone number for testing (sends to this number instead of user phone)}
                            {--days=7 : Days after expected_date before sending reminder}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Send SMS reminder to buyers to pick up their reserved plants after a set number of days';

    public function __construct(protected SemaphoreSmsService $smsService)
    {
        parent::__construct();
    }

    public function handle(): int
    {
        $dryRun = (bool) $this->option('dry-run');
        $overridePhone = $this->option('phone');
        $days = (int) $this->option('days');
        if ($days <= 0) $days = 7;

        $today = Carbon::today();
        $threshold = $today->copy()->subDays($days);

        $this->info('Checking for reservation pickups to remind...');
        $this->line('Threshold expected_date <= ' . $threshold->toDateString() . " (days={$days})");

        if ($dryRun) {
            $this->warn('DRY RUN MODE - No SMS will be sent');
        }

        if ($overridePhone) {
            $this->warn('PHONE OVERRIDE - All SMS will be sent to: ' . $overridePhone);
        }

        $payments = Payment::with('user')
            ->where('status', 'verified')
            ->get();

        $candidates = [];

        foreach ($payments as $payment) {
            $reservedPlants = $payment->reserved_plants ?? [];
            if (!is_array($reservedPlants) || empty($reservedPlants)) continue;

            foreach ($reservedPlants as $reservedPlant) {
                $expectedDateStr = $reservedPlant['expected_date'] ?? null;
                if (!$expectedDateStr) continue;

                try {
                    $expectedDate = Carbon::parse($expectedDateStr);
                } catch (\Exception $e) {
                    continue;
                }

                if ($expectedDate->gt($threshold)) continue;

                $batchNumber = $reservedPlant['batch_number'] ?? null;
                $seedType = $reservedPlant['seed_type'] ?? null;

                if (!$batchNumber || !$seedType) continue;

                $candidates[] = [
                    'payment' => $payment,
                    'batch_number' => (string) $batchNumber,
                    'seed_type' => (string) $seedType,
                    'expected_date' => $expectedDate,
                ];
            }
        }

        if (empty($candidates)) {
            $this->info('No reservation pickups found that need reminders.');
            return Command::SUCCESS;
        }

        $sent = 0;
        $skipped = 0;
        $failed = 0;

        foreach ($candidates as $c) {
            /** @var Payment $payment */
            $payment = $c['payment'];
            $user = $payment->user;

            if (!$user) {
                $skipped++;
                continue;
            }

            $phone = $overridePhone ?: ($user->phone ?? null);
            if (!$phone) {
                $skipped++;
                continue;
            }

            $batchNumber = $c['batch_number'];
            $seedType = $c['seed_type'];

            // Prevent repeated reminders for the same payment + batch
            $reminders = is_array($payment->pickup_reminders) ? $payment->pickup_reminders : [];
            $key = $batchNumber;
            if (isset($reminders[$key])) {
                $skipped++;
                continue;
            }

            $this->line("Reminding {$user->name} ({$phone}) - Batch {$batchNumber} ({$seedType})");

            if ($dryRun) {
                $sent++;
                continue;
            }

            $result = $this->smsService->sendPickupReminderNotification(
                $phone,
                $user->name,
                $batchNumber,
                $seedType,
                $payment->reservation_code ?? ''
            );

            if (!empty($result['success'])) {
                $reminders[$key] = [
                    'sent_at' => Carbon::now()->toDateTimeString(),
                    'days' => $days,
                ];
                $payment->pickup_reminders = $reminders;
                $payment->save();

                $sent++;

                Log::info('Pickup reminder SMS sent', [
                    'payment_id' => $payment->id,
                    'user_id' => $user->id,
                    'phone' => $phone,
                    'batch_number' => $batchNumber,
                    'seed_type' => $seedType,
                    'days' => $days,
                ]);
            } else {
                $failed++;

                Log::error('Pickup reminder SMS failed', [
                    'payment_id' => $payment->id,
                    'user_id' => $user->id,
                    'phone' => $phone,
                    'batch_number' => $batchNumber,
                    'seed_type' => $seedType,
                    'days' => $days,
                    'error' => $result['message'] ?? 'Unknown error'
                ]);
            }
        }

        $this->newLine();
        $this->info('Summary:');
        $this->line('  Candidates: ' . count($candidates));
        $this->line("  Sent: {$sent}");
        $this->line("  Skipped: {$skipped}");
        if (!$dryRun) {
            $this->line("  Failed: {$failed}");
        }

        return Command::SUCCESS;
    }
}
