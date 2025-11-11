<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Plant;

class UpdateDisplayStock extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:update-display-stock';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Update display_stock for all existing plants to 95% of their stock';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('Updating display_stock for all plants...');
        
        $plants = Plant::all();
        $updated = 0;
        
        foreach ($plants as $plant) {
            $displayStock = floor($plant->stock * 0.95);
            $plant->display_stock = $displayStock;
            $plant->save();
            $updated++;
            
            $this->line("Updated plant {$plant->id} ({$plant->seed_type}): stock={$plant->stock}, display_stock={$displayStock}");
        }
        
        $this->info("Successfully updated {$updated} plants with display_stock values.");
    }
}
