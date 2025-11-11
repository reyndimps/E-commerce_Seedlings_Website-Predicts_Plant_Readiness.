<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // Add 'claimed' status to the payments.status enum
        DB::statement("ALTER TABLE `payments` MODIFY `status` ENUM('pending','verified','claimed','rejected') NOT NULL DEFAULT 'pending'");
    }

    public function down(): void
    {
        // Convert any claimed rows back to verified before removing enum value
        DB::statement("UPDATE `payments` SET `status` = 'verified' WHERE `status` = 'claimed'");
        DB::statement("ALTER TABLE `payments` MODIFY `status` ENUM('pending','verified','rejected') NOT NULL DEFAULT 'pending'");
    }
};
