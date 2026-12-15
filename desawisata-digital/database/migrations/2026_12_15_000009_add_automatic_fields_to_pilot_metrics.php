<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('pilot_metrics', function (Blueprint $table) {
            $table->date('period_start')->nullable();

            $table->unsignedInteger('m1_sample_count')->nullable();
            $table->unsignedInteger('m1_mismatch_count')->nullable();

            $table->unsignedInteger('m2_payment_count')->nullable();
            $table->unsignedInteger('m3_inspection_count')->nullable();

            $table->unsignedInteger('m4_active_owner_count')->nullable();
            $table->unsignedInteger('m4_total_owner_count')->nullable();

            $table->decimal('actual_operational_cost', 14, 2)->nullable();
            $table->decimal('baseline_cost_per_transaction', 14, 2)->nullable();
            $table->unsignedInteger('m5_transaction_count')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('pilot_metrics', function (Blueprint $table) {
            $table->dropColumn([
                'period_start',
                'm1_sample_count',
                'm1_mismatch_count',
                'm2_payment_count',
                'm3_inspection_count',
                'm4_active_owner_count',
                'm4_total_owner_count',
                'actual_operational_cost',
                'baseline_cost_per_transaction',
                'm5_transaction_count',
            ]);
        });
    }
};
