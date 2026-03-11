<?php

namespace App\Http\Controllers;

use App\Models\Menu;
use App\Models\Order;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class OrderController extends Controller
{
    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request, $productId)
    {
        $product = Menu::findOrFail($productId);
        
        // 1. Cek user login (Middleware handles auth)
        $user = auth()->user();

        // 2. Cek Role = Pembeli (Middleware handles role:pembeli)
        
        // 3. Ambil data makanan ($product injected via route model binding)

        // 4. Default qty if not present
        $qty = $request->qty ?? 1;
        $totalHarga = $product->price * $qty;
        
        // Map pilihan_pesan to pickup_session
        // Default to 'istirahat_1' if not provided or valid
        $pilihanPesan = $request->pilihan_pesan ?? 'istirahat_pertama';
        
        $pickupSession = 'istirahat_1';
        if ($pilihanPesan === 'istirahat_kedua') {
            $pickupSession = 'istirahat_2';
        }

        // 5. Buat order baru
        $order = Order::create([
            'order_code' => strtoupper('ORD-' . Str::random(10)), // Generate code
            'user_id' => $user->id,
            'product_id' => $product->id,
            'nama_makanan' => $product->name,
            'harga' => $product->price,
            'qty' => $qty,
            'total_harga' => $totalHarga,
            'pilihan_pesan' => $pilihanPesan,
            'status' => 'pending', 
            
            // Required legacy fields
            'stand_id' => $product->stand_id,
            'pickup_session' => $pickupSession,
            'payment_method' => 'saldo', // Default to saldo
            'payment_status' => 'pending', // Default
            'order_status' => Order::STATUS_MENUNGGU, // Default status for legacy
            'total_price' => $totalHarga,
        ]);

        return redirect('/pesanan-saya')->with('success', 'Pesanan berhasil dibuat!');
    }

    /**
     * Display the specified resource.
     */
    public function index()
    {
        $orders = Order::where('user_id', auth()->id())
            ->whereNotNull('product_id') // Filter orders created via this new simplified flow
            ->latest()
            ->get();

        return view('siswa.orders.my_orders', compact('orders'));
    }
}
