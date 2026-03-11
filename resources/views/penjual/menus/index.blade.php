@extends('penjual.layouts.app')

@section('content')
@php($view = request('view', 'grid'))

<div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 mb-8">
    <div>
        <h2 class="text-2xl font-bold text-slate-900 tracking-tight">Daftar Menu</h2>
        <p class="text-slate-500 text-sm mt-1">Kelola makanan dan minuman di stand Anda.</p>
    </div>
    <div class="flex items-center gap-3 w-full sm:w-auto">
        <div class="inline-flex bg-white border border-gray-200 rounded-xl shadow-sm overflow-hidden">
            <a href="{{ route('penjual.menus.index', ['view' => 'grid']) }}" class="px-4 py-2 text-sm font-medium {{ $view === 'grid' ? 'bg-indigo-50 text-indigo-700' : 'text-slate-500 hover:text-slate-900' }}">Grid</a>
            <a href="{{ route('penjual.menus.index', ['view' => 'table']) }}" class="px-4 py-2 text-sm font-medium {{ $view === 'table' ? 'bg-indigo-50 text-indigo-700' : 'text-slate-500 hover:text-slate-900' }}">Table</a>
        </div>
        <a href="{{ route('penjual.menus.create') }}" class="inline-flex items-center gap-2 bg-indigo-600 hover:bg-indigo-700 text-white px-5 py-2.5 rounded-xl font-medium transition-all shadow-lg shadow-indigo-600/20">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                <path fill-rule="evenodd" d="M10 5a1 1 0 011 1v3h3a1 1 0 110 2h-3v3a1 1 0 11-2 0v-3H6a1 1 0 110-2h3V6a1 1 0 011-1z" clip-rule="evenodd" />
            </svg>
            <span>Tambah Menu</span>
        </a>
    </div>
</div>

@if($menus->isEmpty())
    <div class="text-center py-16 bg-white rounded-2xl border border-dashed border-gray-300 shadow-sm">
        <div class="inline-flex items-center justify-center h-16 w-16 rounded-full bg-gray-100 mb-4">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 text-slate-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" />
            </svg>
        </div>
        <h3 class="text-lg font-semibold text-slate-900 mb-1">Belum ada menu</h3>
        <p class="text-slate-500 mb-6 max-w-sm mx-auto">Mulai tambahkan menu makanan atau minuman untuk pelanggan kantin.</p>
        <a href="{{ route('penjual.menus.create') }}" class="text-indigo-600 hover:text-indigo-700 font-semibold text-sm">Tambah Menu Baru &rarr;</a>
    </div>
@else
    @if($view === 'table')
        <div class="bg-white border border-gray-200 rounded-2xl shadow-sm overflow-hidden">
            <div class="overflow-x-auto">
                <table class="min-w-full text-sm">
                    <thead class="bg-gray-50 text-slate-600 uppercase text-xs">
                        <tr>
                            <th class="px-4 py-3 text-left">Menu</th>
                            <th class="px-4 py-3 text-left">Kategori</th>
                            <th class="px-4 py-3 text-left">Harga</th>
                            <th class="px-4 py-3 text-left">Status</th>
                            <th class="px-4 py-3 text-left">Stok</th>
                            <th class="px-4 py-3 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @foreach($menus as $menu)
                            <tr class="hover:bg-gray-50 transition-colors">
                                <td class="px-4 py-3 flex items-center gap-3">
                                    <div class="h-12 w-12 rounded-lg overflow-hidden bg-gray-100">
                                        @if($menu->image_url)
                                            <img src="{{ $menu->image_url }}" alt="{{ $menu->name }}" class="h-full w-full object-cover">
                                        @endif
                                    </div>
                                    <div>
                                        <div class="font-semibold text-slate-900">{{ $menu->name }}</div>
                                        <div class="text-xs text-slate-500 line-clamp-1 max-w-xs">{{ $menu->description }}</div>
                                    </div>
                                </td>
                                <td class="px-4 py-3 text-slate-700">{{ ucfirst($menu->category->name ?? $menu->type) }}</td>
                                <td class="px-4 py-3 font-semibold text-slate-900">Rp {{ number_format($menu->price, 0, ',', '.') }}</td>
                                <td class="px-4 py-3">
                                    <span class="text-xs font-semibold px-2.5 py-1 rounded-full border {{ $menu->status === 'available' ? 'bg-green-50 text-green-700 border-green-100' : 'bg-red-50 text-red-600 border-red-100' }}">{{ $menu->status === 'available' ? 'Tersedia' : 'Habis' }}</span>
                                </td>
                                <td class="px-4 py-3 text-slate-700">{{ $menu->stock }}</td>
                                <td class="px-4 py-3 text-right">
                                    <div class="inline-flex gap-2">
                                        <a href="{{ route('penjual.menus.show', $menu->id) }}" class="px-3 py-1.5 rounded-lg border border-gray-200 text-slate-700 hover:bg-gray-50">Detail</a>
                                        <a href="{{ route('penjual.menus.edit', $menu->id) }}" class="px-3 py-1.5 rounded-lg bg-indigo-600 text-white hover:bg-indigo-700">Edit</a>
                                        <form action="{{ route('penjual.menus.destroy', $menu->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus menu ini?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="px-3 py-1.5 rounded-lg border border-red-200 text-red-600 hover:bg-red-50">Hapus</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="px-4 py-3 border-t border-gray-100 flex justify-end">
                {{ $menus->withQueryString()->links() }}
            </div>
        </div>
    @else
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
            @foreach($menus as $menu)
                <div class="group bg-white rounded-2xl border border-gray-200 hover:border-indigo-200 overflow-hidden hover:shadow-md transition-all duration-300 flex flex-col h-full">
                    <!-- Image -->
                    <div class="relative w-full aspect-[4/3] bg-gray-100 overflow-hidden">
                        @if($menu->image_url)
                            <img src="{{ $menu->image_url }}" alt="{{ $menu->name }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                        @else
                            <div class="w-full h-full flex items-center justify-center text-slate-400 bg-white">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-12 w-12" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                </svg>
                            </div>
                        @endif
                        <!-- Category Badge -->
                        <div class="absolute top-3 left-3">
                            <span class="px-2.5 py-1 rounded-lg text-xs font-semibold bg-black/60 backdrop-blur-md text-white border border-white/10 uppercase tracking-wide">
                                {{ $menu->category->name ?? $menu->type ?? 'Menu' }}
                            </span>
                        </div>
                    </div>

                    <!-- Content -->
                    <div class="p-5 flex flex-col flex-1">
                        <div class="mb-2">
                            <h3 class="font-bold text-lg text-slate-900 line-clamp-1 group-hover:text-indigo-600 transition-colors">{{ $menu->name }}</h3>
                            <p class="text-slate-500 text-sm line-clamp-2 mt-1">{{ $menu->description }}</p>
                        </div>

                        <div class="mt-auto pt-4 border-t border-gray-100">
                            <div class="flex items-center justify-between mb-4">
                                <span class="text-lg font-bold text-emerald-600">Rp {{ number_format($menu->price, 0, ',', '.') }}</span>
                                <span class="text-xs font-semibold px-2 py-1 rounded {{ $menu->stock > 0 ? 'bg-indigo-50 text-indigo-700 border border-indigo-100' : 'bg-red-50 text-red-600 border-red-100' }}">
                                    Stok: {{ $menu->stock }}
                                </span>
                            </div>

                            <!-- Actions -->
                            <div class="grid grid-cols-3 gap-3">
                                <a href="{{ route('penjual.menus.show', $menu->id) }}" class="flex items-center justify-center gap-2 px-3 py-2 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-700 text-sm font-medium transition-colors text-center w-full">
                                    Detail
                                </a>
                                <a href="{{ route('penjual.menus.edit', $menu->id) }}" class="flex items-center justify-center gap-2 px-3 py-2 rounded-lg bg-slate-900 text-white hover:bg-slate-800 text-sm font-medium transition-colors text-center w-full">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" viewBox="0 0 20 20" fill="currentColor">
                                        <path d="M13.586 3.586a2 2 0 112.828 2.828l-.793.793-2.828-2.828.793-.793zM11.379 5.793L3 14.172V17h2.828l8.38-8.379-2.83-2.828z" />
                                    </svg>
                                    <span>Edit</span>
                                </a>
                                <form action="{{ route('penjual.menus.destroy', $menu->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus menu ini?');" class="w-full">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="w-full flex items-center justify-center gap-2 px-3 py-2 rounded-lg bg-red-50 hover:bg-red-100 text-red-600 text-sm font-semibold transition-colors border border-red-100">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" viewBox="0 0 20 20" fill="currentColor">
                                            <path fill-rule="evenodd" d="M9 2a1 1 0 00-.894.553L7.382 4H4a1 1 0 000 2v10a2 2 0 002 2h8a2 2 0 002-2V6a1 1 0 100-2h-3.382l-.724-1.447A1 1 0 0011 2H9zM7 8a1 1 0 012 0v6a1 1 0 11-2 0V8zm5-1a1 1 0 00-1 1v6a1 1 0 102 0V8a1 1 0 00-1-1z" clip-rule="evenodd" />
                                        </svg>
                                        <span>Hapus</span>
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
        <div class="mt-6">
            {{ $menus->withQueryString()->links() }}
        </div>
    @endif
@endif

@endsection
