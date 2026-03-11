@extends('siswa.layouts.app')

@section('title', 'Top Up Saldo')

@section('content')
<div class="max-w-md mx-auto px-4 pb-20">
    <div class="flex items-center gap-2 mb-6">
        <a href="{{ route('pembeli.wallet.index') }}" class="p-2 -ml-2 text-gray-400 hover:text-gray-800 hover:bg-gray-100 rounded-full transition-colors">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" /></svg>
        </a>
        <h1 class="text-2xl font-bold text-gray-800">Isi Saldo</h1>
    </div>

    <!-- Top Up Form -->
    <form action="{{ route('pembeli.wallet.store') }}" method="POST" x-data="{ nominal: 0, custom: '' }">
        @csrf
        
        <!-- Nominal Selection -->
        <h2 class="text-sm font-bold text-gray-500 uppercase tracking-wide mb-3">Pilih Nominal</h2>
        <div class="grid grid-cols-2 gap-3 mb-4">
            @foreach([10000, 20000, 50000, 100000] as $amount)
                <button type="button" 
                        @click="nominal = {{ $amount }}; custom = ''"
                        :class="nominal === {{ $amount }} ? 'bg-indigo-600 text-white border-indigo-500 shadow-md transform scale-[1.02]' : 'bg-white text-gray-600 border-gray-200 hover:bg-gray-50 hover:text-gray-900 shadow-sm'"
                        class="p-4 rounded-xl border font-bold text-lg transition-all duration-200">
                    Rp {{ number_format($amount, 0, ',', '.') }}
                </button>
            @endforeach
        </div>

        <!-- Custom Nominal -->
        <div class="mb-8">
            <label class="block text-xs text-gray-500 mb-1">Nominal Lainnya</label>
            <div class="relative">
                <span class="absolute left-4 top-3.5 text-gray-400 font-bold">Rp</span>
                <input type="number" name="custom_amount" x-model="custom" @input="nominal = custom" 
                       class="w-full bg-white text-gray-800 pl-12 pr-4 py-3 rounded-xl border border-gray-200 focus:outline-none focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500 font-bold transition-all placeholder:text-gray-400 shadow-sm" 
                       placeholder="Minimal 10.000">
            </div>
            <!-- Hidden Input for Actual Submission -->
            <input type="hidden" name="amount" :value="nominal">
        </div>

        <!-- Payment Method -->
        <h2 class="text-sm font-bold text-gray-500 uppercase tracking-wide mb-3">Metode Pembayaran</h2>
        <div class="space-y-3 mb-8" x-data="{ method: 'qris' }">
            <input type="hidden" name="method" :value="method">
            
            @foreach(['qris' => 'QRIS (DANA/OVO/GoPay)', 'bank' => 'Transfer Bank (BCA/Mandiri)'] as $key => $label)
                <div @click="method = '{{ $key }}'" 
                     :class="method === '{{ $key }}' ? 'border-indigo-500 bg-indigo-50 ring-1 ring-indigo-500' : 'border-gray-200 bg-white hover:bg-gray-50'"
                     class="flex items-center gap-4 p-4 rounded-xl border cursor-pointer transition-all shadow-sm">
                    <div class="w-5 h-5 rounded-full border-2 flex items-center justify-center transition-colors"
                         :class="method === '{{ $key }}' ? 'border-indigo-500' : 'border-gray-300'">
                        <div class="w-2.5 h-2.5 rounded-full bg-indigo-600" x-show="method === '{{ $key }}'"></div>
                    </div>
                    <span class="font-medium text-gray-800">{{ $label }}</span>
                </div>
            @endforeach
        </div>

        <!-- Submit Button -->
        <button type="submit" 
                :disabled="nominal < 10000"
                :class="nominal < 10000 ? 'bg-gray-200 text-gray-400 cursor-not-allowed' : 'bg-gradient-to-r from-indigo-600 to-purple-600 hover:from-indigo-500 hover:to-purple-500 text-white shadow-lg shadow-indigo-200'"
                class="w-full py-4 rounded-xl font-bold text-lg transition-all duration-200 transform active:scale-95">
            Bayar Sekarang
        </button>
        <p class="text-center text-xs text-gray-500 mt-4" x-show="nominal > 0">
            Total Pembayaran: <strong class="text-gray-800">Rp <span x-text="new Intl.NumberFormat('id-ID').format(nominal)"></span></strong>
        </p>
    </form>
</div>
@endsection