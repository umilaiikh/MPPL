<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('pilot_metrics', function (Blueprint $table) {
            $table->id();
            $table->date('period_end')->index();
            $table->decimal('record_discrepancy_percent', 5, 2)->nullable();
            $table->decimal('median_payment_days', 7, 2)->nullable();
            $table->decimal('non_compliance_percent', 5, 2)->nullable();
            $table->decimal('independent_usage_percent', 5, 2)->nullable();
            $table->decimal('cost_per_transaction_percent', 7, 2)->nullable();
            $table->text('notes')->nullable();
            $table->foreignId('recorded_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });
    }
    public function down(): void { Schema::dropIfExists('pilot_metrics'); }
};
