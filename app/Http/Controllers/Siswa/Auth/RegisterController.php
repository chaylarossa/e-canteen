<?php

namespace App\Http\Controllers\Siswa\Auth;

use App\Http\Requests\Siswa\RegisterRequest;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class RegisterController extends Controller
{
    public function showRegistrationForm(): View
    {
        return view('siswa.auth.register');
    }

    public function register(RegisterRequest $request): RedirectResponse
    {
        $user = User::create([
            'name' => $request->input('name'),
            'email' => $request->input('email'),
            'password' => Hash::make($request->input('password')),
            'role' => User::ROLE_PEMBELI,
            'balance' => 0, // Changed saldo to balance if model uses balance
        ]);

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->route('pembeli.dashboard');
    }
}

