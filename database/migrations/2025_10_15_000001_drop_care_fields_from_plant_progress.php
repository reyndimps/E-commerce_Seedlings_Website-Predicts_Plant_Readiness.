<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('plant_progress', function (Blueprint $table) {
            if (Schema::hasColumn('plant_progress', 'watering_frequency')) {
                $table->dropColumn('watering_frequency');
            }
            if (Schema::hasColumn('plant_progress', 'care_activities')) {
                $table->dropColumn('care_activities');
            }
        });
    }

    public function down(): void
    {
        Schema::table('plant_progress', function (Blueprint $table) {
            // Restore columns as nullable to avoid data issues
            if (!Schema::hasColumn('plant_progress', 'watering_frequency')) {
                $table->string('watering_frequency')->nullable();
            }
            if (!Schema::hasColumn('plant_progress', 'care_activities')) {
                $table->json('care_activities')->nullable();
            }
        });
    }
};


