<?php

namespace App\Console\Commands;

use App\Models\PlantProgress;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class CleanDuplicateProgressRecords extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'progress:clean-duplicates';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Clean up duplicate plant progress records, keeping only the latest record for each plant per date';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('Starting cleanup of duplicate progress records...');

        // Find duplicates grouped by plant_id and record_date
        $duplicates = PlantProgress::select('plant_id', 'record_date', DB::raw('COUNT(*) as count'))
            ->groupBy('plant_id', 'record_date')
            ->having('count', '>', 1)
            ->get();

        if ($duplicates->isEmpty()) {
            $this->info('No duplicate records found.');
            return;
        }

        $totalDeleted = 0;

        foreach ($duplicates as $duplicate) {
            $this->info("Found {$duplicate->count} records for Plant ID {$duplicate->plant_id} on {$duplicate->record_date}");

            // Get all records for this plant and date, ordered by created_at desc
            $records = PlantProgress::where('plant_id', $duplicate->plant_id)
                ->where('record_date', $duplicate->record_date)
                ->orderBy('created_at', 'desc')
                ->get();

            // Keep the first (latest) record, delete the rest
            $keepRecord = $records->first();
            $toDelete = $records->skip(1);

            foreach ($toDelete as $record) {
                $record->delete();
                $totalDeleted++;
                $this->line("  Deleted duplicate record ID: {$record->id}");
            }

            $this->info("  Kept record ID: {$keepRecord->id} (latest)");
        }

        $this->info("Cleanup completed. Deleted {$totalDeleted} duplicate records.");
    }
}
