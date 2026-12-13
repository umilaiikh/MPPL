<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
return new class extends Migration {
    public function up(): void {
        DB::table('homestays')->whereNull('qr_token')->orderBy('id')->get()->each(fn ($row) => DB::table('homestays')->where('id',$row->id)->update(['qr_token'=>Str::random(48)]));
        DB::table('reservations')->whereNull('qr_token')->orderBy('id')->get()->each(fn ($row) => DB::table('reservations')->where('id',$row->id)->update(['qr_token'=>Str::random(48)]));
    }
    public function down(): void {}
};
