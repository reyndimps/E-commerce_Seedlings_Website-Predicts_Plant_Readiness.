<?php

namespace App\Console\Commands;

use App\Models\BatchAlert;
use Illuminate\Console\Command;

class CreateBatchAlert extends Command
{
    protected $signature = 'batch:alert {kind : grafting|market|transplant|maturity} {batch_number?} {seed_type?} {--message=}';

    protected $description = 'Create a batch alert for the Batch Progress Tracking page';

    public function handle()
    {
        $kind = (string) $this->argument('kind');
        $batchNumber = $this->argument('batch_number');
        $seedType = $this->argument('seed_type');
        $message = $this->option('message');

        $alert = BatchAlert::create([
            'kind' => $kind,
            'batch_number' => $batchNumber ? (string) $batchNumber : null,
            'seed_type' => $seedType ? (string) $seedType : null,
            'message' => $message ? (string) $message : null,
        ]);

        $this->info('Created batch alert #' . $alert->id);

        return Command::SUCCESS;
    }
}
