<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class SellerOrderController extends Controller
{
    public function dashboard()
    {
        $user = Auth::user();
        
        if (!$user->stand_id) {
            abort(403, 'Anda belum terdaftar sebagai stand.');
        }

        $standId = $user->stand_id;

        // Stats
        $pendapatan_bulan = Order::where('stand_id', $standId) // Changed from penjual_id
            ->where('order_status', Order::STATUS_SELESAI) // Changed from status='completed'
            ->whereMonth('created_at', Carbon::now()->month)
            ->whereYear('created_at', Carbon::now()->year)
            ->sum('total_price');

        $order_proses = Order::where('stand_id', $standId)
            ->whereIn('order_status', [Order::STATUS_MENUNGGU, Order::STATUS_SIAPKAN, Order::STATUS_SIAP])
            ->count();

        $order_selesai = Order::where('stand_id', $standId)
            ->where('order_status', Order::STATUS_SELESAI)
            ->count();

        // Revenue Today
        $pendapatan_hari_ini = Order::where('stand_id', $standId)
            ->where('order_status', Order::STATUS_SELESAI)
            ->whereDate('created_at', Carbon::today())
            ->sum('total_price');

        // Recent Orders
        $riwayat_order = Order::where('stand_id', $standId)
                             ->with(['user', 'items']) // Added items
                             ->latest()
                             ->take(5)
                             ->get();

        // Top 3 Users
        $top_users = Order::select('user_id', DB::raw('count(*) as total'))
            ->where('stand_id', $standId)
            ->groupBy('user_id')
            ->orderByDesc('total')
            ->take(3)
            ->with('user')
            ->get();

        return view('penjual.dashboard', compact(
            'pendapatan_bulan', 
            'order_proses', 
            'order_selesai', 
            'pendapatan_hari_ini', 
            'riwayat_order',
            'top_users'
        ));
    }

    public function index()
    {
        $user = Auth::user();
        if (!$user->stand_id) {
             abort(403, 'Anda belum terdaftar sebagai stand.');
        }

        $orders = Order::where('stand_id', $user->stand_id) // Changed from penjual_id
            ->with(['user', 'items.menu']) // Start loading items
            ->latest()
            ->paginate(10);

        return view('penjual.orders.index', compact('orders'));
    }

    public function updateStatus(Request $request, Order $order)
    {
        $user = Auth::user();

        // Ensure order belongs to seller's stand
        if ($order->stand_id !== $user->stand_id) {
            abort(403, 'Unauthorized access to order.');
        }

        $validStatuses = [
             Order::STATUS_MENUNGGU, 
             Order::STATUS_SIAPKAN, 
             Order::STATUS_SIAP, 
             Order::STATUS_SELESAI, 
             Order::STATUS_EXPIRED
        ];

        $request->validate([
            'status' => 'required|in:' . implode(',', $validStatuses)
        ]);

        $order->order_status = $request->status; // Changed from status to order_status
        $order->save();

        return back()->with('success', 'Status pesanan berhasil diupdate');
    }
}
