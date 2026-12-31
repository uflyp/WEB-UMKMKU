<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AuthController extends Controller
{
    public function showLogin(Request $request): View|RedirectResponse
    {
        if (Auth::check()) {
            return redirect()->route('pengelola.index');
        }

        return view('auth.login', [
            'roleHint' => (string) $request->query('role', ''),
        ]);
    }

    public function login(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'username' => ['required', 'string', 'max:100'],
            'password' => ['required', 'string', 'max:100'],
        ], [
            'username.required' => 'Username wajib diisi.',
            'password.required' => 'Password wajib diisi.',
        ]);

        $attempt = Auth::attempt([
            'username' => trim($credentials['username']),
            'password' => $credentials['password'],
        ], $request->boolean('remember'));

        if (! $attempt) {
            return back()
                ->withInput($request->only('username'))
                ->withErrors(['username' => 'Username atau password tidak sesuai.']);
        }

        $request->session()->regenerate();
        $user = Auth::user();

        return redirect()
            ->route('pengelola.index')
            ->with('sukses', "Selamat datang, {$user->name}!");
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()
            ->route('home')
            ->with('sukses', 'Anda telah keluar dari akun pengelola.');
    }
}
