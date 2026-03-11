@extends('penjual.layouts.app')

@section('content')

<div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 mb-8">
    <div>
        <h2 class="text-2xl font-bold text-slate-900 tracking-tight">Daftar Kategori</h2>
        <p class="text-slate-500 text-sm mt-1">Kelola kategori makanan dan minuman di stand Anda.</p>
    </div>
    <div class="flex items-center gap-3 w-full sm:w-auto">
        <a href="{{ route('penjual.categories.create') }}" class="inline-flex items-center gap-2 bg-indigo-600 hover:bg-indigo-700 text-white px-5 py-2.5 rounded-xl font-medium transition-all shadow-lg shadow-indigo-600/20">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                <path fill-rule="evenodd" d="M10 5a1 1 0 011 1v3h3a1 1 0 110 2h-3v3a1 1 0 11-2 0v-3H6a1 1 0 110-2h3V6a1 1 0 011-1z" clip-rule="evenodd" />
            </svg>
            <span>Tambah Kategori</span>
        </a>
    </div>
</div>

@if($categories->isEmpty())
    <div class="text-center py-16 bg-white rounded-2xl border border-dashed border-gray-300 shadow-sm">
        <div class="inline-flex items-center justify-center h-16 w-16 rounded-full bg-gray-100 mb-4">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 text-slate-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z" />
            </svg>
        </div>
        <h3 class="text-lg font-semibold text-slate-900 mb-1">Belum ada kategori</h3>
        <p class="text-slate-500 mb-6 max-w-sm mx-auto">Mulai tambahkan kategori untuk mengelompokkan menu.</p>
        <a href="{{ route('penjual.categories.create') }}" class="text-indigo-600 hover:text-indigo-700 font-semibold text-sm">Tambah Kategori Baru &rarr;</a>
    </div>
@else
    <div class="bg-white border border-gray-200 rounded-2xl shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full text-sm">
                <thead class="bg-gray-50 text-slate-600 uppercase text-xs">
                    <tr>
                        <th class="px-6 py-3 text-left">Nama Kategori</th>
                        <th class="px-6 py-3 text-left">Total Menu</th>
                        <th class="px-6 py-3 text-left">Terakhir Diupdate</th>
                        <th class="px-6 py-3 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @foreach($categories as $category)
                    <tr class="hover:bg-gray-50 transition-colors">
                        <td class="px-6 py-4 font-medium text-slate-900">{{ $category->name }}</td>
                        <td class="px-6 py-4 text-slate-500">
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
                                {{ $category->menus_count }} Item
                            </span>
                        </td>
                        <td class="px-6 py-4 text-slate-500">{{ $category->updated_at->diffForHumans() }}</td>
                        <td class="px-6 py-4 text-right flex justify-end gap-2">
                            <a href="{{ route('penjual.categories.edit', $category->id) }}" class="text-indigo-600 hover:text-indigo-900 font-medium">Edit</a>
                            <form action="{{ route('penjual.categories.destroy', $category->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus kategori ini? Menu terkait tidak akan dihapus tetapi tidak memiliki kategori.');" class="inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-600 hover:text-red-900 font-medium">Hapus</button>
                            </form>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        @if($categories->hasPages())
        <div class="px-6 py-4 border-t border-gray-200 bg-gray-50">
            {{ $categories->links() }}
        </div>
        @endif
    </div>
@endif
@endsection
