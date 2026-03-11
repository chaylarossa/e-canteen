<?php

namespace App\Http\Controllers\Auth;

use App\Http\Requests\Auth\LoginRequest;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class LoginController extends Controller
{
    public function showLoginForm(): View
    {
        return view('auth.login');
    }

    public function login(LoginRequest $request): RedirectResponse
    {
        $credentials = $request->only('email', 'password');
        $remember = $request->boolean('remember');

        if (! Auth::attempt($credentials, $remember)) {
            return back()
                ->withErrors(['email' => 'Email atau password tidak sesuai.'])
                ->withInput($request->only('email'));
        }

        $request->session()->regenerate();
        $user = Auth::user();

        if (! $user) {
            return $this->logoutWithError($request, 'User tidak ditemukan.');
        }

        if ($user->role === User::ROLE_PENJUAL) {
            if (! $user->stand_id) {
                return $this->logoutWithError($request, 'Akun penjual belum terhubung ke stand.');
            }

            return redirect()->intended(route('penjual.dashboard'));
        }

        if ($user->role === User::ROLE_PEMBELI) {
            return redirect()->intended(route('pembeli.dashboard'));
        }

        return $this->logoutWithError($request, 'Role tidak dikenal.');
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }

    private function logoutWithError($request, string $message): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return back()->withErrors(['email' => $message]);
    }
}
