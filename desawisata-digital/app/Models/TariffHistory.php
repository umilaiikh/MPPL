<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TariffHistory extends Model
{
    protected $fillable = [
        'tariff_id',
        'name',
        'amount',
        'min_amount',
        'max_amount',
        'basis',
        'changed_by',
        'change_note',
    ];

    public function tariff()
    {
        return $this->belongsTo(Tariff::class);
    }
}
