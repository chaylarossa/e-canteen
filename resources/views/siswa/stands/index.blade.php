@extends('siswa.layouts.app')

@section('title', 'Kantin SMKN 40 - Pilih Menu')

@section('content')
<div class="max-w-md md:max-w-4xl lg:max-w-6xl mx-auto px-4 pb-20">

    <!-- 1) HERO BANNER (Kept Dark/Gradient as it's a banner) -->
    <div class="relative w-full aspect-[2/1] md:aspect-[3/1] lg:aspect-[4/1] bg-gray-900 rounded-2xl overflow-hidden shadow-lg mb-6 group">
        <!-- Background Interface -->
        <div class="absolute inset-0 bg-gradient-to-r from-gray-900 to-indigo-900/80"></div>
        <div class="absolute inset-0 opacity-10" style="background-image: radial-gradient(#ffffff 1px, transparent 1px); background-size: 20px 20px;"></div>
        
        <!-- Content -->
        <div class="absolute inset-0 flex flex-col justify-center px-6 md:px-12 z-10">
            <h2 class="text-white text-3xl md:text-4xl lg:text-5xl font-bold leading-tight drop-shadow-md">
                KANTIN <span class="bg-gradient-to-r from-indigo-400 to-purple-400 bg-clip-text text-transparent">SMKN 40</span>
            </h2>
            <p class="text-gray-300 mt-2 text-sm md:text-base max-w-lg">
                Pesan makanan dan minuman favoritmu tanpa antri. Cepat, mudah, dan cashless!
            </p>
            <div class="w-20 h-1 bg-indigo-500 mt-4 rounded-full"></div>
        </div>
    </div>

    <!-- 2) STAND FILTER (Pills) -->
    <div class="mb-8 overflow-x-auto no-scrollbar -mx-4 px-4 md:mx-0 md:px-0">
        <div class="flex gap-3 min-w-max pb-2">
            @foreach($stands as $stand)
                <a href="{{ route('pembeli.stands.index', ['stand' => $stand->id, 'q' => $search]) }}" 
                   class="px-5 py-2 rounded-full text-sm font-medium transition-all duration-200 border border-gray-200 shadow-sm
                   {{ $selectedStandId == $stand->id 
                        ? 'bg-indigo-600 text-white border-indigo-500 shadow-md shadow-indigo-200 transform scale-105' 
                        : 'bg-white text-gray-600 hover:bg-gray-50 hover:text-gray-900' 
                   }}">
                    {{ $stand->name }}
                </a>
            @endforeach
        </div>
    </div>

    <!-- 3) MENU GRID -->
    @if($menus->count() > 0)
        <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4 md:gap-6">
            @foreach($menus as $menu)
                <div class="bg-white rounded-xl overflow-hidden shadow-sm border border-gray-200 group hover:shadow-md transition-all duration-300 hover:-translate-y-1">
                    <!-- Image -->
                    <div class="relative w-full aspect-[4/3] bg-gray-100 overflow-hidden">
                        @if($menu->photo)
                            <img src="{{ asset('storage/' . $menu->photo) }}" alt="{{ $menu->name }}" class="w-full h-full object-cover transform group-hover:scale-110 transition-transform duration-500">
                        @else
                            <div class="w-full h-full flex items-center justify-center text-gray-400 bg-gray-100">
                                <span class="text-xs">No Image</span>
                            </div>
                        @endif

                        <!-- Stand Badge -->
                        <div class="absolute bottom-2 left-2 right-2 flex justify-between items-end">
                            <span class="bg-white/90 backdrop-blur-sm px-2 py-1 rounded-md text-[10px] text-gray-800 font-bold border border-gray-200 shadow-sm">
                                {{ $menu->stand->name ?? 'Stand' }}
                            </span>
                            @if($menu->status !== 'available')
                                <span class="bg-red-500 text-white px-2 py-1 rounded-md text-[10px] font-bold shadow-sm">
                                    HABIS
                                </span>
                            @endif
                        </div>
                    </div>

                    <!-- Content -->
                    <div class="p-4">
                        <h4 class="text-gray-800 font-semibold line-clamp-1 mb-1 group-hover:text-indigo-600 transition-colors" title="{{ $menu->name }}">
                            {{ $menu->name }}
                        </h4>
                        
                        <div class="flex items-center justify-between mt-3">
                            <span class="text-red-600 font-bold text-sm md:text-base">
                                Rp {{ number_format($menu->price, 0, ',', '.') }}
                            </span>
                            
                            @if($menu->status === 'available')
                                <!-- Simple Add Button (Could be form or AJAX) -->
                                <form id="order-form-{{ $menu->id }}" action="{{ route('pembeli.cart.store', $menu->id) }}" method="POST" class="inline">
                                    @csrf
                                    <button type="submit" class="w-8 h-8 rounded-full bg-indigo-50 text-indigo-600 flex items-center justify-center hover:bg-indigo-600 hover:text-white transition-all shadow-sm border border-indigo-100">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                                        </svg>
                                    </button>
                                </form>
                            @else
                                <button disabled class="w-8 h-8 rounded-full bg-gray-100 text-gray-400 flex items-center justify-center cursor-not-allowed border border-gray-200">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                                    </svg>
                                </button>
                            @endif
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @else
        <!-- Empty State -->
        <div class="flex flex-col items-center justify-center py-20 text-center bg-white rounded-2xl border border-dashed border-gray-300">
            <div class="w-20 h-20 bg-gray-100 rounded-full flex items-center justify-center mb-4 text-gray-400">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-10 w-10" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.172 16.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
            </div>
            <h3 class="text-lg font-medium text-gray-900">Menu tidak ditemukan</h3>
            <p class="text-gray-500 text-sm mt-1 mb-4">Coba cari dengan kata kunci lain atau pilih stand lain.</p>
            @if($search || $selectedStandId)
                <a href="{{ route('pembeli.stands.index') }}" class="px-6 py-2 bg-indigo-600 text-white rounded-lg text-sm font-medium hover:bg-indigo-500 transition-colors shadow-lg">
                    Reset Filter
                </a>
            @endif
        </div>
    @endif

</div>
@endsection
