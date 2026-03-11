<?php

namespace App\Http\Controllers\Penjual;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $seller = Auth::user();
        $standId = $seller->stand_id;

        $ordersQuery = Order::query()->where('stand_id', $standId);
        $now = now();

        $summary = [
            'revenue_month' => (clone $ordersQuery)
                ->where('payment_status', Order::PAYMENT_PAID)
                ->whereMonth('created_at', $now->month)
                ->whereYear('created_at', $now->year)
                ->sum('total_price'),
            'orders_in_process' => (clone $ordersQuery)
                ->whereNotIn('order_status', [Order::STATUS_SELESAI, Order::STATUS_EXPIRED])
                ->count(),
            'orders_done' => (clone $ordersQuery)
                ->where('order_status', Order::STATUS_SELESAI)
                ->count(),
            'last_update' => $now,
        ];

        $todayOrdersQuery = (clone $ordersQuery)->whereDate('created_at', today());

        if ($search = $request->get('search')) {
            $todayOrdersQuery->where(function ($q) use ($search) {
                $q->where('order_code', 'like', "%{$search}%")
                    ->orWhereHas('user', fn ($uq) => $uq->where('name', 'like', "%{$search}%"));
            });
        }

        $todayOrders = $todayOrdersQuery
            ->with(['user', 'items'])
            ->latest()
            ->paginate(8)
            ->withQueryString();

        $topCustomers = (clone $ordersQuery)
            ->selectRaw('user_id, count(*) as total_orders, sum(total_price) as total_price')
            ->whereNotNull('user_id')
            ->groupBy('user_id')
            ->with('user')
            ->orderByDesc('total_orders')
            ->take(5)
            ->get();

        $todayRevenue = (clone $ordersQuery)
            ->whereDate('created_at', today())
            ->where('payment_status', Order::PAYMENT_PAID)
            ->sum('total_price');

        return view('penjual.dashboard', [
            'seller' => $seller,
            'summary' => $summary,
            'todayOrders' => $todayOrders,
            'topCustomers' => $topCustomers,
            'todayRevenue' => $todayRevenue,
        ]);
    }
}
