<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;

class AuthController extends Controller
{
    public function show()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $data = $request->validate([
            'username' => 'required|string',
            'password' => 'required|string',
        ]);

        $key = Str::lower($data['username']) . '|' . $request->ip();

        if (RateLimiter::tooManyAttempts($key, 5)) {
            return back()
                ->withErrors([
                    'username' => 'Terlalu banyak percobaan. Coba lagi dalam beberapa menit.',
                ])
                ->onlyInput('username');
        }

        $authenticated = Auth::attempt([
            'username' => $data['username'],
            'password' => $data['password'],
            'is_active' => 1,
        ], $request->boolean('remember'));

        if (!$authenticated) {
            RateLimiter::hit($key, 300);

            return back()
                ->withErrors([
                    'username' => 'Username atau password salah, atau akun tidak aktif.',
                ])
                ->onlyInput('username');
        }

        RateLimiter::clear($key);
        $request->session()->regenerate();

        return redirect()->intended(route('dashboard'));
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}
