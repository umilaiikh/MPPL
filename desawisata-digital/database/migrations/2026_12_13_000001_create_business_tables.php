<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('homestays', function (Blueprint $t) {
            $t->id();
            $t->string('name');
            $t->foreignId('owner_id')
                ->constrained('users')
                ->cascadeOnDelete();
            $t->string('district');
            $t->string('address');
            $t->string('type');
            $t->unsignedInteger('rooms');
            $t->text('description')->nullable();
            $t->string('status')->default('active');
            $t->timestamps();
        });

        Schema::create('tariffs', function (Blueprint $t) {
            $t->id();
            $t->string('name');
            $t->decimal('amount', 12, 2);
            $t->decimal('min_amount', 12, 2);
            $t->decimal('max_amount', 12, 2);
            $t->string('basis');
            $t->boolean('is_active')->default(true);
            $t->timestamps();
        });

        Schema::create('reservations', function (Blueprint $t) {
            $t->id();
            $t->string('code')->unique();

            $t->foreignId('homestay_id')
                ->constrained()
                ->cascadeOnDelete();

            $t->foreignId('created_by')
                ->constrained('users');

            $t->foreignId('agent_id')
                ->nullable()
                ->constrained('users');

            $t->string('guest_name');
            $t->string('guest_phone');
            $t->date('check_in');
            $t->date('check_out');
            $t->unsignedInteger('guests');
            $t->unsignedInteger('room_no');
            $t->decimal('rate', 12, 2);
            $t->string('status')->default('active');
            $t->text('notes')->nullable();
            $t->timestamps();

            $t->index([
                'homestay_id',
                'room_no',
                'check_in',
                'check_out'
            ]);
        });

        Schema::create('payments', function (Blueprint $t) {
            $t->id();

            $t->foreignId('reservation_id')
                ->constrained()
                ->cascadeOnDelete();

            $t->decimal('amount', 12, 2);
            $t->string('method');
            $t->string('status')->default('pending');
            $t->timestamp('paid_at')->nullable();
            $t->string('reference')->nullable();
            $t->timestamps();
        });

        Schema::create('quality_inspections', function (Blueprint $t) {
            $t->id();

            $t->foreignId('homestay_id')
                ->constrained()
                ->cascadeOnDelete();

            $t->foreignId('inspector_id')
                ->constrained('users');

            $t->date('inspection_date');
            $t->unsignedTinyInteger('score');
            $t->string('status');
            $t->text('notes')->nullable();
            $t->timestamps();
        });

        Schema::create('audit_logs', function (Blueprint $t) {
            $t->id();

            $t->foreignId('user_id')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $t->string('actor_name');
            $t->string('action');
            $t->string('entity');
            $t->string('entity_id')->nullable();
            $t->text('description');
            $t->timestamp('created_at')->useCurrent();
        });
    }

    public function down(): void
    {
        foreach ([
            'audit_logs',
            'quality_inspections',
            'payments',
            'reservations',
            'tariffs',
            'homestays'
        ] as $x) {
            Schema::dropIfExists($x);
        }
    }
};
