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
        Schema::table('predictions', function (Blueprint $table) {
            // Add avg_height_cm if it doesn't exist (for backward compatibility)
            if (!Schema::hasColumn('predictions', 'avg_height_cm')) {
                $table->decimal('avg_height_cm', 8, 2)->nullable()->after('age_weeks');
            }
            
            // Add stage_description if it doesn't exist (for backward compatibility)
            if (!Schema::hasColumn('predictions', 'stage_description')) {
                $table->string('stage_description')->nullable()->after('avg_height_cm');
            }
            
            // Add soil_type if it doesn't exist
            if (!Schema::hasColumn('predictions', 'soil_type')) {
                $table->string('soil_type')->nullable()->after('stage_description');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('predictions', function (Blueprint $table) {
            if (Schema::hasColumn('predictions', 'avg_height_cm')) {
                $table->dropColumn('avg_height_cm');
            }
            if (Schema::hasColumn('predictions', 'stage_description')) {
                $table->dropColumn('stage_description');
            }
            if (Schema::hasColumn('predictions', 'soil_type')) {
                $table->dropColumn('soil_type');
            }
        });
    }
};
