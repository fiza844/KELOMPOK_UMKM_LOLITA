@extends('layouts.panel')

@section('title', 'Edit Koleksi Busana')
@section('page_title', 'Edit Koleksi Busana')
@section('page_subtitle', 'Perbarui data busana dalam sistem katalog butik')

@section('content')
@php
    $user = auth()->user();
    $isOwner = $user && (strtolower((string) ($user->role ?? '')) === 'owner' || (method_exists($user, 'isOwner') && $user->isOwner()));

    $rawFoto = $product->foto ?? $product->foto_produk ?? null;
    $isInvalidLocalPath = !$rawFoto
        || str_contains($rawFoto, 'AppData\\Local\\Temp')
        || str_ends_with(strtolower($rawFoto), '.tmp')
        || preg_match('/^[a-zA-Z]:\\\\/', $rawFoto);
    $imgUrl = $isInvalidLocalPath
        ? 'https://placehold.co/200x260?text=Lolita'
        : (\Illuminate\Support\Str::startsWith($rawFoto, ['http://', 'https://'])
            ? $rawFoto
            : asset('storage/' . ltrim(preg_replace('#^(storage/|public/)#', '', $rawFoto), '/')));
@endphp

<div class="max-w-3xl mx-auto bg-white rounded-2xl border border-stone-200/80 shadow-sm p-8">
    @if ($errors->any())
        <div class="mb-6 p-4 rounded-xl bg-red-50 border border-red-200 text-red-700 text-xs space-y-1">
            <p class="font-bold">Lengkapi formnya — periksa kembali isian berikut:</p>
            <ul class="list-disc list-inside">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('panel.products.update', $product->id) }}" method="POST" enctype="multipart/form-data" class="space-y-6">
        @csrf
        @method('PUT')

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
            <!-- Kode Produk -->
            <div>
                <label class="block text-xs font-bold uppercase tracking-wider text-stone-600 mb-2">Kode Produk / SKU *</label>
                <input type="text" name="kode_produk" value="{{ old('kode_produk', $product->kode_produk) }}" required
                       class="w-full px-4 py-3 rounded-xl border border-stone-300 text-sm focus:outline-none focus:border-[#6b1d2f]"
                       placeholder="Contoh: PRD005">
                @error('kode_produk') <span class="text-xs text-red-600 mt-1 block">{{ $message }}</span> @enderror
            </div>

            <!-- Kategori -->
            <div>
                <label class="block text-xs font-bold uppercase tracking-wider text-stone-600 mb-2">Kategori Busana *</label>
                <select id="edit_category_id" name="category_id" required onchange="toggleEditTarifSewa()"
                        class="w-full px-4 py-3 rounded-xl border border-stone-300 text-sm focus:outline-none focus:border-[#6b1d2f]">
                    <option value="">Pilih Kategori</option>
                    @foreach($categories as $cat)
                        <option value="{{ $cat->id }}"
                                data-nama="{{ strtolower($cat->nama_kategori) }}"
                                {{ old('category_id', $product->category_id) == $cat->id ? 'selected' : '' }}>
                            {{ $cat->nama_kategori }}
                        </option>
                    @endforeach
                </select>
                @error('category_id') <span class="text-xs text-red-600 mt-1 block">{{ $message }}</span> @enderror
            </div>
        </div>

        <!-- Nama Busana -->
        <div>
            <label class="block text-xs font-bold uppercase tracking-wider text-stone-600 mb-2">Nama Busana *</label>
            <input type="text" name="nama_busana" value="{{ old('nama_busana', $product->nama_busana) }}" required
                   class="w-full px-4 py-3 rounded-xl border border-stone-300 text-sm focus:outline-none focus:border-[#6b1d2f]"
                   placeholder="Contoh: Baju Adat Ende Bludru Modern">
            @error('nama_busana') <span class="text-xs text-red-600 mt-1 block">{{ $message }}</span> @enderror
        </div>

        <!-- Tarif Sewa (Hanya muncul untuk Sewa Gaun Pengantin & Jas Pengantin) -->
        <div id="edit_tarif_sewa_box" class="hidden p-4 bg-amber-50/70 rounded-2xl border border-amber-200">
            <label class="block text-xs font-bold uppercase tracking-wider text-stone-600 mb-2">Tarif Sewa (Rp) *</label>
            <input type="text" id="edit_tarif_sewa_input" name="tarif_sewa" value="{{ old('tarif_sewa', $product->tarif_sewa) }}" {{ !$isOwner ? 'readonly' : '' }}
                   placeholder="Contoh: 350000-500000"
                   class="w-full px-4 py-2.5 rounded-xl border border-stone-300 text-sm bg-white {{ !$isOwner ? 'bg-stone-100 text-stone-500 cursor-not-allowed' : '' }}">
            @error('tarif_sewa') <span class="text-xs text-red-600 mt-1 block">{{ $message }}</span> @enderror
            @if(!$isOwner) <span class="text-[10px] text-amber-700 block mt-1">Staf tidak dapat mengubah harga.</span> @endif
        </div>

        <!-- Harga Eceran, Harga Grosir & Minimal Grosir -->
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-6 p-4 bg-stone-50 rounded-2xl border border-stone-200">
            <div>
                <label class="block text-xs font-bold uppercase tracking-wider text-stone-600 mb-2">Harga Eceran (Rp) *</label>
                <input type="text" name="harga_eceran" value="{{ old('harga_eceran', $product->harga_eceran) }}" {{ !$isOwner ? 'readonly' : 'required' }}
                       placeholder="Contoh: 140000"
                       class="w-full px-4 py-2.5 rounded-xl border border-stone-300 text-sm bg-white {{ !$isOwner ? 'bg-stone-100 text-stone-500 cursor-not-allowed' : '' }}">
                @error('harga_eceran') <span class="text-xs text-red-600 mt-1 block">{{ $message }}</span> @enderror
                @if(!$isOwner) <span class="text-[10px] text-amber-700 block mt-1">Staf tidak dapat mengubah harga.</span> @endif
            </div>

            <div>
                <label class="block text-xs font-bold uppercase tracking-wider text-stone-600 mb-2">Harga Grosir (Rp) *</label>
                <input type="text" name="harga_grosir" value="{{ old('harga_grosir', $product->harga_grosir) }}" {{ !$isOwner ? 'readonly' : 'required' }}
                       placeholder="Contoh: 110000"
                       class="w-full px-4 py-2.5 rounded-xl border border-stone-300 text-sm bg-white {{ !$isOwner ? 'bg-stone-100 text-stone-500 cursor-not-allowed' : '' }}">
                @error('harga_grosir') <span class="text-xs text-red-600 mt-1 block">{{ $message }}</span> @enderror
            </div>

            <div>
                <label class="block text-xs font-bold uppercase tracking-wider text-stone-600 mb-2">Minimal Grosir *</label>
                <input type="number" name="min_grosir" min="1" value="{{ old('min_grosir', $product->min_grosir) }}" {{ !$isOwner ? 'readonly' : 'required' }}
                       placeholder="Contoh: 5"
                       class="w-full px-4 py-2.5 rounded-xl border border-stone-300 text-sm bg-white {{ !$isOwner ? 'bg-stone-100 text-stone-500 cursor-not-allowed' : '' }}">
                @error('min_grosir') <span class="text-xs text-red-600 mt-1 block">{{ $message }}</span> @enderror
            </div>
        </div>

        <!-- Input Grosir Kemeja -->
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-6 p-4 bg-rose-50/50 rounded-2xl border border-rose-200">
            <div>
                <label class="block text-xs font-bold uppercase tracking-wider text-stone-600 mb-2">Harga Eceran Kemeja (Rp)</label>
                <input type="text" name="harga_retail_kemeja" value="{{ old('harga_retail_kemeja') }}" {{ !$isOwner ? 'readonly' : '' }}
                       placeholder="Contoh: 100000-180000"
                       class="w-full px-4 py-2.5 rounded-xl border border-stone-300 text-sm bg-white {{ !$isOwner ? 'bg-stone-100 text-stone-500 cursor-not-allowed' : '' }}">
                @error('harga_retail_kemeja') <span class="text-xs text-red-600 mt-1 block">{{ $message }}</span> @enderror
            </div>

            <div>
                <label class="block text-xs font-bold uppercase tracking-wider text-stone-600 mb-2">Harga Grosir Kemeja (Rp)</label>
                <input type="text" name="harga_grosir_kemeja" value="{{ old('harga_grosir_kemeja') }}" {{ !$isOwner ? 'readonly' : '' }}
                       placeholder="Contoh: 90000-150000"
                       class="w-full px-4 py-2.5 rounded-xl border border-stone-300 text-sm bg-white {{ !$isOwner ? 'bg-stone-100 text-stone-500 cursor-not-allowed' : '' }}">
                @error('harga_grosir_kemeja') <span class="text-xs text-red-600 mt-1 block">{{ $message }}</span> @enderror
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-6 items-start">
            <!-- Status Ketersediaan -->
            <div>
                <label class="block text-xs font-bold uppercase tracking-wider text-stone-600 mb-2">Status Ketersediaan *</label>
                <select name="status_ketersediaan" required class="w-full px-4 py-3 rounded-xl border border-stone-300 text-sm focus:outline-none focus:border-[#6b1d2f]">
                    <option value="Tersedia" {{ old('status_ketersediaan', $product->status_ketersediaan) == 'Tersedia' ? 'selected' : '' }}>Tersedia</option>
                    <option value="Disewa" {{ old('status_ketersediaan', $product->status_ketersediaan) == 'Disewa' ? 'selected' : '' }}>Disewa</option>
                    <option value="Habis" {{ old('status_ketersediaan', $product->status_ketersediaan) == 'Habis' ? 'selected' : '' }}>Habis</option>
                </select>
                @error('status_ketersediaan') <span class="text-xs text-red-600 mt-1 block">{{ $message }}</span> @enderror
            </div>

            <!-- Upload Foto -->
            <div>
                <label class="block text-xs font-bold uppercase tracking-wider text-stone-600 mb-2">Ganti Foto Busana (Opsional)</label>
                <input type="file" name="foto" accept="image/*"
                       class="w-full text-xs text-stone-500 file:mr-4 file:py-2.5 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-[#6b1d2f]/10 file:text-[#6b1d2f] hover:file:bg-[#6b1d2f]/20">
                @error('foto') <span class="text-xs text-red-600 mt-1 block">{{ $message }}</span> @enderror

                <div class="mt-3 flex items-center gap-3 bg-stone-50 p-2.5 rounded-xl border border-stone-200">
                    <img src="{{ $imgUrl }}" alt="{{ $product->nama_busana }}"
                         onerror="this.onerror=null;this.src='https://placehold.co/200x260?text=Lolita';"
                         class="w-12 h-14 object-cover rounded-lg border border-stone-200 shrink-0">
                    <span class="text-[11px] text-stone-600 break-all">
                        {{ $isInvalidLocalPath ? 'Belum ada foto tersimpan di storage (pilih file baru)' : $rawFoto }}
                    </span>
                </div>
            </div>
        </div>

        <!-- Deskripsi -->
        <div>
            <label class="block text-xs font-bold uppercase tracking-wider text-stone-600 mb-2">Deskripsi Busana *</label>
            <textarea name="deskripsi" rows="3" required
                      class="w-full px-4 py-3 rounded-xl border border-stone-300 text-sm focus:outline-none focus:border-[#6b1d2f]"
                      placeholder="Keterangan tambahan busana...">{{ old('deskripsi', $product->deskripsi) }}</textarea>
            @error('deskripsi') <span class="text-xs text-red-600 mt-1 block">{{ $message }}</span> @enderror
        </div>

        <!-- Tombol Aksi -->
        <div class="flex items-center justify-end gap-3 pt-4 border-t border-stone-100">
            <a href="{{ route('panel.products.index') }}" class="px-5 py-2.5 bg-stone-100 hover:bg-stone-200 text-stone-700 text-xs font-bold rounded-xl transition">
                Batal
            </a>
            <button type="submit" class="px-6 py-2.5 bg-[#6b1d2f] hover:bg-[#521523] text-white text-xs font-bold rounded-xl transition shadow-sm">
                Simpan Perubahan
            </button>
        </div>
    </form>
</div>

<script>
    (function () {
        const isOwner = @json($isOwner);

        function isTarifSewaCategory(selectEl) {
            if (!selectEl) return false;
            const opt = selectEl.options[selectEl.selectedIndex];
            const nama = opt ? (opt.getAttribute('data-nama') || '').toLowerCase() : '';
            return nama.includes('sewa gaun pengantin') || nama.includes('jas pengantin');
        }

        window.toggleEditTarifSewa = function () {
            const selectEl = document.getElementById('edit_category_id');
            const boxEl = document.getElementById('edit_tarif_sewa_box');
            const inputEl = document.getElementById('edit_tarif_sewa_input');
            if (!selectEl || !boxEl || !inputEl) return;

            const show = isTarifSewaCategory(selectEl);
            boxEl.classList.toggle('hidden', !show);

            if (show) {
                inputEl.disabled = false;
                if (isOwner) {
                    inputEl.required = true;
                }
            } else {
                inputEl.required = false;
                inputEl.value = '';
                inputEl.disabled = true;
            }
        };

        document.addEventListener('DOMContentLoaded', toggleEditTarifSewa);
        toggleEditTarifSewa();
    })();
</script>
@endsection