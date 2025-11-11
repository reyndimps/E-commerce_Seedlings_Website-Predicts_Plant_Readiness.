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
        Schema::table('plants', function (Blueprint $table) {
            // Remove date_ready_to_sell column
            $table->dropColumn('date_ready_to_sell');
            
            // Add new columns
            $table->date('date_planted')->nullable()->after('description');
            $table->string('soil_type')->nullable()->after('date_planted');
            $table->string('water_access')->nullable()->after('soil_type');
            $table->string('fertilizer')->nullable()->after('water_access');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('plants', function (Blueprint $table) {
            // Add back date_ready_to_sell
            $table->date('date_ready_to_sell')->nullable()->after('status');
            
            // Remove the new columns
            $table->dropColumn([
                'date_planted',
                'soil_type', 
                'water_access',
                'fertilizer'
            ]);
        });
    }
};
