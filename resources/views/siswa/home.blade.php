@extends('siswa.layouts.app')

@section('title', 'Kantin Virtual')

@section('content')

<div class="max-w-md md:max-w-4xl lg:max-w-6xl mx-auto px-4 pb-20"> <!-- pt-20 removed (handled by layout) -->

    <!-- 2) HERO BANNER -->
    <div class="relative w-full aspect-[2/1] md:aspect-[3/1] lg:aspect-[4/1] bg-gray-900 rounded-2xl overflow-hidden shadow-lg mb-6 group">
        <!-- Background Interface (Placeholder Gradient) -->
        <div class="absolute inset-0 bg-gradient-to-r from-slate-900 to-slate-800"></div>
        <!-- Image Placeholder (if available use 'photo' but using pattern here) -->
        <div class="absolute inset-0 opacity-30" style="background-image: radial-gradient(#ffffff 1px, transparent 1px); background-size: 20px 20px;"></div>
        
        <!-- Content -->
        <div class="absolute inset-0 flex flex-col justify-center px-6 md:px-12 z-10">
            <h2 class="text-white text-3xl md:text-4xl lg:text-5xl font-bold leading-tight drop-shadow-md">
                KANTIN<br><span class="text-indigo-400">SMKN 40</span>
            </h2>
            <div class="w-16 h-1 bg-indigo-500 mt-3 rounded-full"></div>
        </div>

        <!-- Dots Indicator -->
        <div class="absolute bottom-4 right-4 flex gap-1.5">
            <div class="w-2 h-2 rounded-full bg-white opacity-100"></div>
            <div class="w-2 h-2 rounded-full bg-white opacity-50"></div>
            <div class="w-2 h-2 rounded-full bg-white opacity-50"></div>
        </div>
    </div>


    
            <h3 class="text-xs md:text-sm font-bold text-gray-500 uppercase tracking-wider mb-2">
                STAND
            </h3>
            <div class="flex gap-2 overflow-x-auto pb-2 scrollbar-hide">
                {{-- Static "Semua" Option --}}
                <a href="{{ route('pembeli.home', ['stand' => 'semua', 'q' => request('q')]) }}" 
                   class="px-5 py-2 rounded-full text-sm font-medium transition-all duration-200 border whitespace-nowrap
                   {{ $activeStand === 'semua'
                        ? 'bg-slate-800 text-white border-slate-800 shadow-md transform scale-105' 
                        : 'bg-white text-gray-600 border-gray-200 hover:bg-gray-50' 
                   }}">
                    Semua
                </a>

                {{-- Dynamic Stands --}}
                @foreach($stands as $stand)
                    @php
                        $isActive = ($activeStand == $stand->id);
                    @endphp
                    <a href="{{ route('pembeli.home', ['stand' => $stand->id, 'q' => request('q')]) }}" 
                       class="px-5 py-2 rounded-full text-sm font-medium transition-all duration-200 border whitespace-nowrap
                       {{ $isActive 
                            ? 'bg-slate-800 text-white border-slate-800 shadow-md transform scale-105' 
                            : 'bg-white text-gray-600 border-gray-200 hover:bg-gray-50' 
                       }}">
                        {{ $stand->name }}
                    </a>
                @endforeach
            </div>

    <!-- 4) SECTION TITLE -->
    <div class="flex items-center justify-between mb-4">
        <h3 class="text-lg font-bold text-gray-800 capitalize">
            @if($activeStand === 'semua')
                Semua Menu
            @else
                {{ $stands->find($activeStand)->name ?? 'Menu' }}
            @endif
        </h3>
        @if($search)
            <a href="{{ route('pembeli.home', ['stand' => $activeStand]) }}" class="text-xs text-red-500 hover:text-red-600 flex items-center gap-1">
                Clear Search &times;
            </a>
        @endif
    </div>

    <!-- 5) GRID MENU ITEM -->
    @if($menus->count() > 0)
        <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4 md:gap-6">
            @foreach($menus as $menu)
                <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden hover:shadow-md transition-shadow relative group">
                    <!-- Image -->
                    <div class="aspect-[4/3] bg-gray-200 overflow-hidden relative">
                        @if($menu->photo)
                            <img src="{{ Storage::url($menu->photo) }}" alt="{{ $menu->name }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
                        @else
                            <div class="w-full h-full flex items-center justify-center bg-gray-100 text-gray-400">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                </svg>
                            </div>
                        @endif
                        
                        <!-- Out of Stock Overlay -->
                        @if($menu->status === 'habis')
                            <div class="absolute inset-0 bg-black/50 flex items-center justify-center">
                                <span class="bg-red-600 text-white text-[10px] uppercase font-bold px-2 py-1 rounded tracking-wider">Habis</span>
                            </div>
                        @else
                            <!-- Stand Badge -->
                            <div class="absolute bottom-1 left-1 bg-black/60 backdrop-blur-sm px-2 py-0.5 rounded text-[9px] md:text-[10px] text-white font-medium">
                                {{ $menu->stand->name ?? 'Stand' }}
                            </div>
                        @endif
                    </div>

                    <!-- Content -->
                    <div class="p-3">
                        <h4 class="text-sm md:text-base font-semibold text-gray-800 line-clamp-1 mb-1" title="{{ $menu->name }}">{{ $menu->name }}</h4>
                        
                        <div class="flex items-center justify-between">
                            <span class="text-red-600 font-bold text-sm md:text-base">
                                Rp {{ number_format($menu->price, 0, ',', '.') }}
                            </span>
                            
                            @if($menu->status === 'available')
                                <form action="{{ route('pembeli.cart.store', $menu->id) }}" method="POST">
                                    @csrf
                                    <button type="submit" class="w-6 h-6 md:w-8 md:h-8 rounded-full bg-indigo-50 text-indigo-600 flex items-center justify-center hover:bg-indigo-600 hover:text-white transition-colors">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 md:h-5 md:w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z" />
                                        </svg>
                                    </button>
                                </form>
                            @endif
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="mt-6">
            {{ $menus->links('pagination::tailwind') }}
        </div>
    @else
        <!-- Empty State -->
        <div class="flex flex-col items-center justify-center py-12 text-center">
            <div class="w-20 h-20 bg-gray-100 rounded-full flex items-center justify-center mb-4 text-gray-300">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-10 w-10" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.172 16.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
            </div>
            <h3 class="text-lg font-medium text-gray-900">Menu tidak ditemukan</h3>
            <p class="text-gray-500 text-sm mt-1 mb-4">Coba cari dengan kata kunci lain atau ganti stand.</p>
            @if($search || $activeStand !== 'semua')
                <a href="{{ route('pembeli.home') }}" class="px-4 py-2 bg-indigo-600 text-white rounded-lg text-sm font-medium hover:bg-indigo-700 transition-colors shadow-sm shadow-indigo-200">
                    Reset Filter
                </a>
            @endif
        </div>
    @endif

</div>
@endsection
