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
        Schema::create('plant_progress', function (Blueprint $table) {
            $table->id();
            
            // Plant Reference
            $table->unsignedBigInteger('plant_id');
            
            // Record Information
            $table->date('record_date');
            
            // Growth Measurements
            $table->decimal('height', 8, 2)->nullable(); // Height in cm
            $table->string('soil_type')->nullable(); // Soil type for ML predictions
            
            // Care Activities
            $table->string('watering_frequency')->nullable(); // Daily, Every 2 days, etc.
            $table->string('fertilizer_type')->nullable(); // Type of fertilizer used
            $table->json('care_activities')->nullable(); // Other care activities like pruning, pest treatment
            
            // Notes and Observations
            $table->text('notes')->nullable();
            
            // Timestamps
            $table->timestamps();
            
            // Indexes
            $table->index(['plant_id']);
            $table->index(['record_date']);
            $table->index(['created_at']);
            
            // Foreign key constraints
            $table->foreign('plant_id')->references('id')->on('plants')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('plant_progress');
    }
};
