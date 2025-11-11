<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('plants', function (Blueprint $table) {
            // Drop the old unique index on seed_type if it exists
            try {
                $table->dropUnique('plants_seed_type_unique');
            } catch (\Throwable $e) {
                // index may already be gone; ignore
            }

            // Optional: prevent exact duplicates while allowing same seed_type
            // Unique across seed_type + varieties + batch_number
            try {
                $table->unique(['seed_type', 'varieties', 'batch_number'], 'plants_seed_variety_batch_unique');
            } catch (\Throwable $e) {
                // ignore if already exists
            }
        });
    }

    public function down(): void
    {
        Schema::table('plants', function (Blueprint $table) {
            // Recreate the original unique index on seed_type (if you ever rollback)
            try {
                $table->dropUnique('plants_seed_variety_batch_unique');
            } catch (\Throwable $e) {
                // ignore
            }
            try {
                $table->unique('seed_type', 'plants_seed_type_unique');
            } catch (\Throwable $e) {
                // ignore
            }
        });
    }
};


