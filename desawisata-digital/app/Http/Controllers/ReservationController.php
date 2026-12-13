<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;
use App\Models\Homestay;
use App\Models\Reservation;
use App\Models\Tariff;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use App\Services\ReservationCapacity;

class ReservationController extends Controller
{
    private function queryForCurrentUser()
    {
        $user = auth()->user();

        return Reservation::with(['homestay', 'tariff', 'payments'])
            ->when($user->role === 'agent', fn ($q) => $q->where('agent_id', $user->id))
            ->when($user->role === 'owner', fn ($q) => $q->whereHas('homestay', fn ($h) => $h->where('owner_id', $user->id)))
            ->when($user->role === 'assistant', fn ($q) => $q->whereHas('homestay', fn ($h) => $h->where('district', $user->district)));
    }

    public function index()
    {
        abort_unless(in_array(auth()->user()->role, ['admin', 'owner', 'assistant', 'agent', 'finance'], true), 403);
        return view('reservations.index', ['items' => $this->queryForCurrentUser()->latest()->paginate(10)]);
    }

    public function create()
    {
        abort_unless(in_array(auth()->user()->role, ['admin', 'owner', 'assistant', 'agent'], true), 403);
        $user = auth()->user();
        $homes = Homestay::query()
            ->when($user->role === 'owner', fn ($q) => $q->where('owner_id', $user->id))
            ->when(in_array($user->role, ['assistant', 'agent'], true), fn ($q) => $q->where('district', $user->district))
            ->where('status', 'active')->orderBy('name')->get();
        $tariffs = Tariff::where('is_active', true)->orderBy('name')->get();

        return view('reservations.form', compact('homes', 'tariffs'));
    }

    public function store(Request $request)
    {
        $user = $request->user();
        abort_unless(in_array($user->role, ['admin', 'owner', 'assistant', 'agent'], true), 403);

        $data = $request->validate([
            'homestay_id' => 'required|exists:homestays,id',
            'tariff_id' => 'required|exists:tariffs,id',
            'guest_name' => 'required|string|max:150',
            'guest_phone' => 'required|string|max:30',
            'check_in' => 'required|date|after_or_equal:today',
            'check_out' => 'required|date|after:check_in',
            'guests' => 'required|integer|min:1|max:500',
            'estimated_visitors' => 'nullable|integer|min:0|max:5000',
            'room_no' => 'required|integer|min:1',
            'notes' => 'nullable|string|max:2000',
        ]);

        $reservation = DB::transaction(function () use ($data, $user) {
            $homestay = Homestay::whereKey($data['homestay_id'])->lockForUpdate()->firstOrFail();
            $allowed = $user->role === 'admin'
                || ($user->role === 'owner' && (int) $homestay->owner_id === (int) $user->id)
                || (in_array($user->role, ['assistant', 'agent'], true) && $homestay->district === $user->district);
            abort_unless($homestay->status === 'active' && $allowed, 403);
            ReservationCapacity::assertAvailable($homestay, $data);

            $tariff = Tariff::whereKey($data['tariff_id'])->where('is_active', true)->firstOrFail();
            $data['code'] = 'RSV-'.now()->format('ymd').'-'.strtoupper(Str::random(6));
            $data['qr_token'] = Str::random(48);
            $data['created_by'] = $user->id;
            $data['agent_id'] = $user->role === 'agent' ? $user->id : null;
            $data['rate'] = $tariff->amount;
            $data['status'] = 'active';
            $reservation = Reservation::create($data);
            $this->writeAudit($user, 'create', $reservation, 'Membuat reservasi '.$reservation->code);
            return $reservation;
        });

        return redirect()->route('reservations.index')->with('success', 'Reservasi berhasil dibuat. QR reservasi telah dibuat.');
    }

    public function updateStatus(Request $request, Reservation $reservation)
    {
        $user = $request->user();
        abort_unless(in_array($user->role, ['admin', 'owner'], true), 403);
        if ($user->role === 'owner') {
            abort_unless($reservation->homestay()->where('owner_id', $user->id)->exists(), 403);
        }

        $data = $request->validate(['status' => 'required|in:active,cancelled,completed']);
        $old = $reservation->status;
        if ($data['status'] === 'active' && $old !== 'active') {
            DB::transaction(function () use ($reservation) {
                $home = Homestay::whereKey($reservation->homestay_id)->lockForUpdate()->firstOrFail();
                ReservationCapacity::assertAvailable($home, [
                    'room_no' => $reservation->room_no,
                    'guests' => $reservation->guests,
                    'check_in' => $reservation->check_in->toDateString(),
                    'check_out' => $reservation->check_out->toDateString(),
                ]);
                $reservation->update(['status' => 'active']);
            });
        } else {
            $reservation->update($data);
        }
        $this->writeAudit($user, 'update_status', $reservation, 'Mengubah status '.$reservation->code.' dari '.$old.' menjadi '.$data['status']);

        return back()->with('success', 'Status reservasi diperbarui.');
    }

    public function updateVisitors(Request $request, Reservation $reservation)
    {
        $user = $request->user();
        abort_unless(in_array($user->role, ['admin', 'owner'], true), 403);
        if ($user->role === 'owner') {
            abort_unless($reservation->homestay()->where('owner_id', $user->id)->exists(), 403);
        }

        $data = $request->validate(['actual_visitors' => 'required|integer|min:0|max:5000']);
        $old = $reservation->actual_visitors;
        $reservation->update($data);
        $this->writeAudit($user, 'update_visitors', $reservation, 'Memperbarui kunjungan aktual reservasi '.$reservation->code.' dari '.($old ?? 'belum dicatat').' menjadi '.$data['actual_visitors']);

        return back()->with('success', 'Jumlah kunjungan aktual berhasil dicatat.');
    }

    private function writeAudit($user, string $action, Reservation $reservation, string $description): void
    {
        AuditLog::create([
            'user_id' => $user->id, 'actor_name' => $user->name, 'action' => $action,
            'entity' => 'reservation', 'entity_id' => (string) $reservation->id,
            'description' => $description, 'created_at' => now(),
        ]);
    }
}
