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
            $table->integer('plants_sold')->default(0)->after('stock');
            $table->integer('plants_rejected')->default(0)->after('plants_sold');
            $table->integer('plants_dead')->default(0)->after('plants_rejected');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('plants', function (Blueprint $table) {
            $table->dropColumn(['plants_sold', 'plants_rejected', 'plants_dead']);
        });
    }
};
