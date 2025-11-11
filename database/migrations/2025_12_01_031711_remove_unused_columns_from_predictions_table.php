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
            if (Schema::hasColumn('predictions', 'avg_height_in')) {
                $table->dropColumn('avg_height_in');
            }
            if (Schema::hasColumn('predictions', 'care_instructions')) {
                $table->dropColumn('care_instructions');
            }
            if (Schema::hasColumn('predictions', 'current_stage')) {
                $table->dropColumn('current_stage');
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
            if (!Schema::hasColumn('predictions', 'avg_height_in')) {
                $table->decimal('avg_height_in', 8, 2)->nullable()->after('avg_height_cm');
            }
            if (!Schema::hasColumn('predictions', 'care_instructions')) {
                $table->text('care_instructions')->nullable()->after('recommendation');
            }
            if (!Schema::hasColumn('predictions', 'current_stage')) {
                $table->string('current_stage')->nullable()->after('stage_description');
            }
        });
    }
};
