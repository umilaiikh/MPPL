<?php

namespace App\Http\Controllers;

use App\Models\Homestay;
use App\Models\Reservation;
use App\Models\Payment;
use App\Models\QualityInspection;
use App\Models\PilotMetric;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        $homes = Homestay::query()
            ->when($user->role === 'owner', fn ($q) => $q->where('owner_id', $user->id))
            ->when(in_array($user->role, ['assistant', 'quality', 'agent'], true), fn ($q) => $q->where('district', $user->district));
        $reservations = Reservation::query()
            ->when($user->role === 'agent', fn ($q) => $q->where('agent_id', $user->id))
            ->when($user->role === 'owner', fn ($q) => $q->whereHas('homestay', fn ($h) => $h->where('owner_id', $user->id)))
            ->when(in_array($user->role, ['assistant', 'quality'], true), fn ($q) => $q->whereHas('homestay', fn ($h) => $h->where('district', $user->district)));

        $homestays = (clone $homes)->count();
        $reservationCount = (clone $reservations)->count();
        $activeReservations = (clone $reservations)->where('status', 'active')->count();
        $payments = Payment::query()
            ->whereHas('reservation', fn ($q) => $q
                ->when($user->role === 'owner', fn ($r) => $r->whereHas('homestay', fn ($h) => $h->where('owner_id', $user->id)))
                ->when(in_array($user->role, ['assistant', 'quality'], true), fn ($r) => $r->whereHas('homestay', fn ($h) => $h->where('district', $user->district)))
                ->when($user->role === 'agent', fn ($r) => $r->where('agent_id', $user->id))
            );
        $pendingPayments = (clone $payments)->where('status', 'pending')->count();
        $overduePayments = (clone $payments)->where('status', 'pending')->whereNotNull('due_date')->whereDate('due_date', '<', today())->count();
        $qualityCount = $user->role === 'quality'
            ? QualityInspection::where('inspector_id', $user->id)->count()
            : QualityInspection::count();

        $syncTotal = DB::table('offline_sync_events')->count();
        $syncSuccess = DB::table('offline_sync_events')->where('status', 'synced')->count();
        $syncRate = $syncTotal > 0 ? round(($syncSuccess / $syncTotal) * 100, 2) : null;
        $latestMetric = $user->role === 'admin' ? PilotMetric::latest('period_end')->first() : null;

        return view('dashboard', compact(
            'homestays', 'reservationCount', 'activeReservations', 'pendingPayments',
            'overduePayments', 'qualityCount', 'syncRate', 'syncTotal', 'latestMetric'
        ));
    }
}
