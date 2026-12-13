<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;
use App\Models\PilotMetric;
use Illuminate\Http\Request;

class PilotMetricController extends Controller
{
    public function index()
    {
        abort_unless(auth()->user()->role === 'admin', 403);

        return view('metrics.index', [
            'items' => PilotMetric::with('recorder')
                ->latest('period_end')
                ->paginate(12),
        ]);
    }

    public function store(Request $request)
    {
        abort_unless($request->user()->role === 'admin', 403);

        $data = $request->validate([
            'period_end' => 'required|date',
            'record_discrepancy_percent' => 'nullable|numeric|min:0|max:100',
            'median_payment_days' => 'nullable|numeric|min:0|max:3650',
            'non_compliance_percent' => 'nullable|numeric|min:0|max:100',
            'independent_usage_percent' => 'nullable|numeric|min:0|max:100',
            'cost_per_transaction_percent' => 'nullable|numeric|min:0|max:1000',
            'notes' => 'nullable|string|max:2000',
        ]);

        $data['recorded_by'] = $request->user()->id;
        $metric = PilotMetric::create($data);

        AuditLog::create([
            'user_id' => $request->user()->id,
            'actor_name' => $request->user()->name,
            'action' => 'create',
            'entity' => 'pilot_metric',
            'entity_id' => (string) $metric->id,
            'description' => 'Mencatat MOV pilot periode ' . $metric->period_end->format('d-m-Y'),
            'created_at' => now(),
        ]);

        return back()->with('success', 'Data MOV pilot berhasil disimpan.');
    }
}
