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
        Schema::create('predictions', function (Blueprint $table) {
            $table->id();
            
            // User and Plant References
            $table->unsignedBigInteger('user_id')->nullable();
            $table->string('batch_number')->nullable();
            $table->string('plant_id')->nullable();
            
            // Plant Information
            $table->string('seed_type');
            $table->string('plant_type')->nullable();
            
            // Input Parameters for Prediction
            $table->decimal('age_weeks', 8, 2)->nullable();
            $table->decimal('avg_height_cm', 8, 2)->nullable();
            $table->string('stage_description')->nullable();
            $table->string('soil_type')->nullable();
            $table->string('water_access')->nullable();
            $table->string('fertilizer')->nullable();
            
            // Prediction Results
            $table->boolean('ready_to_sell')->default(false);
            $table->string('readiness_status'); // "Ready to Sell" or "Not Ready to Sell"
            $table->decimal('confidence', 5, 2)->nullable(); // Confidence percentage
            $table->text('recommendation')->nullable();
            $table->integer('estimated_days_until_ready')->nullable();
            
            // Additional Analysis Data
            $table->json('feature_vector')->nullable(); // Store the feature vector used for prediction
            $table->json('input_data')->nullable(); // Store the original input data
            
            // Timestamps
            $table->timestamps();
            
            // Indexes
            $table->index(['user_id']);
            $table->index(['batch_number']);
            $table->index(['seed_type']);
            $table->index(['ready_to_sell']);
            $table->index(['created_at']);
            
            // Foreign key constraints
            $table->foreign('user_id')->references('id')->on('users')->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('predictions');
    }
};
