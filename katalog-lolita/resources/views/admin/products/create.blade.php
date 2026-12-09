@extends('layouts.panel')

@section('title', 'Tambah Busana Baru')
@section('page_title', 'Tambah Koleksi Busana')
@section('page_subtitle', 'Masukkan data busana baru ke dalam sistem katalog butik')

@section('content')
@php
    $isOwner = auth()->user()->role === 'owner' || (method_exists(auth()->user(), 'isOwner') && auth()->user()->isOwner());
@endphp

<div class="max-w-3xl mx-auto bg-white rounded-2xl border border-stone-200/80 shadow-sm p-8">
    <form action="{{ route('panel.products.store') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
        @csrf

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
            <!-- Kode Produk -->
            <div>
                <label class="block text-xs font-bold uppercase tracking-wider text-stone-600 mb-2">Kode Produk / SKU *</label>
                <input type="text" name="kode_produk" value="{{ old('kode_produk') }}" required
                       class="w-full px-4 py-3 rounded-xl border border-stone-300 text-sm focus:outline-none focus:border-[#6b1d2f]"
                       placeholder="Contoh: PRD005">
                @error('kode_produk') <span class="text-xs text-red-600 mt-1 block">{{ $message }}</span> @enderror
            </div>

            <!-- Kategori -->
            <div>
                <label class="block text-xs font-bold uppercase tracking-wider text-stone-600 mb-2">Kategori Busana *</label>
                <select name="category_id" required class="w-full px-4 py-3 rounded-xl border border-stone-300 text-sm focus:outline-none focus:border-[#6b1d2f]">
                    <option value="">Pilih Kategori</option>
                    @foreach($categories as $cat)
                        <option value="{{ $cat->id }}" {{ old('category_id') == $cat->id ? 'selected' : '' }}>{{ $cat->nama_kategori }}</option>
                    @endforeach
                </select>
                @error('category_id') <span class="text-xs text-red-600 mt-1 block">{{ $message }}</span> @enderror
            </div>
        </div>

        <!-- Nama Busana -->
        <div>
            <label class="block text-xs font-bold uppercase tracking-wider text-stone-600 mb-2">Nama Busana *</label>
            <input type="text" name="nama_busana" value="{{ old('nama_busana') }}" required
                   class="w-full px-4 py-3 rounded-xl border border-stone-300 text-sm focus:outline-none focus:border-[#6b1d2f]"
                   placeholder="Contoh: Baju Adat Ende Bludru Modern">
            @error('nama_busana') <span class="text-xs text-red-600 mt-1 block">{{ $message }}</span> @enderror
        </div>

        <!-- Bagian Harga (Disesuaikan otomatis jika Staff/Owner) -->
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-6 p-4 bg-stone-50 rounded-2xl border border-stone-200">
            <div>
                <label class="block text-xs font-bold uppercase tracking-wider text-stone-600 mb-2">Harga Sewa (Rp)</label>
                <input type="number" name="harga_sewa" value="{{ old('harga_sewa', 0) }}" {{ !$isOwner ? 'readonly' : '' }}
                       class="w-full px-4 py-2.5 rounded-xl border border-stone-300 text-sm bg-white {{ !$isOwner ? 'bg-stone-100 text-stone-500 cursor-not-allowed' : '' }}">
                @if(!$isOwner) <span class="text-[10px] text-amber-700 block mt-1">Staf tidak dapat mengubah harga.</span> @endif
            </div>
            <div>
                <label class="block text-xs font-bold uppercase tracking-wider text-stone-600 mb-2">Harga Retail (Rp)</label>
                <input type="number" name="harga_retail" value="{{ old('harga_retail', 0) }}" {{ !$isOwner ? 'readonly' : '' }}
                       class="w-full px-4 py-2.5 rounded-xl border border-stone-300 text-sm bg-white {{ !$isOwner ? 'bg-stone-100 text-stone-500 cursor-not-allowed' : '' }}">
            </div>
            <div>
                <label class="block text-xs font-bold uppercase tracking-wider text-stone-600 mb-2">Harga Grosir (Rp)</label>
                <input type="number" name="harga_grosir" value="{{ old('harga_grosir', 0) }}" {{ !$isOwner ? 'readonly' : '' }}
                       class="w-full px-4 py-2.5 rounded-xl border border-stone-300 text-sm bg-white {{ !$isOwner ? 'bg-stone-100 text-stone-500 cursor-not-allowed' : '' }}">
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
            <!-- Status Ketersediaan -->
            <div>
                <label class="block text-xs font-bold uppercase tracking-wider text-stone-600 mb-2">Status Ketersediaan *</label>
                <select name="status_ketersediaan" required class="w-full px-4 py-3 rounded-xl border border-stone-300 text-sm focus:outline-none focus:border-[#6b1d2f]">
                    <option value="Tersedia">Tersedia</option>
                    <option value="Sedang Disewa">Sedang Disewa</option>
                    <option value="Habis">Habis</option>
                </select>
            </div>

            <!-- Upload Foto -->
            <div>
                <label class="block text-xs font-bold uppercase tracking-wider text-stone-600 mb-2">Foto Busana</label>
                <input type="file" name="foto" class="w-full text-xs text-stone-500 file:mr-4 file:py-2.5 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-[#6b1d2f]/10 file:text-[#6b1d2f] hover:file:bg-[#6b1d2f]/20">
            </div>
        </div>

        <!-- Deskripsi -->
        <div>
            <label class="block text-xs font-bold uppercase tracking-wider text-stone-600 mb-2">Deskripsi Busana</label>
            <textarea name="deskripsi" rows="3" class="w-full px-4 py-3 rounded-xl border border-stone-300 text-sm focus:outline-none focus:border-[#6b1d2f]" placeholder="Keterangan tambahan busana...">{{ old('deskripsi') }}</textarea>
        </div>

        <!-- Tombol Aksi -->
        <div class="flex items-center justify-end gap-3 pt-4 border-t border-stone-100">
            <a href="{{ route('panel.products.index') }}" class="px-5 py-2.5 bg-stone-100 hover:bg-stone-200 text-stone-700 text-xs font-bold rounded-xl transition">
                Batal
            </a>
            <button type="submit" class="px-6 py-2.5 bg-[#6b1d2f] hover:bg-[#521523] text-white text-xs font-bold rounded-xl transition shadow-sm">
                Simpan Busana Baru
            </button>
        </div>
    </form>
</div>
@endsection