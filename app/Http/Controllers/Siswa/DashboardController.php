<?php

namespace App\Http\Controllers\Siswa;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        $orders = $user->orders()->latest()->take(5)->get();
        $stats = [
            'balance' => $user->balance,
            'total_orders' => $user->orders()->count(),
            'paid_orders' => $user->orders()->where('payment_status', 'paid')->count(),
        ];

        return view('siswa.dashboard', compact('user', 'orders', 'stats'));
    }
}
