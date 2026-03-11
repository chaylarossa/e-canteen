<?php

namespace App\Http\Controllers\Siswa;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Stand;
use Illuminate\Support\Facades\Auth;

class OrderController extends Controller
{
    public function index()
    {
        $orders = Auth::user()
            ->orders()
            ->with(['stand', 'items.menu']) // items.menu since OrderItem has menu()
            ->latest()
            ->get();

        return view('siswa.orders.index', compact('orders'));
    }

    public function show(Order $order)
    {
        abort_if($order->user_id !== Auth::id(), 403);
        $order->load(['stand', 'items.menu']);
        return view('siswa.orders.show', compact('order'));
    }

    public function store(CheckoutRequest $request)
    {
        $user = $request->user();
        $stand = Stand::findOrFail($request->stand_id);

        $items = $request->validated('items');
        if (empty($items)) {
            return back()->withErrors('Pilih minimal 1 menu');
        }

        try {
            $order = $this->orderService->createOrder(
                $user,
                $stand,
                $items,
                $request->pickup_session,
                $request->payment_method,
            );
        } catch (DomainException $e) {
            return back()->withErrors($e->getMessage());
        }

        return redirect()->route('pembeli.orders.index')->with('success', 'Pesanan dibuat. Kode: ' . $order->order_code);
    }
}
