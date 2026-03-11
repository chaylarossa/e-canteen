<?php

namespace App\Http\Controllers;

use App\Models\CheckoutTransaction;
use App\Models\Order;
use App\Models\User;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function dashboard()
    {
        $total_transactions = CheckoutTransaction::count();
        $total_orders = Order::count();
        $total_revenue = CheckoutTransaction::where('type', 'debit')->sum('amount'); // Total money spent by users

        $recent_orders = Order::with('user')->latest()->take(5)->get();
        $recent_transactions = CheckoutTransaction::with('user')->latest()->take(5)->get();

        return view('admin.dashboard', compact(
            'total_transactions',
            'total_orders',
            'total_revenue',
            'recent_orders',
            'recent_transactions'
        ));
    }
}
