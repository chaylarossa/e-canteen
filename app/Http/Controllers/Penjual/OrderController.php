<?php

namespace App\Http\Controllers\Penjual;

use App\Http\Controllers\Controller;
use App\Http\Requests\Penjual\OrderStatusRequest;
use App\Models\Order;
use App\Services\OrderService;
use DomainException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class OrderController extends Controller
{
    public function __construct(private readonly OrderService $orderService)
    {
    }

    public function index(Request $request)
    {
        $seller = Auth::user();
        $query = Order::with(['user', 'items.menu'])
            ->where('stand_id', $seller->stand_id)
            ->latest();

        if ($request->filled('pickup_session')) {
            $query->where('pickup_session', $request->pickup_session);
        }

        if ($search = $request->get('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('order_code', 'like', "%{$search}%")
                    ->orWhereHas('user', fn ($uq) => $uq->where('name', 'like', "%{$search}%"));
            });
        }

        $orders = $query->paginate(15);

        return view('penjual.orders.index', compact('orders', 'seller'));
    }

    public function updateStatus(OrderStatusRequest $request, Order $order)
    {
        $this->authorize('manage', $order);

        try {
            $this->orderService->updateStatus($order, $request->status);
        } catch (DomainException $e) {
            return back()->withErrors($e->getMessage());
        }

        return back()->with('success', 'Status pesanan diperbarui');
    }

    public function confirmCash(Order $order)
    {
        $this->authorize('manage', $order);

        try {
            $this->orderService->confirmCashPayment($order, Auth::user());
        } catch (DomainException $e) {
            return back()->withErrors($e->getMessage());
        }

        return back()->with('success', 'Pembayaran cash dikonfirmasi');
    }

}
