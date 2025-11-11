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
            if (Schema::hasColumn('plant_progress', 'notes')) {
                $table->dropColumn('notes');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('plant_progress', function (Blueprint $table) {
            if (!Schema::hasColumn('plant_progress', 'notes')) {
                $table->text('notes')->nullable()->after('care_activities');
            }
        });
    }
};
