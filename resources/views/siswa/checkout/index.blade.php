@extends('siswa.layouts.app')

@section('title', 'Checkout')

@section('content')
<div class="max-w-4xl mx-auto px-4 pb-20">
    <h2 class="text-2xl font-bold text-gray-800 mb-6">Konfirmasi Pesanan</h2>

    @if(session('error'))
        <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 mb-4" role="alert">
            <p>{{ session('error') }}</p>
        </div>
    @endif

    <form action="{{ route('pembeli.checkout.store') }}" method="POST">
        @csrf
        
        <div class="space-y-6">
            @foreach($groupedCarts as $standName => $items)
                <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
                    <div class="bg-gray-50 px-4 py-3 border-b border-gray-200">
                        <h3 class="font-bold text-gray-700 flex items-center gap-2">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-indigo-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                            </svg>
                            {{ $standName }}
                        </h3>
                    </div>
                    <div class="p-4 space-y-3">
                        @foreach($items as $item)
                        <div class="flex justify-between items-start">
                            <div class="flex gap-3">
                                <div class="w-12 h-12 bg-gray-200 rounded-md overflow-hidden flex-shrink-0">
                                     @if($item->product->photo)
                                        <img src="{{ Storage::url($item->product->photo) }}" class="w-full h-full object-cover">
                                    @endif
                                </div>
                                <div>
                                    <p class="font-medium text-gray-800">{{ $item->product->name }}</p>
                                    <p class="text-xs text-gray-500">{{ $item->qty }} x Rp {{ number_format($item->product->price, 0, ',', '.') }}</p>
                                </div>
                            </div>
                            <p class="font-semibold text-gray-700">Rp {{ number_format($item->subtotal, 0, ',', '.') }}</p>
                        </div>
                        @endforeach
                        <div class="border-t border-gray-100 pt-3 flex justify-between font-bold text-gray-900">
                            <span>Subtotal Stand</span>
                            <span>Rp {{ number_format($items->sum('subtotal'), 0, ',', '.') }}</span>
                        </div>
                    </div>
                </div>
            @endforeach

            <!-- Options -->
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 space-y-4">
                <h3 class="font-bold text-gray-800 text-lg">Detail Pengambilan</h3>
                
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Waktu Pengambilan</label>
                    <div class="grid grid-cols-2 gap-4">
                        <label class="cursor-pointer border rounded-lg p-3 hover:bg-gray-50 has-[:checked]:border-indigo-500 has-[:checked]:bg-indigo-50 transition-colors">
                            <input type="radio" name="pickup_session" value="istirahat_1" class="hidden" required checked>
                            <span class="block font-semibold text-gray-900">Istirahat 1</span>
                            <span class="block text-xs text-gray-500">09:30 - 10:00</span>
                        </label>
                        <label class="cursor-pointer border rounded-lg p-3 hover:bg-gray-50 has-[:checked]:border-indigo-500 has-[:checked]:bg-indigo-50 transition-colors">
                            <input type="radio" name="pickup_session" value="istirahat_2" class="hidden" required>
                            <span class="block font-semibold text-gray-900">Istirahat 2</span>
                            <span class="block text-xs text-gray-500">11:30 - 12:30</span>
                        </label>
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Metode Pembayaran</label>
                    <div class="space-y-3">
                         <label class="flex items-center justify-between border rounded-lg p-3 cursor-pointer hover:bg-gray-50 has-[:checked]:border-indigo-500 has-[:checked]:bg-indigo-50 transition-colors">
                            <div class="flex items-center gap-3">
                                <input type="radio" name="payment_method" value="saldo" class="h-4 w-4 text-indigo-600 focus:ring-indigo-500 border-gray-300" required checked>
                                <div>
                                    <span class="block font-semibold text-gray-900">Saldo Dompet Digital</span>
                                    <span class="block text-xs {{ auth()->user()->balance < $totalPrice ? 'text-red-500' : 'text-green-600' }}">
                                        Saldo Anda: Rp {{ number_format(auth()->user()->balance, 0, ',', '.') }}
                                    </span>
                                </div>
                            </div>
                            @if(auth()->user()->balance < $totalPrice)
                                <span class="text-xs font-bold text-red-500 bg-red-100 px-2 py-1 rounded">Tidak Cukup</span>
                            @endif
                        </label>
                        
                        <label class="flex items-center gap-3 border rounded-lg p-3 cursor-pointer hover:bg-gray-50 has-[:checked]:border-indigo-500 has-[:checked]:bg-indigo-50 transition-colors">
                            <input type="radio" name="payment_method" value="cash" class="h-4 w-4 text-indigo-600 focus:ring-indigo-500 border-gray-300" required>
                            <div>
                                <span class="block font-semibold text-gray-900">Tunai (Bayar di Kantin)</span>
                                <span class="block text-xs text-gray-500">Bayar langsung saat pengambilan pesanan</span>
                            </div>
                        </label>
                    </div>
                </div>
            </div>

            <!-- Total & Action -->
            <div class="bg-gray-50 p-6 rounded-xl border border-gray-200 sticky bottom-0 z-10">
                <div class="flex justify-between items-center mb-4">
                    <span class="text-lg font-medium text-gray-700">Total Pembayaran</span>
                    <span class="text-2xl font-bold text-indigo-600">Rp {{ number_format($totalPrice, 0, ',', '.') }}</span>
                </div>
                
                <button type="submit" class="w-full bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-3 px-4 rounded-xl shadow-lg transition-transform transform active:scale-95 flex justify-center items-center gap-2"
                    {{ (auth()->user()->balance < $totalPrice) ? 'onclick="if(document.querySelector(\'input[name=payment_method]:checked\').value === \'saldo\') { alert(\'Saldo tidak mencukupi!\'); return false; }"' : '' }}>
                    <span>Bayar Sekarang</span>
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z" />
                    </svg>
                </button>
            </div>
        </div>
    </form>
</div>
@endsection
