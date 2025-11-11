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
        // Rename avg_height_cm to avg_height_in
        Schema::table('predictions', function (Blueprint $table) {
            if (Schema::hasColumn('predictions', 'avg_height_cm')) {
                $table->renameColumn('avg_height_cm', 'avg_height_in');
            }
        });
        
        // Convert existing cm values to inches (divide by 2.54)
        DB::statement('UPDATE predictions SET avg_height_in = avg_height_in / 2.54 WHERE avg_height_in IS NOT NULL');
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Convert inches back to cm (multiply by 2.54)
        DB::statement('UPDATE predictions SET avg_height_in = avg_height_in * 2.54 WHERE avg_height_in IS NOT NULL');
        
        // Rename back to avg_height_cm
        Schema::table('predictions', function (Blueprint $table) {
            if (Schema::hasColumn('predictions', 'avg_height_in')) {
                $table->renameColumn('avg_height_in', 'avg_height_cm');
            }
        });
    }
};
