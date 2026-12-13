<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;
use App\Models\Tariff;
use App\Models\TariffHistory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class TariffController extends Controller
{
    public function index()
    {
        return view('tariffs.index', [
            'items' => Tariff::with(['histories' => fn ($q) => $q->latest()])->latest()->paginate(10),
        ]);
    }

    public function store(Request $request)
    {
        abort_unless($request->user()->role === 'admin', 403);
        $data = $this->validatedData($request);
        $this->ensureAmountInRange($data);
        unset($data['change_note']);

        DB::transaction(function () use ($data, $request) {
            $tariff = Tariff::create($data + ['is_active' => true]);
            $this->recordHistory($tariff, $request, 'Tarif dibuat');
            $this->audit($request, 'create', $tariff, 'Menambahkan tarif '.$tariff->name);
        });

        return back()->with('success', 'Tarif berhasil ditambahkan.');
    }

    public function update(Request $request, Tariff $tariff)
    {
        abort_unless($request->user()->role === 'admin', 403);
        $data = $this->validatedData($request);
        $this->ensureAmountInRange($data);
        $note = trim((string) ($data['change_note'] ?? ''));
        unset($data['change_note']);

        DB::transaction(function () use ($data, $tariff, $request, $note) {
            $tariff->update($data);
            $this->recordHistory($tariff, $request, $note !== '' ? $note : 'Perubahan tarif');
            $this->audit($request, 'update', $tariff, 'Memperbarui tarif '.$tariff->name.'. Catatan: '.($note ?: 'Tidak ada catatan'));
        });

        return back()->with('success', 'Tarif dan riwayat perubahannya berhasil disimpan.');
    }

    private function validatedData(Request $request): array
    {
        return $request->validate([
            'name' => 'required|string|max:120',
            'amount' => 'required|numeric|min:1',
            'min_amount' => 'required|numeric|min:0',
            'max_amount' => 'required|numeric|gte:min_amount',
            'basis' => 'required|string|max:255',
            'change_note' => 'nullable|string|max:500',
        ]);
    }

    private function ensureAmountInRange(array $data): void
    {
        if ((float) $data['amount'] < (float) $data['min_amount'] || (float) $data['amount'] > (float) $data['max_amount']) {
            throw ValidationException::withMessages([
                'amount' => 'Tarif acuan harus berada di antara batas minimum dan maksimum.',
            ]);
        }
    }

    private function recordHistory(Tariff $tariff, Request $request, string $note): void
    {
        TariffHistory::create([
            'tariff_id' => $tariff->id,
            'name' => $tariff->name,
            'amount' => $tariff->amount,
            'min_amount' => $tariff->min_amount,
            'max_amount' => $tariff->max_amount,
            'basis' => $tariff->basis,
            'changed_by' => $request->user()->id,
            'change_note' => $note,
        ]);
    }

    private function audit(Request $request, string $action, Tariff $tariff, string $description): void
    {
        AuditLog::create([
            'user_id' => $request->user()->id,
            'actor_name' => $request->user()->name,
            'action' => $action,
            'entity' => 'tariff',
            'entity_id' => (string) $tariff->id,
            'description' => $description,
            'created_at' => now(),
        ]);
    }
}
