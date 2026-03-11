<?php

namespace App\Services;

use App\Models\Transaction;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class CanteenPayService
{
    public function topUp(User $user, float $amount, string $method): Transaction
    {
        return DB::transaction(function () use ($user, $amount, $method) {
            $user->increment('balance', $amount);

            return $user->transactions()->create([
                'type' => 'topup',
                'amount' => $amount,
                'method' => $method,
                'status' => 'success',
            ]);
        });
    }

    public function recordCashPayment(User $user, float $amount): Transaction
    {
        return $user->transactions()->create([
            'type' => 'payment',
            'amount' => $amount,
            'method' => 'cash',
            'status' => 'success',
        ]);
    }

    public function deductBalance(User $user, float $amount): Transaction
    {
        return DB::transaction(function () use ($user, $amount) {
            $user->decrement('balance', $amount);

            return $user->transactions()->create([
                'type' => 'payment',
                'amount' => $amount,
                'method' => 'saldo',
                'status' => 'success',
            ]);
        });
    }
}
