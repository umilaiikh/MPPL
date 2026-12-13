<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('reservations', function (Blueprint $table) {
            if (! Schema::hasColumn('reservations', 'estimated_visitors')) {
                $table->unsignedInteger('estimated_visitors')->nullable()->after('guests');
            }
            if (! Schema::hasColumn('reservations', 'qr_token')) {
                $table->string('qr_token', 64)->nullable()->unique()->after('actual_visitors');
            }
        });
    }

    public function down(): void
    {
        Schema::table('reservations', function (Blueprint $table) {
            if (Schema::hasColumn('reservations', 'qr_token')) {
                $table->dropUnique(['qr_token']);
                $table->dropColumn('qr_token');
            }
            if (Schema::hasColumn('reservations', 'estimated_visitors')) {
                $table->dropColumn('estimated_visitors');
            }
        });
    }
};
