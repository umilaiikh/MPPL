<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class QualityInspection extends Model
{
    protected $fillable = [
        'homestay_id',
        'inspector_id',
        'inspection_date',
        'score',
        'status',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'inspection_date' => 'date',
        ];
    }

    public function homestay()
    {
        return $this->belongsTo(Homestay::class);
    }
}
