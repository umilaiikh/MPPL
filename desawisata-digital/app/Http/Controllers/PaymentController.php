<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;
use App\Models\Payment;
use App\Models\Reservation;
use Illuminate\Http\Request;

class PaymentController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        abort_unless(in_array($user->role, ['admin', 'finance', 'owner'], true), 403);

        $items = Payment::with('reservation.homestay')->withCount('reminders')
            ->when($user->role === 'owner', fn ($q) => $q->whereHas('reservation.homestay', fn ($h) => $h->where('owner_id', $user->id)))
            ->latest()->paginate(10);

        $reservations = Reservation::with('homestay')
            ->when($user->role === 'owner', fn ($q) => $q->whereHas('homestay', fn ($h) => $h->where('owner_id', $user->id)))
            ->latest()->limit(100)->get();

        $overdueCount = Payment::where('status','pending')->whereNotNull('due_date')->whereDate('due_date','<',today())
            ->when($user->role === 'owner', fn ($q) => $q->whereHas('reservation.homestay', fn ($h) => $h->where('owner_id', $user->id)))
            ->count();
        return view('payments.index', compact('items', 'reservations', 'overdueCount'));
    }

    public function store(Request $request)
    {
        $user = $request->user();
        abort_unless(in_array($user->role, ['admin', 'finance'], true), 403);
        $data = $request->validate([
            'reservation_id' => 'required|exists:reservations,id',
            'amount' => 'required|numeric|min:1',
            'method' => 'required|in:cash,transfer,other',
            'reference' => 'nullable|string|max:120',
            'due_date' => 'nullable|date',
        ]);

        $reservation = Reservation::findOrFail($data['reservation_id']);
        $alreadyPaid = (float) $reservation->payments()->whereIn('status', ['pending', 'paid'])->sum('amount');
        abort_unless($alreadyPaid + (float) $data['amount'] <= (float) $reservation->rate, 422, 'Total pembayaran tidak boleh melebihi nilai tarif reservasi.');
        $data['status'] = 'pending';
        $payment = Payment::create($data);
        $this->audit($user, 'create', $payment, 'Mencatat pembayaran reservasi '.$reservation->code);

        return back()->with('success', 'Pembayaran dicatat.');
    }

    public function verify(Request $request, Payment $payment)
    {
        $user = $request->user();
        abort_unless(in_array($user->role, ['admin', 'finance'], true), 403);
        $data = $request->validate(['status' => 'required|in:paid,rejected']);
        $old = $payment->status;
        $payment->update([
            'status' => $data['status'],
            'paid_at' => $data['status'] === 'paid' ? now() : null,
        ]);
        $this->audit($user, 'verify', $payment, 'Mengubah status pembayaran dari '.$old.' menjadi '.$data['status']);

        return back()->with('success', 'Status pembayaran diperbarui.');
    }

    private function audit($user, string $action, Payment $payment, string $description): void
    {
        AuditLog::create([
            'user_id' => $user->id,
            'actor_name' => $user->name,
            'action' => $action,
            'entity' => 'payment',
            'entity_id' => (string) $payment->id,
            'description' => $description,
            'created_at' => now(),
        ]);
    }
}
