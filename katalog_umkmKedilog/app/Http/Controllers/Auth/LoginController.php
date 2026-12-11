<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class LoginController extends Controller
{
    public function showLogin(): View
    {
        return view('auth.login');
    }

    public function showAdminLogin(): View
    {
        return view('auth.admin-login');
    }

    /** Login pelanggan (P01, P02). Admin yang masuk lewat sini tetap diarahkan ke dashboard. */
    public function login(Request $request): RedirectResponse
    {
        $credentials = $this->validateCredentials($request);

        if (! Auth::attempt($credentials, $request->boolean('remember'))) {
            return $this->failed('Email atau kata sandi salah.');
        }

        $request->session()->regenerate();

        return redirect()->intended($this->homeFor($request->user()));
    }

    /** Login admin (A01): hanya menerima akun dengan peran admin. */
    public function adminLogin(Request $request): RedirectResponse
    {
        $credentials = $this->validateCredentials($request);

        if (! Auth::attempt($credentials, $request->boolean('remember'))) {
            return $this->failed('Email atau kata sandi salah.');
        }

        if (! $request->user()->isAdmin()) {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return $this->failed('Akun ini bukan akun admin.');
        }

        $request->session()->regenerate();

        return redirect()->intended(route('admin.dashboard'));
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }

    private function validateCredentials(Request $request): array
    {
        return $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ], [
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'password.required' => 'Kata sandi wajib diisi.',
        ]);
    }

    private function failed(string $message): RedirectResponse
    {
        return back()
            ->withErrors(['login' => $message])
            ->onlyInput('email');
    }

    private function homeFor(User $user): string
    {
        return $user->isAdmin() ? route('admin.dashboard') : route('catalog.index');
    }
}
