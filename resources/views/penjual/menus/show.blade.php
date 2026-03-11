@extends('penjual.layouts.app')

@section('content')
<div class="flex flex-col lg:flex-row gap-8">
    <div class="lg:w-2/5 bg-white border border-gray-200 rounded-2xl shadow-sm overflow-hidden">
        <div class="relative aspect-[4/3] bg-gray-100">
            @if($menu->image_url)
                <img src="{{ $menu->image_url }}" alt="{{ $menu->name }}" class="w-full h-full object-cover">
            @else
                <div class="w-full h-full flex items-center justify-center text-slate-400">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-12 w-12" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                    </svg>
                </div>
            @endif
        </div>
    </div>

    <div class="flex-1 space-y-6">
        <div class="bg-white border border-gray-200 rounded-2xl shadow-sm p-6">
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-4">
                <div>
                    <h1 class="text-2xl font-bold text-slate-900">{{ $menu->name }}</h1>
                    <p class="text-slate-500 text-sm">Dibuat {{ $menu->created_at?->format('d M Y H:i') }}</p>
                </div>
                <div class="flex items-center gap-2">
                        <span class="px-3 py-1 rounded-full text-xs font-semibold bg-gray-100 text-slate-700 border border-gray-200">{{ ucfirst($menu->category->name ?? $menu->type ?? 'Menu') }}</span>
                    <span class="px-3 py-1 rounded-full text-xs font-semibold border {{ $menu->status === 'available' ? 'bg-green-50 text-green-700 border-green-100' : 'bg-red-50 text-red-600 border-red-100' }}">{{ $menu->status === 'available' ? 'Tersedia' : 'Habis' }}</span>
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mb-4">
                <div>
                    <p class="text-slate-500 text-sm">Harga</p>
                    <p class="text-xl font-bold text-slate-900">Rp {{ number_format($menu->price, 0, ',', '.') }}</p>
                </div>
                <div>
                    <p class="text-slate-500 text-sm">Stok</p>
                    <p class="text-xl font-semibold text-slate-900">{{ $menu->stock }}</p>
                </div>
            </div>

            <div class="space-y-2">
                <p class="text-slate-500 text-sm">Deskripsi</p>
                <p class="text-slate-700 leading-relaxed">{{ $menu->description ?: 'Belum ada deskripsi.' }}</p>
            </div>
        </div>

        <div class="bg-white border border-gray-200 rounded-2xl shadow-sm p-6">
            <div class="flex items-center justify-between mb-3">
                <h2 class="text-lg font-semibold text-slate-900">Variasi (Opsional)</h2>
                @if($menu->variations)
                    <span class="text-xs text-slate-500">{{ count($menu->variations) }} pilihan</span>
                @endif
            </div>
            @if($menu->variations)
                <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                    @foreach($menu->variations as $variation)
                        <div class="border border-gray-200 rounded-xl p-4 bg-gray-50 flex justify-between items-center">
                            <div>
                                <p class="font-semibold text-slate-900">{{ $variation['name'] }}</p>
                                @if(!empty($variation['note']))
                                    <p class="text-xs text-slate-500 mt-1">{{ $variation['note'] }}</p>
                                @endif
                            </div>
                            @if(isset($variation['price']))
                                <p class="text-sm font-semibold text-slate-900">+ Rp {{ number_format($variation['price'], 0, ',', '.') }}</p>
                            @endif
                        </div>
                    @endforeach
                </div>
            @else
                <p class="text-slate-500 text-sm">Belum ada variasi ditambahkan.</p>
            @endif
        </div>

        <div class="flex flex-wrap gap-3">
            <a href="{{ route('penjual.menus.edit', $menu->id) }}" class="px-4 py-2 rounded-lg bg-indigo-600 text-white font-semibold hover:bg-indigo-700">Edit</a>
            <form action="{{ route('penjual.menus.destroy', $menu->id) }}" method="POST" onsubmit="return confirm('Hapus menu ini?');">
                @csrf
                @method('DELETE')
                <button type="submit" class="px-4 py-2 rounded-lg border border-red-200 text-red-600 font-semibold hover:bg-red-50">Hapus</button>
            </form>
            <a href="{{ route('penjual.menus.index') }}" class="px-4 py-2 rounded-lg border border-gray-200 text-slate-700 font-semibold hover:bg-gray-50">Kembali</a>
        </div>
    </div>
</div>
@endsection