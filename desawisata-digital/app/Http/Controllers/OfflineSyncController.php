<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;
use App\Models\Homestay;
use App\Models\Reservation;
use App\Models\Tariff;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use App\Services\ReservationCapacity;

class OfflineSyncController extends Controller
{
    public function bootstrap(Request $request)
    {
        $user = $request->user();
        $homes = Homestay::query()->where('status', 'active')
            ->when($user->role === 'owner', fn ($q) => $q->where('owner_id', $user->id))
            ->when($user->role === 'assistant' || $user->role === 'agent', fn ($q) => $q->where('district', $user->district))
            ->orderBy('name')->get(['id', 'name', 'district', 'rooms', 'max_guests']);

        return response()->json([
            'homestays' => $homes,
            'tariffs' => Tariff::where('is_active', true)->orderBy('name')->get(['id', 'name', 'amount']),
            'cached_at' => now()->toIso8601String(),
        ]);
    }

    public function sync(Request $request)
    {
        $user = $request->user();
        abort_unless(in_array($user->role, ['admin', 'owner', 'assistant', 'agent'], true), 403);

        try {
            $data = $request->validate([
                'client_uuid' => 'required|uuid',
                'homestay_id' => 'required|integer|exists:homestays,id',
                'tariff_id' => 'required|integer|exists:tariffs,id',
                'guest_name' => 'required|string|max:150',
                'guest_phone' => 'required|string|max:30',
                'check_in' => 'required|date',
                'check_out' => 'required|date|after:check_in',
                'guests' => 'required|integer|min:1|max:500',
                'estimated_visitors' => 'nullable|integer|min:0|max:5000',
                'room_no' => 'required|integer|min:1',
                'notes' => 'nullable|string|max:2000',
            ]);
        } catch (ValidationException $e) {
            $uuid = (string) $request->input('client_uuid');
            if (Str::isUuid($uuid)) {
                DB::table('offline_sync_events')->updateOrInsert(
                    ['client_uuid' => $uuid],
                    ['user_id' => $user->id, 'reservation_id' => null, 'status' => 'conflict', 'updated_at' => now(), 'created_at' => now()]
                );
            }
            return response()->json(['status' => 'conflict', 'message' => $e->errors()], 409);
        }

        if ($existing = Reservation::where('client_uuid', $data['client_uuid'])->first()) {
            return response()->json(['status' => 'synced', 'reservation_code' => $existing->code, 'duplicate' => true]);
        }

        try {
            $reservation = DB::transaction(function () use ($data, $user) {
                $home = Homestay::whereKey($data['homestay_id'])->lockForUpdate()->firstOrFail();
                $allowed = $user->role === 'admin'
                    || ($user->role === 'owner' && (int) $home->owner_id === (int) $user->id)
                    || (in_array($user->role, ['assistant', 'agent'], true) && $home->district === $user->district);
                abort_unless($allowed && $home->status === 'active', 403, 'Akses homestay tidak diizinkan.');

                ReservationCapacity::assertAvailable($home, $data);

                $tariff = Tariff::whereKey($data['tariff_id'])->where('is_active', true)->firstOrFail();
                $reservation = Reservation::create($data + [
                    'code' => 'RSV-' . now()->format('ymd') . '-' . strtoupper(Str::random(6)),
                    'qr_token' => Str::random(48),
                    'created_by' => $user->id,
                    'agent_id' => $user->role === 'agent' ? $user->id : null,
                    'rate' => $tariff->amount,
                    'status' => 'active',
                ]);

                AuditLog::create([
                    'user_id' => $user->id, 'actor_name' => $user->name, 'action' => 'offline_sync',
                    'entity' => 'reservation', 'entity_id' => (string) $reservation->id,
                    'description' => 'Sinkronisasi reservasi offline ' . $reservation->code,
                    'created_at' => now(),
                ]);
                DB::table('offline_sync_events')->updateOrInsert(
                    ['client_uuid' => $data['client_uuid']],
                    ['user_id' => $user->id, 'reservation_id' => $reservation->id, 'status' => 'synced', 'updated_at' => now(), 'created_at' => now()]
                );
                return $reservation;
            });
        } catch (ValidationException $e) {
            DB::table('offline_sync_events')->updateOrInsert(
                ['client_uuid' => $data['client_uuid']],
                ['user_id' => $user->id, 'reservation_id' => null, 'status' => 'conflict', 'updated_at' => now(), 'created_at' => now()]
            );
            return response()->json(['status' => 'conflict', 'message' => $e->errors()], 409);
        }

        return response()->json(['status' => 'synced', 'reservation_code' => $reservation->code]);
    }
}
