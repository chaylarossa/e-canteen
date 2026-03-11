@extends('siswa.layouts.app')

@section('title', 'K40 Pay - Canteen Wallet')

@section('content')
<div class="max-w-md md:max-w-4xl lg:max-w-6xl mx-auto px-4 pb-20">
    <!-- Header Card -->
    <div class="bg-gradient-to-r from-gray-900 to-indigo-900 rounded-2xl p-6 md:p-10 text-white shadow-xl shadow-gray-200 relative overflow-hidden mb-8">
        <div class="absolute right-0 top-0 opacity-20 transform translate-x-10 translate-y-[-20%]">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-64 w-64" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z" />
            </svg>
        </div>
        
        <div class="relative z-10">
            <div class="flex items-center gap-2 mb-2 opacity-80">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z" /></svg>
                <span class="text-sm font-medium uppercase tracking-widest">Saldo K40 Pay</span>
            </div>
            <h1 class="text-4xl md:text-5xl font-extrabold mb-8 drop-shadow-sm">Rp {{ number_format($user->balance, 0, ',', '.') }}</h1>
            
            <a href="{{ route('pembeli.wallet.topup') }}" class="inline-flex items-center bg-white text-indigo-700 hover:bg-gray-50 font-bold px-6 py-3 rounded-full shadow-lg transition-transform hover:scale-105 active:scale-95 group">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2 group-hover:rotate-12 transition-transform" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6" /></svg>
                Isi Saldo (Top Up)
            </a>
        </div>
    </div>

    <!-- Transaction History -->
    <div x-data="{ activeTab: 'topup' }" class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
        <!-- Tabs -->
        <div class="flex border-b border-gray-100">
            <button @click="activeTab = 'topup'" :class="activeTab === 'topup' ? 'border-b-2 border-indigo-600 text-indigo-600 font-bold bg-indigo-50/50' : 'text-gray-500 hover:text-gray-800 hover:bg-gray-50'" class="flex-1 py-4 text-sm transition-all focus:outline-none">
                Riwayat Top Up
            </button>
            <button @click="activeTab = 'payment'" :class="activeTab === 'payment' ? 'border-b-2 border-indigo-600 text-indigo-600 font-bold bg-indigo-50/50' : 'text-gray-500 hover:text-gray-800 hover:bg-gray-50'" class="flex-1 py-4 text-sm transition-all focus:outline-none">
                Riwayat Pemakaian
            </button>
        </div>

        <!-- Content -->
        <div class="p-6 h-[400px] overflow-y-auto custom-scrollbar">
            <!-- TAB TOPUP -->
            <div x-show="activeTab === 'topup'" class="space-y-4" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 translate-y-2" x-transition:enter-end="opacity-100 translate-y-0">
                @forelse($topups as $trx)
                    <div class="flex items-center justify-between p-4 bg-white rounded-lg border border-gray-100 hover:border-indigo-100 hover:shadow-sm transition-all shadow-sm">
                        <div class="flex items-center gap-4">
                            <div class="p-2 bg-green-50 text-green-600 rounded-lg">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 11l5-5m0 0l5 5m-5-5v12" /></svg>
                            </div>
                            <div>
                                <h4 class="text-gray-900 font-bold text-sm">Top Up Saldo</h4>
                                <p class="text-gray-500 text-xs">{{ $trx->created_at->format('d M Y, H:i') }} • {{ $trx->method ?? 'Transfer' }}</p>
                            </div>
                        </div>
                        <div class="text-right">
                            <h4 class="text-green-600 font-bold text-sm">+ Rp {{ number_format($trx->amount, 0, ',', '.') }}</h4>
                            <span class="text-[10px] uppercase font-bold tracking-wide {{ $trx->status == 'success' ? 'text-green-600' : 'text-orange-600' }}">{{ $trx->status }}</span>
                        </div>
                    </div>
                @empty
                    <div class="text-center py-10 text-gray-400">
                        <p class="text-sm">Belum ada riwayat top up</p>
                    </div>
                @endforelse
            </div>

            <!-- TAB PAYMENT -->
            <div x-show="activeTab === 'payment'" class="space-y-4" style="display: none;" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 translate-y-2" x-transition:enter-end="opacity-100 translate-y-0">
                @forelse($payments as $trx)
                    <div class="flex items-center justify-between p-4 bg-white rounded-lg border border-gray-100 hover:border-red-100 hover:shadow-sm transition-all shadow-sm">
                        <div class="flex items-center gap-4">
                            <div class="p-2 bg-red-50 text-red-600 rounded-lg">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z" /></svg>
                            </div>
                            <div>
                                <h4 class="text-gray-900 font-bold text-sm">Pembayaran Pesanan</h4>
                                <p class="text-gray-500 text-xs">{{ $trx->created_at->format('d M Y, H:i') }}</p>
                            </div>
                        </div>
                        <div class="text-right">
                            <h4 class="text-red-600 font-bold text-sm">- Rp {{ number_format($trx->amount, 0, ',', '.') }}</h4>
                            <span class="text-[10px] uppercase font-bold tracking-wide text-green-600">Success</span>
                        </div>
                    </div>
                @empty
                    <div class="text-center py-10 text-gray-400">
                        <p class="text-sm">Belum ada riwayat transaksi</p>
                    </div>
                @endforelse
            </div>
        </div>
    </div>
</div>

<!-- Alpine JS for Tabs -->
<script src="//unpkg.com/alpinejs" defer></script>
@endsection