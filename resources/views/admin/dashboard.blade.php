@extends('siswa.layouts.app')

@section('title', 'Admin Dashboard')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <div class="flex justify-between items-center mb-8">
        <h1 class="text-3xl font-bold text-gray-800">Admin Dashboard</h1>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
        <div class="bg-indigo-600 rounded-xl shadow-lg p-6 text-white transform transition hover:scale-105">
            <h3 class="font-bold text-lg mb-2">Total Transaksi</h3>
            <p class="text-4xl font-bold">{{ $total_transactions ?? 0 }}</p>
            <p class="text-sm opacity-75 mt-2">Semua waktu</p>
        </div>
        <div class="bg-blue-600 rounded-xl shadow-lg p-6 text-white transform transition hover:scale-105">
            <h3 class="font-bold text-lg mb-2">Total Pesanan</h3>
            <p class="text-4xl font-bold">{{ $total_orders ?? 0 }}</p>
            <p class="text-sm opacity-75 mt-2">Status selesai</p>
        </div>
        <div class="bg-green-600 rounded-xl shadow-lg p-6 text-white transform transition hover:scale-105">
            <h3 class="font-bold text-lg mb-2">Perputaran Uang</h3>
            <p class="text-4xl font-bold">Rp {{ number_format($total_revenue ?? 0, 0, ',', '.') }}</p>
            <p class="text-sm opacity-75 mt-2">Total pembelian</p>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
        <!-- Recent Orders -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
            <div class="p-6 border-b border-gray-200 flex justify-between items-center bg-gray-50">
                <h2 class="text-xl font-bold text-gray-800 flex items-center">
                    <svg class="w-5 h-5 mr-2 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path></svg>
                    Pesanan Terbaru
                </h2>
                <a href="{{ route('admin.orders.index') }}" class="text-indigo-600 text-sm font-semibold hover:text-indigo-800 transition">Lihat Semua →</a>
            </div>
            <div class="divide-y divide-gray-100">
                @forelse($recent_orders as $order)
                <div class="p-4 hover:bg-gray-50 transition flex justify-between items-center">
                    <div>
                        <p class="font-semibold text-gray-800">Order #{{ $order->id }}</p>
                        <p class="text-sm text-gray-500">{{ $order->user->name }}</p>
                    </div>
                    <div class="text-right">
                        <p class="font-bold text-gray-800">Rp {{ number_format($order->total_price, 0, ',', '.') }}</p>
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium 
                            {{ $order->status == 'completed' ? 'bg-green-100 text-green-800' : 
                               ($order->status == 'pending' ? 'bg-yellow-100 text-yellow-800' : 'bg-gray-100 text-gray-800') }}">
                            {{ ucfirst($order->status) }}
                        </span>
                    </div>
                </div>
                @empty
                <div class="p-8 text-center text-gray-500">Belum ada pesanan terbaru.</div>
                @endforelse
            </div>
        </div>

        <!-- Recent Transactions -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
            <div class="p-6 border-b border-gray-200 flex justify-between items-center bg-gray-50">
                <h2 class="text-xl font-bold text-gray-800 flex items-center">
                    <svg class="w-5 h-5 mr-2 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    Transaksi Dompet
                </h2>
                <a href="{{ route('admin.transactions.index') }}" class="text-indigo-600 text-sm font-semibold hover:text-indigo-800 transition">Lihat Semua →</a>
            </div>
            <div class="divide-y divide-gray-100">
                @forelse($recent_transactions as $trx)
                <div class="p-4 hover:bg-gray-50 transition flex justify-between items-center">
                    <div class="flex items-center">
                        <div class="mr-3 p-2 rounded-full {{ $trx->type == 'credit' ? 'bg-green-100 text-green-600' : 'bg-red-100 text-red-600' }}">
                            @if($trx->type == 'credit')
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path></svg>
                            @else
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 12H4"></path></svg>
                            @endif
                        </div>
                        <div>
                            <p class="font-semibold text-gray-800">{{ $trx->user->name }}</p>
                            <p class="text-xs text-gray-500">{{ $trx->created_at->format('d M Y, H:i') }}</p>
                        </div>
                    </div>
                    <div class="text-right">
                        <p class="font-bold {{ $trx->type == 'credit' ? 'text-green-600' : 'text-red-600' }}">
                            {{ $trx->type == 'credit' ? '+' : '-' }} Rp {{ number_format($trx->amount, 0, ',', '.') }}
                        </p>
                        <p class="text-xs text-gray-500 capitalize">{{ $trx->type == 'credit' ? 'Top Up' : 'Pembelian' }}</p>
                    </div>
                </div>
                @empty
                <div class="p-8 text-center text-gray-500">Belum ada transaksi terbaru.</div>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection
