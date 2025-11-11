<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('plant_progress', function (Blueprint $table) {
            // Add unique constraint to prevent duplicate records for same plant on same date
            $table->unique(['plant_id', 'record_date'], 'unique_plant_progress_per_day');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('plant_progress', function (Blueprint $table) {
            // Drop the unique constraint
            $table->dropUnique('unique_plant_progress_per_day');
        });
    }
};
