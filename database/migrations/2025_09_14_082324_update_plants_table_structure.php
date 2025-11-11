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
            // Add image column if it doesn't exist
            if (!Schema::hasColumn('plants', 'image')) {
                $table->string('image')->nullable()->after('description');
            }
            
            // Remove unwanted columns if they exist
            if (Schema::hasColumn('plants', 'soil_type')) {
                $table->dropColumn('soil_type');
            }
            if (Schema::hasColumn('plants', 'water_access')) {
                $table->dropColumn('water_access');
            }
            if (Schema::hasColumn('plants', 'fertilizer')) {
                $table->dropColumn('fertilizer');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('plants', function (Blueprint $table) {
            // Remove image column
            if (Schema::hasColumn('plants', 'image')) {
                $table->dropColumn('image');
            }
            
            // Add back the removed columns
            $table->string('soil_type')->nullable();
            $table->string('water_access')->nullable();
            $table->string('fertilizer')->nullable();
        });
    }
};
