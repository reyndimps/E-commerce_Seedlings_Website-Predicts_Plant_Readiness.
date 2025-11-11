<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('batch_alerts', function (Blueprint $table) {
            $table->id();
            $table->string('kind', 32);
            $table->string('batch_number')->nullable();
            $table->string('seed_type')->nullable();
            $table->text('message')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('batch_alerts');
    }
};
