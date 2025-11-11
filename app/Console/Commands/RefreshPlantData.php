<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Artisan;

class RefreshPlantData extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'plants:refresh';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Refresh the plants table and seed it with sample data';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('Starting plant data refresh...');

        // Check if the plants table exists
        if (!Schema::hasTable('plants')) {
            $this->error('Plants table does not exist! Running migrations first...');
            
            // Run the migration for plants table
            $this->call('migrate', [
                '--path' => 'database/migrations/2024_01_01_000003_create_plants_table.php',
                '--force' => true
            ]);
        } else {
            $this->info('Plants table exists. Truncating before seeding...');
            
            // Truncate the plants table
            DB::table('plants')->truncate();
        }

        // Run the plant seeder
        $this->info('Seeding plants data...');
        $this->call('db:seed', [
            '--class' => 'Database\\Seeders\\PlantSeeder',
            '--force' => true
        ]);

        $this->info('Plant data refresh completed successfully!');
        
        return Command::SUCCESS;
    }
}
