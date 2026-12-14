<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('homestays', function (Blueprint $t) {
            $t->unsignedInteger('max_guests')
                ->default(30)
                ->after('rooms');

            $t->string('qr_token', 64)
                ->nullable()
                ->unique()
                ->after('status');
        });

        Schema::table('reservations', function (Blueprint $t) {
            $t->foreignId('tariff_id')
                ->nullable()
                ->after('homestay_id')
                ->constrained('tariffs')
                ->nullOnDelete();

            $t->unsignedInteger('actual_visitors')
                ->nullable()
                ->after('guests');
        });

        Schema::table('payments', function (Blueprint $t) {
            $t->date('due_date')
                ->nullable()
                ->after('reference');
        });

        Schema::create('tariff_histories', function (Blueprint $t) {
            $t->id();

            $t->foreignId('tariff_id')
                ->constrained()
                ->cascadeOnDelete();

            $t->string('name');
            $t->decimal('amount', 12, 2);
            $t->decimal('min_amount', 12, 2);
            $t->decimal('max_amount', 12, 2);
            $t->string('basis');

            $t->foreignId('changed_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $t->string('change_note')->nullable();
            $t->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tariff_histories');

        Schema::table('payments', function (Blueprint $t) {
            $t->dropColumn('due_date');
        });

        Schema::table('reservations', function (Blueprint $t) {
            $t->dropConstrainedForeignId('tariff_id');
            $t->dropColumn('actual_visitors');
        });

        Schema::table('homestays', function (Blueprint $t) {
            $t->dropUnique(['qr_token']);
            $t->dropColumn(['max_guests', 'qr_token']);
        });
    }
};
