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
            // Remove unused columns
            if (Schema::hasColumn('predictions', 'water_access')) {
                $table->dropColumn('water_access');
            }
            if (Schema::hasColumn('predictions', 'confidence')) {
                $table->dropColumn('confidence');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('predictions', function (Blueprint $table) {
            // Restore columns if needed
            if (!Schema::hasColumn('predictions', 'water_access')) {
                $table->string('water_access')->nullable()->after('soil_type');
            }
            if (!Schema::hasColumn('predictions', 'confidence')) {
                $table->decimal('confidence', 5, 2)->nullable()->after('readiness_status');
            }
        });
    }
};
