<?php

namespace App\Http\Controllers\Siswa;

use App\Http\Controllers\Controller;
use App\Http\Requests\Siswa\TopupRequest;
use App\Notifications\TopupSuccessNotification;
use App\Services\CanteenPayService;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Notification;

class BalanceController extends Controller
{
    public function __construct(private readonly CanteenPayService $canteenPayService)
    {
    }

    public function index()
    {
        $user = Auth::user();
        $transactions = $user->transactions()->latest()->paginate(10);
        return view('siswa.balance.index', compact('user', 'transactions'));
    }

    public function store(TopupRequest $request)
    {
        $user = $request->user();
        $topup = $this->canteenPayService->topUp($user, (float) $request->amount, $request->method);
        Notification::send($user, new TopupSuccessNotification($topup));

        return back()->with('success', 'Top up berhasil. Saldo bertambah.');
    }
}
