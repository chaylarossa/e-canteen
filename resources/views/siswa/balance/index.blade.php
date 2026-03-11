@extends('siswa.layouts.app')

@section('content')
<h5 class="mb-3">Canteen Pay</h5>
<div class="card mb-3">
    <div class="card-body d-flex justify-content-between align-items-center">
        <div>
            <small>Saldo Anda</small>
            <h3>Rp {{ number_format($user->balance,0,',','.') }}</h3>
        </div>
        <form class="d-flex gap-2" method="POST" action="{{ route('pembeli.wallet.store') }}">
            @csrf
            <input type="number" name="amount" class="form-control" placeholder="Nominal" min="10000" step="1000" required>
            <select name="method" class="form-select" required>
                <option value="transfer_bank">Transfer Bank</option>
                <option value="dana">DANA</option>
                <option value="ovo">OVO</option>
                <option value="gopay">GoPay</option>
                <option value="shopeepay">ShopeePay</option>
            </select>
            <button class="btn btn-success">Top Up</button>
        </form>
    </div>
</div>

<div class="card">
    <div class="card-header">Riwayat Transaksi</div>
    <div class="card-body">
        <table class="table table-sm">
            <thead>
                <tr>
                    <th>Jenis</th>
                    <th>Metode</th>
                    <th>Nominal</th>
                    <th>Status</th>
                    <th>Tanggal</th>
                </tr>
            </thead>
            <tbody>
                @forelse($transactions as $trx)
                <tr>
                    <td>{{ $trx->type }}</td>
                    <td>{{ $trx->method }}</td>
                    <td>Rp {{ number_format($trx->amount,0,',','.') }}</td>
                    <td>{{ $trx->status }}</td>
                    <td>{{ $trx->created_at }}</td>
                </tr>
                @empty
                <tr><td colspan="5">Belum ada transaksi.</td></tr>
                @endforelse
            </tbody>
        </table>
        {{ $transactions->links() }}
    </div>
</div>
@endsection
