<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('login');
    }

    public function login(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'username' => ['required', 'string', 'max:40'],
            'password' => ['required', 'string'],
        ], [
            'username.required' => 'Username wajib diisi.',
            'password.required' => 'Password wajib diisi.',
        ]);

        $ok = Auth::attempt([
            'username'  => Str::lower(trim($data['username'])),
            'password'  => $data['password'],
            'is_active' => true,
        ], $request->boolean('remember'));

        if (! $ok) {
            return back()
                ->withErrors(['username' => 'Username atau password salah, atau akun dinonaktifkan.'])
                ->onlyInput('username');
        }

        $request->session()->regenerate();

        return redirect('/');
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/login');
    }

    /** Arahkan ke halaman sesuai peran. */
    public function home(Request $request): RedirectResponse
    {
        return redirect($request->user()->canAccessDashboard() ? '/admin' : '/scan');
    }
}
