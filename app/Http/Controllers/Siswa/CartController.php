<?php

namespace App\Http\Controllers\Siswa;

use App\Http\Controllers\Controller;
use App\Models\Cart;
use App\Models\Menu;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CartController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $carts = Cart::with('product')->where('user_id', Auth::id())->get();
        // Calculate total
        $total = $carts->sum('subtotal');
        
        return view('siswa.cart.index', compact('carts', 'total'));
    }

    /**
     * Add item to cart.
     */
    public function store(Request $request, $menuId)
    {
        // Validation?
        // Check availability
        $menu = Menu::findOrFail($menuId);

        if ($menu->status !== 'available') {
            return back()->with('error', 'Menu sedang tidak tersedia.');
        }

        // Check existing
        $cart = Cart::where('user_id', Auth::id())
            ->where('product_id', $menu->id)
            ->first();

        if ($cart) {
            $cart->qty += 1;
            $cart->subtotal = $cart->qty * $menu->price;
            $cart->save();
        } else {
            Cart::create([
                'user_id' => Auth::id(),
                'product_id' => $menu->id,
                'qty' => 1,
                'harga' => $menu->price,
                'subtotal' => $menu->price
            ]);
        }

        return back()->with('success', 'Menu ditambahkan ke keranjang');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $cart = Cart::where('user_id', Auth::id())->findOrFail($id);
        $cart->delete();

        return back()->with('success', 'Menu dihapus dari keranjang');
    }

    public function update(Request $request, $id)
    {
       // Basic update logic for qty
       $request->validate(['qty' => 'required|integer|min:1']);
       
       $cart = Cart::where('user_id', Auth::id())->findOrFail($id);
       $cart->qty = $request->qty;
       // We should re-fetch price from product to be safe? Or use stored price?
       // Usually stored price is for history, but cart should reflect current price?
       // Let's use current product price.
       $price = $cart->product->price; 
       $cart->subtotal = $cart->qty * $price;
       $cart->save();

       return back()->with('success', 'Keranjang diperbarui');
    }
}
