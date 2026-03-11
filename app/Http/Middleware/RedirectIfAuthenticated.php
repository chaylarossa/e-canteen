<?php

namespace App\Http\Middleware;

use App\Models\User;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use Symfony\Component\HttpFoundation\Response;

class RedirectIfAuthenticated
{
    public function handle(Request $request, Closure $next, ...$guards): Response
    {
        $guards = empty($guards) ? [null] : $guards;

        foreach ($guards as $guard) {
            if (Auth::guard($guard)->check()) {
                return redirect()->to($this->redirectPath(Auth::guard($guard)->user()));
            }
        }

        return $next($request);
    }

    private function redirectPath(?User $user): string
    {
        if ($user && $user->role === User::ROLE_PENJUAL && Route::has('penjual.dashboard')) {
            return route('penjual.dashboard');
        }

        if ($user && $user->role === User::ROLE_PEMBELI && Route::has('pembeli.dashboard')) {
            return route('pembeli.dashboard');
        }

        return '/';
    }
}
