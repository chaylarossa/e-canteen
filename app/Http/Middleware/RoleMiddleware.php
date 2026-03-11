<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        $user = $request->user();

        if (! $user) {
            return $this->redirectToLogin($request);
        }

        if (! in_array($user->role, $roles, true)) {
            return $this->redirectToOwnArea($user);
        }

        return $next($request);
    }

    private function redirectToLogin(Request $request)
    {
        return redirect()->to('/login');
    }

    private function redirectToOwnArea($user)
    {
        if ($user->role === 'penjual' && Route::has('penjual.dashboard')) {
            return redirect()->route('penjual.dashboard');
        }

        if ($user->role === 'pembeli' && Route::has('pembeli.dashboard')) {
            return redirect()->route('pembeli.dashboard');
        }

        return redirect('/');
    }
}
