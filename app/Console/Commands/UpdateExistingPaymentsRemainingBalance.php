<?php

namespace App\Console\Commands;

use App\Models\Payment;
use Illuminate\Console\Command;

class UpdateExistingPaymentsRemainingBalance extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'payments:update-remaining-balance';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Update existing payments with correct remaining balance calculation';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('Starting update of existing payments remaining balance...');

        // Get all payments that have remaining_balance as 0 or null
        $payments = Payment::where(function($query) {
            $query->where('remaining_balance', 0)
                  ->orWhereNull('remaining_balance');
        })->get();

        if ($payments->isEmpty()) {
            $this->info('No payments found that need updating.');
            return;
        }

        $this->info("Found {$payments->count()} payments to update.");

        $updatedCount = 0;

        foreach ($payments as $payment) {
            // Calculate remaining balance: subtotal - downpayment_amount
            $subtotal = $payment->subtotal ?? 0;
            $downpaymentAmount = $payment->downpayment_amount ?? 0;
            $remainingBalance = $subtotal - $downpaymentAmount;

            // Update the payment
            $payment->update([
                'remaining_balance' => $remainingBalance
            ]);

            $this->line("Updated Payment ID {$payment->id}: Subtotal ₱{$subtotal} - Downpayment ₱{$downpaymentAmount} = Remaining Balance ₱{$remainingBalance}");
            $updatedCount++;
        }

        $this->info("Successfully updated {$updatedCount} payments with correct remaining balance.");
    }
}
