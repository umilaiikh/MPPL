<?php

namespace App\Http\Controllers;

use App\Models\QualityInspection;
use App\Models\Homestay;
use App\Models\AuditLog;
use Illuminate\Http\Request;

class QualityController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        abort_unless(
            in_array($user->role, ['admin', 'quality']),
            403
        );

        $items = QualityInspection::with('homestay')
            ->when($user->role === 'quality', fn ($q) =>
                $q->whereHas('homestay', fn ($h) =>
                    $h->where('district', $user->district)
                )
            )
            ->latest()
            ->paginate(10);

        $homes = Homestay::where('status', 'active')
            ->when($user->role === 'quality', fn ($q) =>
                $q->where('district', $user->district)
            )
            ->orderBy('name')
            ->get();

        return view('quality.index', compact('items', 'homes'));
    }

    public function store(Request $request)
    {
        $user = auth()->user();

        abort_unless(
            in_array($user->role, ['admin', 'quality']),
            403
        );

        $data = $request->validate([
            'homestay_id' => 'required|exists:homestays,id',
            'inspection_date' => 'required|date',
            'score' => 'required|integer|min:0|max:100',
            'status' => 'required|in:passed,needs_improvement',
            'notes' => 'nullable|string',
        ]);

        $homestay = Homestay::where('id', $data['homestay_id'])
            ->where('status', 'active')
            ->firstOrFail();

        if ($user->role === 'quality') {
            abort_unless($homestay->district === $user->district, 403);
        }

        $data['inspector_id'] = $user->id;

        $inspection = QualityInspection::create($data);

        AuditLog::create([
            'user_id' => $user->id,
            'actor_name' => $user->name,
            'action' => 'create',
            'entity' => 'quality_inspection',
            'entity_id' => $inspection->id,
            'description' => 'Mencatat inspeksi homestay ' . $homestay->name,
            'created_at' => now(),
        ]);

        return back()->with('success', 'Hasil pemeriksaan berhasil disimpan.');
    }
}