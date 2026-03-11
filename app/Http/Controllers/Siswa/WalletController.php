<?php

namespace App\Http\Controllers\Siswa;

use App\Http\Controllers\Controller;
use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class WalletController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        
        $topups = $user->transactions()
            ->where('type', 'topup')
            ->latest()
            ->get();
            
        $payments = $user->transactions()
            ->where('type', 'payment')
            ->latest()
            ->get();

        return view('siswa.wallet.index', compact('user', 'topups', 'payments'));
    }

    public function topupForm()
    {
        return view('siswa.wallet.topup');
    }

    public function topupStore(Request $request)
    {
        $request->validate([
            'amount' => 'required|numeric|min:10000',
            'method' => 'required|string',
        ]);

        $amount = $request->amount;
        $user = Auth::user();

        // 1. Create Transaction
        Transaction::create([
            'user_id' => $user->id,
            'type' => 'topup',
            'amount' => $amount,
            'method' => $request->method,
            'status' => 'success', // Mock success for now
        ]);

        // 2. Update Balance
        $user->increment('balance', $amount);

        return redirect()->route('pembeli.wallet.index')->with('success', 'Top Up Berhasil!');
    }
}
