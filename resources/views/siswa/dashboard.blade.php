@extends('siswa.layouts.app')

@section('title', 'Dashboard Pembeli')

@section('content')
<div class="max-w-md md:max-w-4xl lg:max-w-6xl mx-auto px-4 py-6 mb-24">
    <!-- Greeting Header -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6 mb-6 flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-gray-800 mb-1">Halo, {{ $user->name }} 👋</h1>
            <p class="text-gray-500 text-sm">Selamat datang di Kantin Virtual SMKN 40 Jakarta</p>
        </div>
        <div>
            <span class="bg-indigo-50 text-indigo-600 border border-indigo-100 px-4 py-1.5 rounded-full text-xs font-bold uppercase tracking-wider">
                Pembeli Active
            </span>
        </div>
    </div>

    <!-- Stats Grid -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-8">
        <!-- Balance Card -->
        <div class="md:col-span-2 bg-gray-900 rounded-xl p-6 text-white shadow-lg shadow-gray-200 relative overflow-hidden group">
            <!-- Background Gradient Overlay -->
            <div class="absolute inset-0 bg-gradient-to-r from-gray-900 to-indigo-900/80"></div>
            
            <div class="absolute right-0 top-0 opacity-10 transform translate-x-4 -translate-y-2 group-hover:scale-110 transition-transform duration-500">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-32 w-32" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
            </div>
            <p class="text-gray-300 text-sm font-medium mb-1 relative z-10">Saldo K40 Pay</p>
            <h2 class="text-3xl font-bold mb-6 relative z-10">Rp {{ number_format($stats['balance'] ?? 0, 0, ',', '.') }}</h2>
            
            <div class="flex gap-3 relative z-10">
                <a href="{{ route('pembeli.wallet.topup') }}" class="bg-white text-indigo-900 hover:bg-gray-50 px-4 py-2 rounded-lg text-sm font-bold transition-colors shadow-sm">
                    + Top Up
                </a>
                <a href="{{ route('pembeli.wallet.index') }}" class="bg-gray-700/50 hover:bg-gray-700/70 text-white px-4 py-2 rounded-lg text-sm font-medium transition-colors backdrop-blur-sm border border-gray-600">
                    Riwayat
                </a>
            </div>
        </div>

        <!-- Orders Stats -->
        <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-200 flex flex-col justify-center">
            <div class="flex items-center gap-3 mb-2">
                <div class="p-2 bg-blue-50 rounded-lg text-blue-600">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" />
                    </svg>
                </div>
                <p class="text-gray-400 text-xs font-medium uppercase tracking-wide">Total Pesanan</p>
            </div>
            <h3 class="text-2xl font-bold text-gray-800">{{ $stats['total_orders'] ?? 0 }}</h3>
            <p class="text-gray-500 text-xs mt-1">Order dibuat</p>
        </div>

        <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-200 flex flex-col justify-center">
            <div class="flex items-center gap-3 mb-2">
                <div class="p-2 bg-green-50 rounded-lg text-green-600">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                </div>
                <p class="text-gray-400 text-xs font-medium uppercase tracking-wide">Selesai</p>
            </div>
            <h3 class="text-2xl font-bold text-gray-800">{{ $stats['paid_orders'] ?? 0 }}</h3>
            <p class="text-gray-500 text-xs mt-1">Transaksi sukses</p>
        </div>
    </div>

    <!-- Recent Orders -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
        <div class="px-6 py-4 border-b border-gray-200 flex justify-between items-center bg-gray-50">
            <h3 class="text-gray-800 font-bold flex items-center gap-2">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-indigo-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                Pesanan Terbaru
            </h3>
            <a href="{{ route('pembeli.orders.index') }}" class="text-xs text-indigo-600 hover:text-indigo-700 font-medium transition-colors">Lihat Semua →</a>
        </div>
        
        <div class="divide-y divide-gray-100">
            @forelse($orders as $order)
                <div class="p-4 hover:bg-gray-50 transition-colors flex items-center justify-between group">
                    <div class="flex items-start gap-4">
                        <div class="bg-gray-100 p-2 rounded-lg text-gray-400 group-hover:text-gray-600 transition-colors">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                            </svg>
                        </div>
                        <div>
                            <div class="flex items-center gap-2 mb-1">
                                <span class="text-gray-800 font-bold text-sm">#{{ $order->order_code }}</span>
                                <span class="text-xs px-2 py-0.5 rounded text-gray-500 bg-gray-100 border border-gray-200">
                                    {{ $order->created_at->format('d M H:i') }}
                                </span>
                            </div>
                            <p class="text-gray-500 text-sm line-clamp-1">
                                {{ $order->stand->name ?? 'Unknown Stand' }} • Rp {{ number_format($order->total_price, 0, ',', '.') }}
                            </p>
                        </div>
                    </div>
                    
                    <div class="text-right">
                        <span class="inline-block px-2 py-1 rounded text-[10px] font-bold uppercase tracking-wide
                            {{ $order->payment_status === 'paid' ? 'bg-green-100 text-green-600 border border-green-200' : 'bg-orange-100 text-orange-600 border border-orange-200' }}">
                            {{ $order->order_status }}
                        </span>
                    </div>
                </div>
            @empty
                <div class="p-8 text-center text-gray-500">
                    <p class="text-sm">Belum ada pesanan.</p>
                    <a href="{{ route('pembeli.stands.index') }}" class="inline-block mt-3 text-indigo-600 text-sm hover:underline">Mulai Pesan sekarang</a>
                </div>
            @endforelse
        </div>
    </div>
</div>
@endsection

