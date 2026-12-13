<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Tariff extends Model
{
    protected $fillable = [
        'name',
        'amount',
        'min_amount',
        'max_amount',
        'basis',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
        ];
    }

    public function histories()
    {
        return $this->hasMany(TariffHistory::class);
    }
}
