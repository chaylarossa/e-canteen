@extends('penjual.layouts.app')

@section('content')
<div class="max-w-2xl mx-auto">
    <div class="mb-6">
        <a href="{{ route('penjual.menus.index') }}" class="text-slate-500 hover:text-slate-900 flex items-center gap-2 mb-2 transition-colors">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" viewBox="0 0 20 20" fill="currentColor">
                <path fill-rule="evenodd" d="M9.707 14.707a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414l4-4a1 1 0 011.414 1.414L7.414 9H15a1 1 0 110 2H7.414l2.293 2.293a1 1 0 010 1.414z" clip-rule="evenodd" />
            </svg>
            Kembali ke Daftar Menu
        </a>
        <h2 class="text-2xl font-bold text-slate-900 tracking-tight">Tambah Menu Baru</h2>
    </div>

    <div class="bg-white rounded-2xl border border-gray-200 shadow-sm overflow-hidden">
        <div class="p-6 sm:p-8">
            <form action="{{ route('penjual.menus.store') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
                @csrf
                
                <!-- Nama & Harga -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div class="space-y-2">
                        <label for="name" class="block text-sm font-semibold text-slate-700">Nama Menu</label>
                        <input type="text" name="name" id="name" required 
                            class="w-full bg-white border border-gray-300 rounded-xl px-4 py-2.5 text-slate-900 focus:outline-none focus:ring-2 focus:ring-indigo-500/50 focus:border-indigo-500 transition-all placeholder-slate-400"
                            placeholder="Contoh: Nasi Goreng Spesial">
                    </div>
                    
                    <div class="space-y-2">
                        <label for="price" class="block text-sm font-semibold text-slate-700">Harga (Rp)</label>
                        <div class="relative">
                            <span class="absolute left-4 top-2.5 text-slate-500">Rp</span>
                            <input type="number" name="price" id="price" required min="0" step="100"
                                class="w-full bg-white border border-gray-300 rounded-xl pl-10 pr-4 py-2.5 text-slate-900 focus:outline-none focus:ring-2 focus:ring-indigo-500/50 focus:border-indigo-500 transition-all placeholder-slate-400"
                                placeholder="0">
                        </div>
                    </div>
                </div>

                <!-- Kategori & Stok -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div class="space-y-2">
                        <label for="category_id" class="block text-sm font-semibold text-slate-700">Kategori</label>
                        <select name="category_id" id="category_id" required
                            class="w-full bg-white border border-gray-300 rounded-xl px-4 py-2.5 text-slate-900 focus:outline-none focus:ring-2 focus:ring-indigo-500/50 focus:border-indigo-500 transition-all appearance-none cursor-pointer">
                            <option value="" disabled selected>Pilih Kategori</option>
                            @foreach($categories as $category)
                                <option value="{{ $category->id }}" {{ old('category_id') == $category->id ? 'selected' : '' }}>{{ $category->name }}</option>
                            @endforeach
                        </select>
                        @if($categories->isEmpty())
                            <p class="text-xs text-amber-600 mt-1">Anda belum memiliki kategori. Silakan buat kategori terlebih dahulu.</p>
                        @endif
                    </div>

                    <div class="space-y-2">
                        <label for="stock" class="block text-sm font-semibold text-slate-700">Stok Harian</label>
                        <input type="number" name="stock" id="stock" required min="0" value="10"
                            class="w-full bg-white border border-gray-300 rounded-xl px-4 py-2.5 text-slate-900 focus:outline-none focus:ring-2 focus:ring-indigo-500/50 focus:border-indigo-500 transition-all placeholder-slate-400">
                    </div>
                </div>

                <!-- Status -->
                <div class="space-y-2">
                    <label for="status" class="block text-sm font-semibold text-slate-700">Status Ketersediaan</label>
                    <select name="status" id="status" required
                        class="w-full bg-white border border-gray-300 rounded-xl px-4 py-2.5 text-slate-900 focus:outline-none focus:ring-2 focus:ring-indigo-500/50 focus:border-indigo-500 transition-all appearance-none cursor-pointer">
                        <option value="available">Tersedia (Bisa Dipesan)</option>
                        <option value="out_of_stock">Habis / Tidak Menjual Sementara</option>
                    </select>
                </div>

                <!-- Deskripsi -->
                <div class="space-y-2">
                    <label for="description" class="block text-sm font-semibold text-slate-700">Deskripsi (Opsional)</label>
                    <textarea name="description" id="description" rows="3"
                        class="w-full bg-white border border-gray-300 rounded-xl px-4 py-2.5 text-slate-900 focus:outline-none focus:ring-2 focus:ring-indigo-500/50 focus:border-indigo-500 transition-all placeholder-slate-400"
                        placeholder="Jelaskan detail menu..."></textarea>
                </div>

                <!-- Variasi (opsional) -->
                <div class="space-y-3">
                    <div class="flex items-center justify-between">
                        <label class="block text-sm font-semibold text-slate-700">Variasi (opsional)</label>
                        <button type="button" id="addVariation" class="text-sm font-semibold text-indigo-600 hover:text-indigo-700">+ Tambah variasi</button>
                    </div>
                    <div id="variationList" class="space-y-3"></div>
                    <p class="text-xs text-slate-500">Contoh variasi: ukuran (Besar/Kecil) atau topping tambahan.</p>
                </div>

                <!-- Foto Menu -->
                <div class="space-y-2">
                    <label for="image" class="block text-sm font-semibold text-slate-700">Foto Menu (Wajib)</label>
                    <div class="relative border-2 border-dashed border-gray-300 rounded-xl p-8 text-center hover:border-indigo-300 transition-colors bg-gray-50">
                        <input type="file" name="image" id="image" accept="image/*" required class="absolute inset-0 w-full h-full opacity-0 cursor-pointer z-10">
                        <div class="flex flex-col items-center pointer-events-none">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-10 w-10 text-slate-500 mb-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                            </svg>
                            <p class="text-sm text-slate-600 font-semibold">Klik atau drop file gambar di sini</p>
                            <p class="text-xs text-slate-500 mt-1">Format JPG, JPEG, PNG, WEBP (Max 2MB)</p>
                        </div>
                    </div>
                    <div id="imagePreviewWrapper" class="mt-3 hidden">
                        <p class="text-xs text-slate-500 mb-1">Preview:</p>
                        <img id="imagePreview" class="h-32 w-32 object-cover rounded-lg border border-gray-200" alt="Preview">
                    </div>
                </div>

                <!-- Submit Button -->
                <div class="pt-4">
                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                        <button type="submit" name="redirect" value="index" class="w-full bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-3 px-6 rounded-xl shadow-lg shadow-indigo-600/20 hover:shadow-indigo-600/40 transition-all flex items-center justify-center gap-2">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                                <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd" />
                            </svg>
                            Simpan
                        </button>
                        <button type="submit" name="redirect" value="create" class="w-full bg-white border border-gray-300 text-slate-800 font-bold py-3 px-6 rounded-xl hover:border-indigo-200 hover:text-indigo-700 transition-all flex items-center justify-center gap-2">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                                <path fill-rule="evenodd" d="M10 3a1 1 0 011 1v5h5a1 1 0 110 2h-5v5a1 1 0 11-2 0v-5H4a1 1 0 110-2h5V4a1 1 0 011-1z" clip-rule="evenodd" />
                            </svg>
                            Simpan & Tambah Lagi
                        </button>
                        <a href="{{ route('penjual.menus.index') }}" class="w-full flex items-center justify-center gap-2 px-3 py-3 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 text-sm font-semibold transition-colors text-center">
                            Batal
                        </a>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>
<script>
    (function() {
        const imageInput = document.getElementById('image');
        const preview = document.getElementById('imagePreview');
        const previewWrapper = document.getElementById('imagePreviewWrapper');
        const maxSize = 2 * 1024 * 1024;

        imageInput?.addEventListener('change', (e) => {
            const file = e.target.files?.[0];
            if (!file) return;
            if (file.size > maxSize) {
                alert('Ukuran foto maksimal 2MB.');
                imageInput.value = '';
                previewWrapper.classList.add('hidden');
                return;
            }
            const reader = new FileReader();
            reader.onload = function(ev) {
                preview.src = ev.target.result;
                previewWrapper.classList.remove('hidden');
            };
            reader.readAsDataURL(file);
        });

        const variationList = document.getElementById('variationList');
        const addBtn = document.getElementById('addVariation');
        let variationIndex = 0;

        function addVariationRow(data = {}) {
            const row = document.createElement('div');
            row.className = 'grid grid-cols-1 sm:grid-cols-12 gap-3 bg-gray-50 border border-gray-200 rounded-xl p-3 items-center';
            row.innerHTML = `
                <div class="sm:col-span-5">
                    <input type="text" name="variations[${variationIndex}][name]" placeholder="Nama variasi" value="${data.name ?? ''}"
                        class="w-full bg-white border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500/50 focus:border-indigo-500" />
                </div>
                <div class="sm:col-span-3">
                    <input type="number" min="0" step="100" name="variations[${variationIndex}][price]" placeholder="Tambah harga"
                        value="${data.price ?? ''}"
                        class="w-full bg-white border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500/50 focus:border-indigo-500" />
                </div>
                <div class="sm:col-span-3">
                    <input type="text" name="variations[${variationIndex}][note]" placeholder="Catatan"
                        value="${data.note ?? ''}"
                        class="w-full bg-white border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500/50 focus:border-indigo-500" />
                </div>
                <div class="sm:col-span-1 flex justify-end">
                    <button type="button" class="text-red-500 text-sm hover:text-red-600" aria-label="Hapus">&times;</button>
                </div>
            `;
            row.querySelector('button').addEventListener('click', () => row.remove());
            variationList.appendChild(row);
            variationIndex++;
        }

        addBtn?.addEventListener('click', () => addVariationRow());
    })();
</script>
@endsection
