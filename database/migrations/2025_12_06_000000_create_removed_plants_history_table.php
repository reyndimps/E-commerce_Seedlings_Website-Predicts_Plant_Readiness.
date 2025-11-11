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
        Schema::create('removed_plants_history', function (Blueprint $table) {
            $table->id();
            $table->string('batch_number');
            $table->string('plant_type');
            $table->integer('quantity');
            $table->string('stage')->nullable();
            $table->date('removed_date');
            $table->timestamps();
            
            // Indexes for faster queries
            $table->index('batch_number');
            $table->index('removed_date');
            $table->index('plant_type');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('removed_plants_history');
    }
};










