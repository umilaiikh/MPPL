<?php

namespace App\Http\Controllers;

use App\Models\Homestay;
use App\Models\User;
use App\Models\AuditLog;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class HomestayController extends Controller
{
    private function query()
    {
        $user = auth()->user();

        return Homestay::with('owner')
            ->when($user->role === 'owner', fn ($q) =>
                $q->where('owner_id', $user->id)
            )
            ->when($user->role === 'assistant', fn ($q) =>
                $q->where('district', $user->district)
            );
    }

    private function owners()
    {
        $user = auth()->user();

        return User::where('role', 'owner')
            ->where('is_active', true)
            ->when($user->role === 'assistant', fn ($q) =>
                $q->where('district', $user->district)
            )
            ->orderBy('name')
            ->get();
    }

    public function index()
    {
        abort_unless(
            in_array(auth()->user()->role, ['admin', 'owner', 'assistant']),
            403
        );

        return view('homestays.index', [
            'items' => $this->query()->latest()->paginate(10)
        ]);
    }

    public function create()
    {
        abort_unless(
            in_array(auth()->user()->role, ['admin', 'owner', 'assistant']),
            403
        );

        return view('homestays.form', [
            'item' => new Homestay(),
            'owners' => $this->owners()
        ]);
    }

    public function store(Request $request)
    {
        $user = auth()->user();

        abort_unless(
            in_array($user->role, ['admin', 'owner', 'assistant']),
            403
        );

        $data = $request->validate([
            'name' => 'required|string|max:150',
            'district' => 'required|string|max:100',
            'address' => 'required|string|max:255',
            'type' => 'required|string|max:80',
            'rooms' => 'required|integer|min:1|max:100',
            'max_guests' => 'required|integer|min:1|max:500',
            'description' => 'nullable|string',
            'status' => 'required|in:active,inactive',
            'owner_id' => 'nullable|exists:users,id',
        ]);

        if ($user->role === 'owner') {
            $data['owner_id'] = $user->id;
            $data['district'] = $user->district;
        } else {
            $request->validate([
                'owner_id' => 'required|exists:users,id',
            ]);

            $owner = User::where('id', $data['owner_id'])
                ->where('role', 'owner')
                ->where('is_active', true)
                ->when($user->role === 'assistant', fn ($q) =>
                    $q->where('district', $user->district)
                )
                ->firstOrFail();

            $data['owner_id'] = $owner->id;

            if ($user->role === 'assistant') {
                $data['district'] = $user->district;
            }
        }

        $data['qr_token'] = Str::random(40);

        $homestay = Homestay::create($data);

        $this->writeAudit(
            'create',
            $homestay,
            'Menambahkan homestay ' . $homestay->name
        );

        return redirect()
            ->route('homestays.index')
            ->with('success', 'Data homestay berhasil ditambahkan.');
    }

    public function edit(Homestay $homestay)
    {
        $this->authorizeItem($homestay);

        return view('homestays.form', [
            'item' => $homestay,
            'owners' => $this->owners()
        ]);
    }

    public function update(Request $request, Homestay $homestay)
    {
        $this->authorizeItem($homestay);

        $user = auth()->user();

        $data = $request->validate([
            'name' => 'required|string|max:150',
            'district' => 'required|string|max:100',
            'address' => 'required|string|max:255',
            'type' => 'required|string|max:80',
            'rooms' => 'required|integer|min:1|max:100',
            'max_guests' => 'required|integer|min:1|max:500',
            'description' => 'nullable|string',
            'status' => 'required|in:active,inactive',
            'owner_id' => 'nullable|exists:users,id',
        ]);

        if ($user->role === 'owner') {
            // Pengelola hanya boleh mengubah homestay miliknya sendiri.
            $data['owner_id'] = $user->id;
            $data['district'] = $user->district;
        } elseif ($user->role === 'assistant') {
            // Pendamping tidak boleh memindahkan homestay ke wilayah lain.
            $data['district'] = $user->district;

            $owner = User::where('id', $data['owner_id'] ?? $homestay->owner_id)
                ->where('role', 'owner')
                ->where('is_active', true)
                ->where('district', $user->district)
                ->firstOrFail();

            $data['owner_id'] = $owner->id;
        } else {
            $owner = User::where('id', $data['owner_id'] ?? $homestay->owner_id)
                ->where('role', 'owner')
                ->where('is_active', true)
                ->firstOrFail();

            $data['owner_id'] = $owner->id;
        }

        $homestay->update($data);

        $this->writeAudit(
            'update',
            $homestay,
            'Memperbarui homestay ' . $homestay->name
        );

        return redirect()
            ->route('homestays.index')
            ->with('success', 'Data homestay berhasil diperbarui.');
    }

    public function destroy(Homestay $homestay)
    {
        abort_unless(auth()->user()->role === 'admin', 403);
        abort_if($homestay->reservations()->exists(), 422, 'Homestay memiliki riwayat reservasi. Nonaktifkan data, jangan hapus agar jejak transaksi tetap terjaga.');

        $this->writeAudit(
            'delete',
            $homestay,
            'Menghapus homestay ' . $homestay->name
        );

        $homestay->delete();

        return back()->with('success', 'Homestay berhasil dihapus.');
    }

    private function authorizeItem(Homestay $homestay): void
    {
        $user = auth()->user();

        abort_unless(
            $user->role === 'admin'
            || ($user->role === 'owner' && $homestay->owner_id == $user->id)
            || ($user->role === 'assistant' && $homestay->district === $user->district),
            403
        );
    }

    private function writeAudit(string $action, Homestay $homestay, string $description): void
    {
        $user = auth()->user();

        AuditLog::create([
            'user_id' => $user->id,
            'actor_name' => $user->name,
            'action' => $action,
            'entity' => 'homestay',
            'entity_id' => $homestay->id,
            'description' => $description,
            'created_at' => now(),
        ]);
    }
}