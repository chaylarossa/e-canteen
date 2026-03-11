<?php

namespace App\Http\Controllers\Siswa;

use App\Http\Controllers\Controller;
use App\Models\Cart;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Transaction; // Ensure this model exists
use App\Models\Menu;
use App\Models\Stand;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class CheckoutController extends Controller
{
    public function index()
    {
        $userIid = Auth::id();
        $carts = Cart::where('user_id', $userIid)->with(['product.stand'])->get();

        if ($carts->isEmpty()) {
            return redirect()->route('pembeli.cart.index')->with('error', 'Keranjang belanja kosong.');
        }

        $totalPrice = $carts->sum('subtotal');
        
        // Group by Stand for display
        $groupedCarts = $carts->groupBy(function ($item) {
            return $item->product && $item->product->stand ? $item->product->stand->name : 'Unknown Stand';
        });

        return view('siswa.checkout.index', compact('carts', 'totalPrice', 'groupedCarts'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'pickup_session' => 'required',
            'payment_method' => 'required|in:saldo,cash', 
        ]);

        $user = Auth::user();
        
        // Fetch carts
        $carts = Cart::where('user_id', $user->id)->with(['product.stand'])->get();

        if ($carts->isEmpty()) {
            return redirect()->route('pembeli.cart.index')->with('error', 'Keranjang kosong.');
        }

        $totalPrice = $carts->sum('subtotal');

        // Check Balance if Saldo
        if ($request->payment_method === 'saldo') {
            if ($user->balance < $totalPrice) {
                 return back()->with('error', 'Saldo tidak mencukupi untuk melakukan pembayaran.');
            }
        }

        try {
            DB::beginTransaction();

            // 1. Group items by Stand
            $groupedByStand = $carts->groupBy(function ($item) {
                return $item->product->stand_id;
            });

            // Create Order for each Stand
            foreach ($groupedByStand as $standId => $items) {
                $standTotal = $items->sum('subtotal');
                
                // Generate Order Code unique
                $orderCode = 'ORD-' . strtoupper(Str::random(10)); 

                // Create Order
                $order = Order::create([
                    'user_id' => $user->id,
                    'stand_id' => $standId,
                    'order_code' => $orderCode,
                    'pickup_session' => $request->pickup_session,
                    'payment_method' => $request->payment_method,
                    'payment_status' => $request->payment_method === 'saldo' ? 'paid' : 'pending',
                    'order_status' => 'menunggu', // Default status
                    'total_price' => $standTotal
                ]);

                // Create Order Items
                foreach ($items as $item) {
                    OrderItem::create([
                        'order_id' => $order->id,
                        'menu_id' => $item->product_id, // menu_id matches product_id
                        'quantity' => $item->qty,
                        'price' => $item->product->price
                    ]);
                }
            }

            // 2. Handle Payment Transaction (if saldo)
            if ($request->payment_method === 'saldo') {
                // Deduct Balance
                $user->decrement('balance', $totalPrice);

                // Record Transaction
                Transaction::create([
                    'user_id' => $user->id,
                    'type' => 'payment',
                    'amount' => $totalPrice, 
                    'method' => 'saldo',
                    'status' => 'success',
                ]);
            }

            // 3. Clear Cart
            Cart::where('user_id', $user->id)->delete();

            DB::commit();

            return redirect()->route('pembeli.orders.index')->with('success', 'Pesanan berhasil dibuat!');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Terjadi kesalahan saat memproses pesanan: ' . $e->getMessage());
        }
    }
}
