<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Reservation extends Model
{
    protected $fillable = [
        'code', 'client_uuid', 'homestay_id', 'created_by', 'agent_id', 'tariff_id',
        'guest_name', 'guest_phone', 'check_in', 'check_out', 'guests',
        'estimated_visitors', 'actual_visitors', 'qr_token', 'room_no',
        'rate', 'status', 'notes',
    ];

    protected function casts(): array
    {
        return [
            'check_in' => 'date',
            'check_out' => 'date',
            'estimated_visitors' => 'integer',
            'actual_visitors' => 'integer',
            'guest_name' => 'encrypted',
            'guest_phone' => 'encrypted',
        ];
    }

    public function homestay() { return $this->belongsTo(Homestay::class); }
    public function tariff() { return $this->belongsTo(Tariff::class); }
    public function payments() { return $this->hasMany(Payment::class); }
}
