<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\RedirectResponse;

class AuthenticatedSessionController extends Controller
{
    public function create()
    {
        return view('auth.login');
    }

    public function store(Request $request): RedirectResponse
{
    $credentials = $request->only('email', 'password');

    if (Auth::attempt($credentials, $request->filled('remember'))) {
        $request->session()->regenerate();

        // Redirect berdasarkan role
        return match(auth()->user()->role) {
            'admin' => redirect()->route('dashboard'),
            'guru'  => redirect()->route('dashboard'), // atau 'guru.dashboard' jika ada
            'siswa' => redirect()->route('dashboard'), // atau 'siswa.dashboard' jika ada
            default => redirect('/')
        };
    }

    return back()->withErrors([
        'email' => 'Email atau password salah.',
    ]);
}


    public function destroy(Request $request): RedirectResponse
    {
        Auth::guard('web')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/');
    }
}
