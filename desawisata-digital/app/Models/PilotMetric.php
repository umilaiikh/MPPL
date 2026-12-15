<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PilotMetric extends Model
{
    protected $fillable = [
        'period_start',
        'period_end',

        'm1_sample_count',
        'm1_mismatch_count',
        'record_discrepancy_percent',

        'median_payment_days',
        'm2_payment_count',

        'non_compliance_percent',
        'm3_inspection_count',

        'independent_usage_percent',
        'm4_active_owner_count',
        'm4_total_owner_count',

        'actual_operational_cost',
        'baseline_cost_per_transaction',
        'm5_transaction_count',
        'cost_per_transaction_percent',

        'notes',
        'recorded_by',
    ];

    protected function casts(): array
    {
        return [
            'period_start' => 'date',
            'period_end' => 'date',
            'actual_operational_cost' => 'decimal:2',
            'baseline_cost_per_transaction' => 'decimal:2',
        ];
    }

    public function recorder()
    {
        return $this->belongsTo(User::class, 'recorded_by');
    }
}
