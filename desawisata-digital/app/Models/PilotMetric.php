<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PilotMetric extends Model
{
    protected $fillable = [
        'period_end',
        'record_discrepancy_percent',
        'median_payment_days',
        'non_compliance_percent',
        'independent_usage_percent',
        'cost_per_transaction_percent',
        'notes',
        'recorded_by',
    ];

    protected function casts(): array
    {
        return [
            'period_end' => 'date',
        ];
    }

    public function recorder()
    {
        return $this->belongsTo(User::class, 'recorded_by');
    }
}
