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
            if (Schema::hasColumn('plant_progress', 'soil_type')) {
                $table->dropColumn('soil_type');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('plant_progress', function (Blueprint $table) {
            if (!Schema::hasColumn('plant_progress', 'soil_type')) {
                $table->string('soil_type')->nullable()->after('height');
            }
        });
    }
};



