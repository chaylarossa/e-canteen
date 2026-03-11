@extends('siswa.layouts.app')

@section('title', 'Keranjang Belanja')

@section('content')
<div class="max-w-4xl mx-auto px-4 pb-20">
    <div class="flex items-center justify-between mb-6">
        <h2 class="text-xl font-bold text-gray-800">Keranjang Saya</h2>
        <a href="{{ route('pembeli.home') }}" class="text-indigo-600 font-medium text-sm hover:underline">
            &larr; Tambah Menu
        </a>
    </div>



    @if($carts->count() > 0)
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
            <div class="p-4 md:p-6 space-y-4">
                @foreach($carts as $cart)
                    <div class="flex items-center gap-4 py-4 border-b border-gray-100 last:border-0">
                        <!-- Image -->
                        <div class="w-20 h-20 bg-gray-200 rounded-lg overflow-hidden flex-shrink-0">
                            @if($cart->product->photo)
                                <img src="{{ Storage::url($cart->product->photo) }}" alt="{{ $cart->product->name }}" class="w-full h-full object-cover">
                            @else
                                <div class="w-full h-full flex items-center justify-center text-gray-400">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                    </svg>
                                </div>
                            @endif
                        </div>

                        <!-- Details -->
                        <div class="flex-1">
                            <h3 class="text-base font-semibold text-gray-800">{{ $cart->product->name }}</h3>
                            <p class="text-sm text-gray-500 mb-1">{{ $cart->product->stand->name ?? 'Stand Unknown' }}</p>
                            <p class="text-sm font-bold text-indigo-600">Rp {{ number_format($cart->product->price, 0, ',', '.') }}</p>
                        </div>

                        <!-- Quantity & Remove -->
                        <div class="flex flex-col items-end gap-2">
                            <form action="{{ route('pembeli.cart.update', $cart->id) }}" method="POST" class="flex items-center gap-2">
                                @csrf
                                @method('PATCH')
                                <input type="number" name="qty" value="{{ $cart->qty }}" min="1" class="w-16 rounded-md border-gray-300 text-center text-sm focus:border-indigo-500 focus:ring-indigo-500" onchange="this.form.submit()">
                            </form>
                            
                            <form action="{{ route('pembeli.cart.destroy', $cart->id) }}" method="POST">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-500 text-xs hover:text-red-700 font-medium">
                                    Hapus
                                </button>
                            </form>
                        </div>
                    </div>
                @endforeach
            </div>
            
            <!-- Summary -->
            <div class="bg-gray-50 p-4 md:p-6 border-t border-gray-200">
                <div class="flex justify-between items-center mb-4">
                    <span class="text-gray-600 font-medium">Total Pembayaran</span>
                    <span class="text-xl font-bold text-gray-900">Rp {{ number_format($total, 0, ',', '.') }}</span>
                </div>
                
                <form action="{{ route('pembeli.checkout.index') }}" method="GET"> 
                    <!-- Or direct POST if no confirmation step -->
                    <button type="submit" class="w-full bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-3 px-4 rounded-xl shadow-md transition-colors flex justify-center items-center gap-2">
                        <span>Lanjut Pembayaran</span>
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3" />
                        </svg>
                    </button>
                </form>
            </div>
        </div>
    @else
        <div class="bg-white rounded-xl shadow-sm p-8 text-center border border-gray-100">
            <div class="w-20 h-20 bg-gray-50 rounded-full flex items-center justify-center mx-auto mb-4 text-gray-300">
                 <svg xmlns="http://www.w3.org/2000/svg" class="h-10 w-10" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z" />
                </svg>
            </div>
            <h3 class="text-lg font-medium text-gray-900 mb-2">Keranjang Kosong</h3>
            <p class="text-gray-500 mb-6">Belum ada menu yang ditambahkan.</p>
            <a href="{{ route('pembeli.home') }}" class="inline-flex items-center justify-center px-6 py-2 border border-transparent text-sm font-medium rounded-md text-white bg-indigo-600 hover:bg-indigo-700 shadow-sm">
                Jelajahi Menu
            </a>
        </div>
    @endif
</div>
@endsection
