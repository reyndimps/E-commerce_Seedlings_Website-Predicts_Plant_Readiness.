<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('payments', function (Blueprint $table) {
            $table->timestamp('picked_up_at')->nullable()->after('verified_by');
            $table->timestamp('remaining_balance_paid_at')->nullable()->after('picked_up_at');
            $table->timestamp('completed_at')->nullable()->after('remaining_balance_paid_at');
            $table->foreignId('completed_by')->nullable()->after('completed_at')->constrained('users')->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('payments', function (Blueprint $table) {
            $table->dropConstrainedForeignId('completed_by');
            $table->dropColumn(['picked_up_at', 'remaining_balance_paid_at', 'completed_at']);
        });
    }
};
