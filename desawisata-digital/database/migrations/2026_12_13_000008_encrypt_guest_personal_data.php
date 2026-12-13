<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('reservations', function (Blueprint $table) {
            $table->text('guest_name')->change();
            $table->text('guest_phone')->change();
        });

        DB::table('reservations')->select('id', 'guest_name', 'guest_phone')->orderBy('id')->chunk(100, function ($rows) {
            foreach ($rows as $row) {
                DB::table('reservations')->where('id', $row->id)->update([
                    'guest_name' => Crypt::encryptString($row->guest_name),
                    'guest_phone' => Crypt::encryptString($row->guest_phone),
                ]);
            }
        });
    }

    public function down(): void
    {
        DB::table('reservations')->select('id', 'guest_name', 'guest_phone')->orderBy('id')->chunk(100, function ($rows) {
            foreach ($rows as $row) {
                DB::table('reservations')->where('id', $row->id)->update([
                    'guest_name' => Crypt::decryptString($row->guest_name),
                    'guest_phone' => Crypt::decryptString($row->guest_phone),
                ]);
            }
        });
        Schema::table('reservations', function (Blueprint $table) {
            $table->string('guest_name', 150)->change();
            $table->string('guest_phone', 30)->change();
        });
    }
};
