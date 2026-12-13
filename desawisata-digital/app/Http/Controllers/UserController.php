<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    public function index()
    {
        abort_unless(auth()->user()->role === 'admin', 403);

        return view('users.index', [
            'items' => User::latest()->paginate(10),
        ]);
    }

    public function store(Request $request)
    {
        abort_unless(auth()->user()->role === 'admin', 403);

        $data = $request->validate([
            'name' => 'required|max:150',
            'username' => 'required|alpha_dash|unique:users,username',
            'email' => 'nullable|email|unique:users,email',
            'password' => 'required|min:8',
            'role' => 'required|in:admin,owner,assistant,agent,quality,finance',
            'district' => 'nullable|max:100',
        ]);

        if (
            in_array($data['role'], ['owner', 'assistant', 'agent', 'quality'], true)
            && empty($data['district'])
        ) {
            return back()
                ->withErrors([
                    'district' => 'Kecamatan wajib diisi untuk pengelola, pendamping, agen, dan petugas mutu.',
                ])
                ->withInput();
        }

        $data['password'] = Hash::make($data['password']);
        $data['is_active'] = true;

        $user = User::create($data);
        $actor = auth()->user();

        AuditLog::create([
            'user_id' => $actor->id,
            'actor_name' => $actor->name,
            'action' => 'create',
            'entity' => 'user',
            'entity_id' => $user->id,
            'description' => 'Membuat akun ' . $user->username,
            'created_at' => now(),
        ]);

        return back()->with('success', 'Pengguna dibuat.');
    }

    public function toggle(User $user)
    {
        abort_unless(
            auth()->user()->role === 'admin' && $user->id !== auth()->id(),
            403
        );

        $user->update([
            'is_active' => !$user->is_active,
        ]);

        $actor = auth()->user();

        AuditLog::create([
            'user_id' => $actor->id,
            'actor_name' => $actor->name,
            'action' => 'toggle',
            'entity' => 'user',
            'entity_id' => $user->id,
            'description' => 'Mengubah status akun ' . $user->username,
            'created_at' => now(),
        ]);

        return back()->with('success', 'Status akun diperbarui.');
    }
}
