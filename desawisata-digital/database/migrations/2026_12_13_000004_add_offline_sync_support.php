<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('reservations', function (Blueprint $table) {
            $table->uuid('client_uuid')->nullable()->unique();
        });

        Schema::create('offline_sync_events', function (Blueprint $table) {
            $table->id();
            $table->uuid('client_uuid')->unique();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('reservation_id')->nullable()->constrained()->nullOnDelete();
            $table->string('status', 30);
            $table->timestamps();
            $table->index(['status', 'created_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('offline_sync_events');
        Schema::table('reservations', fn (Blueprint $table) => $table->dropUnique(['client_uuid']));
        Schema::table('reservations', fn (Blueprint $table) => $table->dropColumn('client_uuid'));
    }
};
