<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Reset auto-increment to start from 1
        DB::statement('ALTER TABLE payments AUTO_INCREMENT = 1');
        
        // Update existing payment ID to 1 if it exists
        $existingPayment = DB::table('payments')->first();
        if ($existingPayment && $existingPayment->id != 1) {
            // Temporarily disable foreign key checks
            DB::statement('SET FOREIGN_KEY_CHECKS=0');
            
            // Update the payment ID to 1
            DB::table('payments')
                ->where('id', $existingPayment->id)
                ->update(['id' => 1]);
            
            // Re-enable foreign key checks
            DB::statement('SET FOREIGN_KEY_CHECKS=1');
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // This migration is not reversible as it changes primary key values
        // In a production environment, you would need to backup data first
    }
};
