<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('payment_reminders', function (Blueprint $table) {
            $table->id();
            $table->foreignId('payment_id')->constrained()->cascadeOnDelete();
            $table->date('reminder_date');
            $table->string('channel', 20)->default('email');
            $table->string('status', 20)->default('queued');
            $table->text('message')->nullable();
            $table->timestamps();
            $table->unique(['payment_id', 'reminder_date']);
        });
    }

    public function down(): void { Schema::dropIfExists('payment_reminders'); }
};
