@extends('siswa.layouts.app')

@section('title', 'Detail Pesanan #' . $order->order_code)

@section('content')
<div class="max-w-md md:max-w-2xl mx-auto px-4 pb-20">
    <div class="mb-6">
        <a href="{{ route('pembeli.orders.index') }}" class="text-indigo-600 hover:text-indigo-700 text-sm font-medium flex items-center gap-1 mb-4 transition-colors">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" /></svg>
            Kembali ke Pesanan Saya
        </a>
        <h1 class="text-2xl font-bold text-gray-800">Detail Pesanan</h1>
    </div>

    <!-- Ticket Card -->
    <div class="bg-white rounded-2xl shadow-xl overflow-hidden border border-gray-200 relative">
        <!-- Status Banner -->
        <div class="px-6 py-4 {{ $order->order_status === 'done' ? 'bg-green-600' : ($order->order_status === 'served' ? 'bg-indigo-600' : ($order->order_status === 'cancelled' ? 'bg-red-600' : 'bg-orange-500')) }} text-white text-center">
            <h2 class="font-bold text-lg uppercase tracking-wide">{{ $order->order_status }}</h2>
            <p class="text-xs opacity-90">{{ $order->updated_at->format('d M Y, H:i') }}</p>
        </div>

        <div class="p-6 md:p-8">
            <!-- Queue Number -->
            <div class="text-center mb-8 border-b border-dashed border-gray-300 pb-8">
                <p class="text-gray-500 text-sm uppercase mb-2">Kode Pesanan / Antrian</p>
                <h1 class="text-5xl font-extrabold text-gray-900 tracking-widest">{{ $order->order_code }}</h1>
                <p class="text-indigo-600 text-sm font-medium mt-2">{{ $order->stand->name ?? 'Stand Unknown' }}</p>
            </div>

            <!-- Items -->
            <div class="space-y-4 mb-8">
                <h3 class="text-sm font-bold text-gray-500 uppercase tracking-wide mb-3">Item Pesanan</h3>
                
                @if($order->items && $order->items->count() > 0)
                    {{-- Legacy / Multi-item Order --}}
                    @foreach($order->items as $item)
                        <div class="flex justify-between items-center pb-3 border-b border-gray-100 last:border-0 last:pb-0">
                            <div class="flex items-center gap-3">
                                <div class="h-9 w-9 rounded-lg bg-indigo-50 flex items-center justify-center text-xs font-bold text-indigo-600 border border-indigo-100">
                                    {{ $item->quantity }}x
                                </div>
                                <div>
                                    <h4 class="text-gray-800 font-medium text-sm">{{ $item->menu->name ?? 'Menu Deleted' }}</h4>
                                    @if($item->notes)
                                        <p class="text-xs text-gray-500 italic mt-0.5">Note: {{ $item->notes }}</p>
                                    @endif
                                </div>
                            </div>
                            <span class="text-gray-900 font-medium text-sm">Rp {{ number_format($item->price * $item->quantity, 0, ',', '.') }}</span>
                        </div>
                    @endforeach
                @else
                    {{-- New Single Item Order Style --}}
                    <div class="flex justify-between items-center pb-3 border-b border-gray-100 last:border-0 last:pb-0">
                        <div class="flex items-center gap-3">
                            <div class="h-9 w-9 rounded-lg bg-indigo-50 flex items-center justify-center text-xs font-bold text-indigo-600 border border-indigo-100">
                                {{ (int) $order->qty }}x
                            </div>
                            <div>
                                <h4 class="text-gray-800 font-medium text-sm">{{ $order->nama_makanan ?? 'Menu Item' }}</h4>
                                @if($order->pilihan_pesan)
                                    <p class="text-xs text-gray-500 mt-0.5 capitalize">
                                        {{ str_replace('_', ' ', $order->pilihan_pesan) }}
                                    </p>
                                @endif
                            </div>
                        </div>
                        <div class="text-right">
                             <span class="block text-gray-900 font-medium text-sm">Rp {{ number_format($order->total_price ?? ($order->harga * $order->qty), 0, ',', '.') }}</span>
                        </div>
                    </div>
                @endif
            </div>

            <!-- Summary -->
            <div class="bg-gray-50 rounded-xl p-4 space-y-2 border border-gray-100">
                <div class="flex justify-between text-sm">
                    <span class="text-gray-500">Metode Pembayaran</span>
                    <span class="text-gray-900 font-medium capitalize">{{ $order->payment_method }}</span>
                </div>
                <div class="flex justify-between text-sm">
                    <span class="text-gray-500">Status Pembayaran</span>
                    <span class="font-bold uppercase text-xs px-2 py-0.5 rounded {{ $order->payment_status === 'paid' ? 'bg-green-100 text-green-600' : 'bg-orange-100 text-orange-600' }}">
                        {{ $order->payment_status }}
                    </span>
                </div>
                <div class="flex justify-between text-sm">
                    <span class="text-gray-500">Waktu Pengambilan</span>
                    <span class="text-gray-900 font-medium capitalize">{{ $order->pickup_session }}</span>
                </div>
                <div class="border-t border-gray-200 my-2 pt-2 flex justify-between items-center">
                    <span class="text-gray-700 font-bold">Total Bayar</span>
                    <span class="text-xl font-bold text-indigo-600">Rp {{ number_format($order->total_price, 0, ',', '.') }}</span>
                </div>
            </div>

            <!-- Help text -->
            <div class="mt-6 text-center">
                <p class="text-xs text-gray-400">Tunjukkan kode pesanan ini kepada petugas stand saat mengambil pesanan.</p>
            </div>
        </div>
        
        <!-- Decoration Dots (Ticket Look) -->
        <!-- Dots should match the body background color (bg-gray-50 in app.blade.php) -->
        <div class="absolute top-[80px] -left-3 w-6 h-6 bg-gray-50 rounded-full border border-gray-200"></div>
        <div class="absolute top-[80px] -right-3 w-6 h-6 bg-gray-50 rounded-full border border-gray-200"></div>
    </div>
</div>
@endsection