@extends('siswa.layouts.app')

@section('title', 'Riwayat Pesanan')

@section('content')
<div class="max-w-4xl mx-auto px-4 pb-20">
    <div class="flex items-center justify-between mb-6">
        <h2 class="text-2xl font-bold text-gray-800">Riwayat Pesanan</h2>
        <a href="{{ route('pembeli.home') }}" class="text-indigo-600 font-medium text-sm hover:underline">
            &larr; Pesan Lagi
        </a>
    </div>

    @if(session('success'))
        <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 mb-4" role="alert">
            <p>{{ session('success') }}</p>
        </div>
    @endif

    @if($orders->count() > 0)
        <!-- Orders List -->
        <div class="space-y-6">
            @foreach($orders as $order)
                <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
                    <!-- Header -->
                    <div class="bg-gray-50 px-4 py-3 border-b border-gray-200 flex flex-col md:flex-row justify-between items-start md:items-center gap-2">
                        <div class="flex items-center gap-3">
                            <div class="bg-indigo-100 p-2 rounded-lg text-indigo-600">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                                </svg>
                            </div>
                            <div>
                                <h3 class="font-bold text-gray-800 text-base">{{ $order->stand ? $order->stand->name : 'Stand Tidak Diketahui' }}</h3>
                                <div class="flex items-center gap-2 text-xs text-gray-500">
                                    <span>#{{ $order->order_code }}</span>
                                    <span>&bull;</span>
                                    <span>{{ $order->created_at->format('d M Y, H:i') }}</span>
                                </div>
                            </div>
                        </div>

                        <div class="self-end md:self-auto flex items-center gap-2">
                             @php
                                $statusClasses = [
                                    'menunggu' => 'bg-yellow-100 text-yellow-800',
                                    'sedang_disiapkan' => 'bg-blue-100 text-blue-800',
                                    'siap_diambil' => 'bg-green-100 text-green-800',
                                    'selesai' => 'bg-gray-100 text-gray-800',
                                    'expired' => 'bg-red-100 text-red-800',
                                ];
                                $statusLabels = [
                                    'menunggu' => 'Menunggu',
                                    'sedang_disiapkan' => 'Proses',
                                    'siap_diambil' => 'Siap',
                                    'selesai' => 'Selesai',
                                    'expired' => 'Expired',
                                ];
                                $currentStatus = $order->order_status;
                            @endphp
                            <span class="px-3 py-1 rounded-full text-xs font-semibold {{ $statusClasses[$currentStatus] ?? 'bg-gray-100' }}">
                                {{ $statusLabels[$currentStatus] ?? ucfirst($currentStatus) }}
                            </span>
                        </div>
                    </div>

                    <!-- Items -->
                    <div class="p-4 border-b border-gray-100">
                        @foreach($order->items as $item)
                        <div class="flex justify-between items-center py-2 first:pt-0 last:pb-0">
                                <div class="flex items-center gap-3">
                                    <span class="bg-gray-100 text-gray-600 text-xs font-bold px-2 py-1 rounded">{{ $item->quantity }}x</span>
                                    <span class="text-sm text-gray-700 font-medium">
                                        {{ $item->menu ? $item->menu->name : 'Menu Terhapus' }}
                                    </span>
                                </div>
                                <span class="text-sm font-semibold text-gray-900">Rp {{ number_format(($item->price * $item->quantity), 0, ',', '.') }}</span>
                        </div>
                        @endforeach
                    </div>

                    <!-- Footer: Pickup & Total -->
                    <div class="bg-gray-50 px-4 py-3 flex justify-between items-center">
                        <div class="text-xs text-gray-500">
                            <span class="block">Ambil: <strong class="text-gray-700">{{ ucfirst(str_replace('_', ' ', $order->pickup_session)) }}</strong></span>
                            <span class="block">Bayar: <strong class="text-gray-700">{{ ucfirst($order->payment_method) }}</strong></span>
                        </div>
                        <div class="text-right">
                            <span class="block text-xs text-gray-500">Total Harga</span>
                            <span class="text-lg font-bold text-indigo-600">Rp {{ number_format($order->total_price, 0, ',', '.') }}</span>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @else
        <!-- Empty State -->
        <div class="bg-white rounded-xl shadow-sm p-10 text-center border border-gray-100">
            <div class="w-20 h-20 bg-gray-50 rounded-full flex items-center justify-center mx-auto mb-4 text-gray-300">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-10 w-10" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                </svg>
            </div>
            <h3 class="text-lg font-medium text-gray-900 mb-2">Belum Ada Pesanan</h3>
            <p class="text-gray-500 mb-6">Mulai pesan makanan favoritmu sekarang!</p>
            <a href="{{ route('pembeli.home') }}" class="inline-flex items-center justify-center px-6 py-2 border border-transparent text-sm font-medium rounded-md text-white bg-indigo-600 hover:bg-indigo-700 shadow-sm transition-colors">
                Jelajahi Menu
            </a>
        </div>
    @endif
</div>
@endsection

