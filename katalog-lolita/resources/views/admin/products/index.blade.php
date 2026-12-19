@extends('layouts.panel')

@section('title', 'Katalog Busana Butik — Butik Lolita Ende')
@section('header_title', 'Katalog Busana Butik')
@section('header_subtitle', 'Sistem Informasi Manajemen & Katalog Busana Butik Lolita Ende')

@section('content')
<div class="space-y-6">

    @if(session('success'))
        <div class="bg-emerald-50 border border-emerald-200 text-emerald-800 rounded-2xl px-5 py-3.5 text-xs font-semibold">
            ✅ {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div class="bg-red-50 border border-red-200 text-red-700 rounded-2xl p-4 text-xs space-y-1">
            <p class="font-bold">Lengkapi formnya — terjadi kesalahan saat menyimpan data:</p>
            <ul class="list-disc list-inside">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="bg-white rounded-3xl border border-[#E8DEC8] shadow-sm overflow-hidden">
        <div class="p-6 border-b border-[#F0E8D8] flex flex-wrap items-center justify-between gap-4">
            <div>
                <h2 class="font-serif text-lg font-bold text-[#231F20]">Daftar Seluruh Koleksi Busana</h2>
                <p class="text-xs text-stone-500">Total {{ ($products ?? collect())->count() }} busana terdaftar dalam sistem katalog</p>
            </div>

            <button type="button" id="btnOpenAddBusana" onclick="openLolitaAddPopup()"
                    class="bg-[#6B1D24] hover:bg-[#471015] text-[#FBF8F3] px-5 py-2.5 rounded-2xl text-xs font-bold transition shadow-md cursor-pointer">
                + Tambah Busana Baru
            </button>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-xs">
                <thead>
                    <tr class="bg-[#FBF8F3] border-b border-[#E8DEC8] text-[#6B1D24] uppercase tracking-wider text-[11px]">
                        <th class="py-4 px-5">No</th>
                        <th class="py-4 px-5">Kode Produk</th>
                        <th class="py-4 px-5">Foto</th>
                        <th class="py-4 px-5">Nama Busana</th>
                        <th class="py-4 px-5">Kategori</th>
                        <th class="py-4 px-5">Harga Eceran</th>
                        <th class="py-4 px-5">Harga Grosir</th>
                        <th class="py-4 px-5">Min Grosir</th>
                        <th class="py-4 px-5">Tarif Sewa</th>
                        <th class="py-4 px-5">Status Ketersediaan</th>
                        <th class="py-4 px-5">Deskripsi</th>
                        <th class="py-4 px-5 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#F0E8D8]">
                    @forelse(($products ?? collect()) as $idx => $product)
                        @php
                            $rawFoto = $product->foto ?? $product->foto_produk ?? null;
                            $normalizedFoto = $rawFoto ? str_replace('\\', '/', trim((string) $rawFoto)) : '';
                            $isInvalidLocalPath = $normalizedFoto === ''
                                || str_contains(strtolower($normalizedFoto), 'appdata/local/temp')
                                || str_contains(strtolower($normalizedFoto), '/temp/')
                                || str_ends_with(strtolower($normalizedFoto), '.tmp')
                                || preg_match('/^[a-zA-Z]:\//', $normalizedFoto);

                            $cleanFotoPath = ltrim(preg_replace('#^(storage/|public/)#', '', $normalizedFoto), '/');
                            $hasDiskPhoto = !$isInvalidLocalPath
                                && (\Illuminate\Support\Str::startsWith($cleanFotoPath, ['http://', 'https://'])
                                    || \Illuminate\Support\Facades\Storage::disk('public')->exists($cleanFotoPath));

                            $imgUrl = !$hasDiskPhoto
                                ? 'https://placehold.co/200x260?text=Lolita'
                                : (\Illuminate\Support\Str::startsWith($cleanFotoPath, ['http://', 'https://'])
                                    ? $cleanFotoPath
                                    : asset('storage/' . $cleanFotoPath));

                            $formatRupiahCell = function ($val) {
                                if ($val === null || $val === '') {
                                    return '-';
                                }
                                $str = trim((string) $val);
                                if ($str === '' || $str === '-') {
                                    return '-';
                                }
                                if (preg_match('/^\d+$/', $str)) {
                                    return 'Rp ' . number_format((int) $str, 0, ',', '.');
                                }
                                $digits = preg_replace('/[^0-9]/', '', $str);
                                if ($digits === '') {
                                    return $str;
                                }
                                return 'Rp ' . number_format((int) $digits, 0, ',', '.');
                            };

                            $formatAngkaCell = function ($val) {
                                if ($val === null || $val === '') {
                                    return '-';
                                }
                                $str = trim((string) $val);
                                if ($str === '' || $str === '-') {
                                    return '-';
                                }
                                $digits = preg_replace('/[^0-9]/', '', $str);
                                if ($digits === '') {
                                    return '-';
                                }
                                return number_format((int) $digits, 0, ',', '.');
                            };

                            $status = $product->status_ketersediaan ?? '-';
                            $statusBadge = match ($status) {
                                'Tersedia' => 'bg-emerald-100 text-emerald-800',
                                'Disewa' => 'bg-amber-100 text-amber-800',
                                'Habis' => 'bg-rose-100 text-rose-800',
                                default => 'bg-stone-100 text-stone-700',
                            };
                        @endphp
                        <tr class="hover:bg-[#FBF8F3]/70 transition">
                            <td class="py-4 px-5">{{ $idx + 1 }}</td>
                            <td class="py-4 px-5 font-semibold text-stone-700">{{ $product->kode_produk ?? '-' }}</td>
                            <td class="py-4 px-5">
                                <img src="{{ $imgUrl }}" alt="{{ $product->nama_busana }}"
                                     onerror="this.onerror=null;this.src='https://placehold.co/200x260?text=Lolita';"
                                     class="w-12 h-14 object-cover rounded-xl border border-[#E8DEC8] bg-[#FBF8F3] shrink-0">
                            </td>
                            <td class="py-4 px-5 font-bold text-[#231F20]">{{ $product->nama_busana ?? '-' }}</td>
                            <td class="py-4 px-5">{{ optional($product->category)->nama_kategori ?? '-' }}</td>
                            <td class="py-4 px-5 whitespace-nowrap">{{ $formatRupiahCell($product->harga_eceran) }}</td>
                            <td class="py-4 px-5 whitespace-nowrap">{{ $formatRupiahCell($product->harga_grosir) }}</td>
                            <td class="py-4 px-5 whitespace-nowrap">{{ $formatAngkaCell($product->min_grosir) }}</td>
                            <td class="py-4 px-5 whitespace-nowrap">{{ $formatRupiahCell($product->tarif_sewa) }}</td>
                            <td class="py-4 px-5 whitespace-nowrap">
                                <span class="px-2.5 py-1 rounded-full text-[10px] font-bold {{ $statusBadge }}">
                                    {{ $status }}
                                </span>
                            </td>
                            <td class="py-4 px-5 max-w-xs text-stone-600">
                                {{ !empty($product->deskripsi) ? $product->deskripsi : '-' }}
                            </td>
                            <td class="py-4 px-5 text-right">
                                <div class="inline-flex items-center gap-2">
                                    <button type="button"
                                            data-id="{{ $product->id }}"
                                            data-kode="{{ $product->kode_produk }}"
                                            data-category-id="{{ $product->category_id }}"
                                            data-nama="{{ $product->nama_busana }}"
                                            data-sewa="{{ $product->tarif_sewa }}"
                                            data-eceran="{{ $product->harga_eceran }}"
                                            data-grosir="{{ $product->harga_grosir }}"
                                            data-min-grosir="{{ $product->min_grosir }}"
                                            data-status="{{ $product->status_ketersediaan }}"
                                            data-deskripsi="{{ $product->deskripsi }}"
                                            data-foto-label="{{ !$hasDiskPhoto ? 'Belum ada foto tersimpan di storage (pilih file baru)' : $cleanFotoPath }}"
                                            data-image="{{ $imgUrl }}"
                                            onclick="openLolitaEditPopupFromButton(this)"
                                            class="px-3.5 py-1.5 rounded-xl bg-white hover:bg-[#6B1D24] text-[#231F20] hover:text-white border border-stone-200 font-bold text-xs transition cursor-pointer">
                                        Edit
                                    </button>

                                    <form action="{{ route('panel.products.destroy', $product->id) }}" method="POST"
                                          onsubmit="return confirm('Yakin ingin menghapus busana ini?')" class="inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                                class="px-3.5 py-1.5 rounded-xl bg-rose-50 hover:bg-red-600 text-red-700 hover:text-white border border-rose-200 font-bold text-xs transition cursor-pointer">
                                            Hapus
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="12" class="py-12 text-center text-stone-500">Belum ada koleksi busana.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>

<!-- ========================================================================= -->
<!-- POPUP TAMBAH BUSANA (MEMBLOKIR LATAR BELAKANG) -->
<!-- ========================================================================= -->
<div id="lolitaAddOverlay"
     style="display: none; position: fixed; inset: 0; z-index: 9999; background-color: rgba(20, 14, 15, 0.82); backdrop-filter: blur(5px); overflow-y: auto; padding: 1.5rem;">
    <div class="min-h-full flex items-center justify-center">
        <div class="bg-white rounded-3xl border border-[#E8DEC8] p-6 sm:p-8 max-w-2xl w-full shadow-2xl space-y-5 my-auto"
             onclick="event.stopPropagation()">
            <div class="flex justify-between items-center border-b border-[#E8DEC8] pb-4">
                <div>
                    <span class="text-[10px] font-bold uppercase tracking-wider bg-[#F3E5D0] text-[#6B1D24] px-2.5 py-1 rounded-full">Popup Tambah</span>
                    <h2 class="font-serif text-xl font-bold text-[#6B1D24] mt-1">Tambah Busana Baru</h2>
                </div>
                <button type="button" onclick="closeLolitaAddPopup()"
                        class="w-10 h-10 rounded-full bg-[#FBF8F3] hover:bg-[#6B1D24] text-[#6B1D24] hover:text-white border border-[#DEC9AC] font-bold text-2xl flex items-center justify-center transition cursor-pointer">
                    &times;
                </button>
            </div>

            <form action="{{ route('panel.products.store') }}" method="POST" enctype="multipart/form-data" class="space-y-4 text-xs">
                @csrf

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block font-bold text-stone-800 mb-1.5">Kode Produk / SKU *</label>
                        <input type="text" name="kode_produk" value="{{ old('kode_produk') }}" required placeholder="Contoh: PRD001"
                               class="w-full px-4 py-2.5 rounded-xl border border-[#DEC9AC] bg-[#FBF8F3] focus:outline-none focus:border-[#6B1D24] text-sm">
                    </div>
                    <div>
                        <label class="block font-bold text-stone-800 mb-1.5">Kategori Busana *</label>
                        <select id="lolita_add_category" name="category_id" required onchange="syncLolitaPopupPricing('add')"
                                class="w-full px-4 py-2.5 rounded-xl border border-[#DEC9AC] bg-[#FBF8F3] focus:outline-none focus:border-[#6B1D24] text-sm">
                            <option value="">-- Pilih Kategori --</option>
                            @foreach(($categories ?? collect()) as $cat)
                                <option value="{{ $cat->id }}" data-nama="{{ strtolower($cat->nama_kategori) }}" {{ old('category_id') == $cat->id ? 'selected' : '' }}>
                                    {{ $cat->nama_kategori }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div>
                    <label class="block font-bold text-stone-800 mb-1.5">Nama Busana *</label>
                    <input type="text" name="nama_busana" value="{{ old('nama_busana') }}" required placeholder="Contoh: Baju Ende Bludru Modifikasi Bordir Tenun"
                           class="w-full px-4 py-2.5 rounded-xl border border-[#DEC9AC] bg-[#FBF8F3] focus:outline-none focus:border-[#6B1D24] text-sm">
                </div>

                <div id="lolita_add_ende_box" class="hidden bg-rose-50/70 border border-rose-200 rounded-2xl p-4 space-y-3">
                    <div class="font-bold text-[#6B1D24] uppercase tracking-wider text-[11px]">✨ Harga Kemeja Set Couple Baju Ende</div>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <div>
                            <label class="block font-bold text-stone-700 mb-1">Harga Eceran Kemeja (Rp)</label>
                            <input type="text" name="harga_retail_kemeja" value="{{ old('harga_retail_kemeja') }}" placeholder="Contoh: 100.000 atau -"
                                   class="w-full px-3 py-2 rounded-xl border border-stone-300 bg-white text-sm">
                        </div>
                        <div>
                            <label class="block font-bold text-stone-700 mb-1">Harga Grosir Kemeja (Rp)</label>
                            <input type="text" name="harga_grosir_kemeja" value="{{ old('harga_grosir_kemeja') }}" placeholder="Contoh: 90.000 atau -"
                                   class="w-full px-3 py-2 rounded-xl border border-stone-300 bg-white text-sm">
                        </div>
                    </div>
                </div>

                <div id="lolita_add_rental_box" class="hidden bg-amber-50/70 border border-amber-200 rounded-2xl p-4 space-y-3">
                    <div class="font-bold text-[#6B1D24] uppercase tracking-wider text-[11px]">👗 Tarif Sewa Busana</div>
                    <div>
                        <label class="block font-bold text-stone-700 mb-1">Tarif Sewa (Rp)</label>
                        <input type="text" name="tarif_sewa" value="{{ old('tarif_sewa') }}" placeholder="Contoh: 350.000 atau -"
                               class="w-full px-3 py-2 rounded-xl border border-stone-300 bg-white text-sm">
                    </div>
                </div>

                <div id="lolita_add_retail_box" class="bg-[#FBF8F3] border border-[#E8DEC8] rounded-2xl p-4 space-y-3">
                    <div class="font-bold text-stone-700 uppercase tracking-wider text-[11px]">Harga Eceran, Harga Grosir & Minimal Grosir</div>
                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                        <div>
                            <label class="block font-bold text-stone-700 mb-1">Harga Eceran (Rp)</label>
                            <input type="text" name="harga_eceran" value="{{ old('harga_eceran') }}" placeholder="Contoh: 140.000 atau -"
                                   class="w-full px-3 py-2 rounded-xl border border-stone-300 bg-white text-sm">
                        </div>
                        <div>
                            <label class="block font-bold text-stone-700 mb-1">Harga Grosir (Rp)</label>
                            <input type="text" name="harga_grosir" value="{{ old('harga_grosir') }}" placeholder="Contoh: 110.000 atau -"
                                   class="w-full px-3 py-2 rounded-xl border border-stone-300 bg-white text-sm">
                        </div>
                        <div>
                            <label class="block font-bold text-stone-700 mb-1">Minimal Grosir</label>
                            <input type="text" name="min_grosir" value="{{ old('min_grosir') }}" placeholder="Contoh: 5 atau -"
                                   class="w-full px-3 py-2 rounded-xl border border-stone-300 bg-white text-sm">
                        </div>
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block font-bold text-stone-800 mb-1.5">Status Ketersediaan *</label>
                        <select name="status_ketersediaan" required
                                class="w-full px-4 py-2.5 rounded-xl border border-[#DEC9AC] bg-[#FBF8F3] text-sm">
                            <option value="Tersedia" {{ old('status_ketersediaan') == 'Tersedia' ? 'selected' : '' }}>Tersedia</option>
                            <option value="Disewa" {{ old('status_ketersediaan') == 'Disewa' ? 'selected' : '' }}>Disewa</option>
                            <option value="Habis" {{ old('status_ketersediaan') == 'Habis' ? 'selected' : '' }}>Habis</option>
                        </select>
                    </div>
                    <div>
                        <label class="block font-bold text-stone-800 mb-1.5">Foto Busana *</label>
                        <input type="file" name="foto" accept="image/*" required
                               class="w-full px-3 py-2 rounded-xl border border-[#DEC9AC] bg-[#FBF8F3] text-xs file:mr-2 file:py-1 file:px-2.5 file:rounded-lg file:border-0 file:font-bold file:bg-[#6B1D24] file:text-white">
                    </div>
                </div>

                <div>
                    <label class="block font-bold text-stone-800 mb-1.5">Deskripsi Busana</label>
                    <textarea name="deskripsi" rows="3" placeholder="Detail bahan, ukuran, atau keterangan..."
                              class="w-full px-4 py-2.5 rounded-xl border border-[#DEC9AC] bg-[#FBF8F3] text-sm">{{ old('deskripsi') }}</textarea>
                </div>

                <div class="pt-3 border-t border-[#E8DEC8] flex justify-end gap-3">
                    <button type="button" onclick="closeLolitaAddPopup()"
                            class="px-5 py-2.5 rounded-xl border border-[#DEC9AC] bg-[#FBF8F3] text-[#6B1D24] font-bold uppercase cursor-pointer">
                        Batal
                    </button>
                    <button type="submit"
                            class="bg-[#6B1D24] hover:bg-[#471015] text-[#FBF8F3] px-6 py-2.5 rounded-xl font-bold uppercase tracking-wider shadow-md cursor-pointer">
                        Simpan Busana
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- ========================================================================= -->
<!-- POPUP EDIT BUSANA (MEMBLOKIR LATAR BELAKANG) -->
<!-- ========================================================================= -->
<div id="lolitaEditOverlay"
     style="display: none; position: fixed; inset: 0; z-index: 9999; background-color: rgba(20, 14, 15, 0.82); backdrop-filter: blur(5px); overflow-y: auto; padding: 1.5rem;">
    <div class="min-h-full flex items-center justify-center">
        <div class="bg-white rounded-3xl border border-[#E8DEC8] p-6 sm:p-8 max-w-2xl w-full shadow-2xl space-y-5 my-auto"
             onclick="event.stopPropagation()">
            <div class="flex justify-between items-center border-b border-[#E8DEC8] pb-4">
                <div>
                    <span class="text-[10px] font-bold uppercase tracking-wider bg-[#F3E5D0] text-[#6B1D24] px-2.5 py-1 rounded-full">Popup Edit</span>
                    <h2 class="font-serif text-xl font-bold text-[#6B1D24] mt-1">Edit Koleksi Busana</h2>
                </div>
                <button type="button" onclick="closeLolitaEditPopup()"
                        class="w-10 h-10 rounded-full bg-[#FBF8F3] hover:bg-[#6B1D24] text-[#6B1D24] hover:text-white border border-[#DEC9AC] font-bold text-2xl flex items-center justify-center transition cursor-pointer">
                    &times;
                </button>
            </div>

            <form id="lolitaEditForm" action="" method="POST" enctype="multipart/form-data" class="space-y-4 text-xs">
                @csrf
                @method('PUT')

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block font-bold text-stone-800 mb-1.5">Kode Produk / SKU *</label>
                        <input type="text" id="lolita_edit_kode" name="kode_produk" required
                               class="w-full px-4 py-2.5 rounded-xl border border-[#DEC9AC] bg-[#FBF8F3] focus:outline-none focus:border-[#6B1D24] text-sm">
                    </div>
                    <div>
                        <label class="block font-bold text-stone-800 mb-1.5">Kategori Busana *</label>
                        <select id="lolita_edit_category" name="category_id" required onchange="syncLolitaPopupPricing('edit')"
                                class="w-full px-4 py-2.5 rounded-xl border border-[#DEC9AC] bg-[#FBF8F3] focus:outline-none focus:border-[#6B1D24] text-sm">
                            <option value="">-- Pilih Kategori --</option>
                            @foreach(($categories ?? collect()) as $cat)
                                <option value="{{ $cat->id }}" data-nama="{{ strtolower($cat->nama_kategori) }}">{{ $cat->nama_kategori }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div>
                    <label class="block font-bold text-stone-800 mb-1.5">Nama Busana *</label>
                    <input type="text" id="lolita_edit_nama" name="nama_busana" required
                           class="w-full px-4 py-2.5 rounded-xl border border-[#DEC9AC] bg-[#FBF8F3] focus:outline-none focus:border-[#6B1D24] text-sm">
                </div>

                <div id="lolita_edit_ende_box" class="hidden bg-rose-50/70 border border-rose-200 rounded-2xl p-4 space-y-3">
                    <div class="font-bold text-[#6B1D24] uppercase tracking-wider text-[11px]">✨ Harga Kemeja Set Couple Baju Ende</div>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <div>
                            <label class="block font-bold text-stone-700 mb-1">Harga Eceran Kemeja (Rp)</label>
                            <input type="text" id="lolita_edit_retail_kemeja" name="harga_retail_kemeja" placeholder="Contoh: 100.000 atau -"
                                   class="w-full px-3 py-2 rounded-xl border border-stone-300 bg-white text-sm">
                        </div>
                        <div>
                            <label class="block font-bold text-stone-700 mb-1">Harga Grosir Kemeja (Rp)</label>
                            <input type="text" id="lolita_edit_grosir_kemeja" name="harga_grosir_kemeja" placeholder="Contoh: 90.000 atau -"
                                   class="w-full px-3 py-2 rounded-xl border border-stone-300 bg-white text-sm">
                        </div>
                    </div>
                </div>

                <div id="lolita_edit_rental_box" class="hidden bg-amber-50/70 border border-amber-200 rounded-2xl p-4 space-y-3">
                    <div class="font-bold text-[#6B1D24] uppercase tracking-wider text-[11px]">👗 Tarif Sewa Busana</div>
                    <div>
                        <label class="block font-bold text-stone-700 mb-1">Tarif Sewa (Rp)</label>
                        <input type="text" id="lolita_edit_sewa" name="tarif_sewa" placeholder="Contoh: 350.000 atau -"
                               class="w-full px-3 py-2 rounded-xl border border-stone-300 bg-white text-sm">
                    </div>
                </div>

                <div id="lolita_edit_retail_box" class="bg-[#FBF8F3] border border-[#E8DEC8] rounded-2xl p-4 space-y-3">
                    <div class="font-bold text-stone-700 uppercase tracking-wider text-[11px]">Harga Eceran, Harga Grosir & Minimal Grosir</div>
                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                        <div>
                            <label class="block font-bold text-stone-700 mb-1">Harga Eceran (Rp)</label>
                            <input type="text" id="lolita_edit_eceran" name="harga_eceran" placeholder="Contoh: 140.000 atau -"
                                   class="w-full px-3 py-2 rounded-xl border border-stone-300 bg-white text-sm">
                        </div>
                        <div>
                            <label class="block font-bold text-stone-700 mb-1">Harga Grosir (Rp)</label>
                            <input type="text" id="lolita_edit_grosir" name="harga_grosir" placeholder="Contoh: 110.000 atau -"
                                   class="w-full px-3 py-2 rounded-xl border border-stone-300 bg-white text-sm">
                        </div>
                        <div>
                            <label class="block font-bold text-stone-700 mb-1">Minimal Grosir</label>
                            <input type="text" id="lolita_edit_min_grosir" name="min_grosir" placeholder="Contoh: 5 atau -"
                                   class="w-full px-3 py-2 rounded-xl border border-stone-300 bg-white text-sm">
                        </div>
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 items-start">
                    <div>
                        <label class="block font-bold text-stone-800 mb-1.5">Status Ketersediaan *</label>
                        <select id="lolita_edit_status" name="status_ketersediaan" required
                                class="w-full px-4 py-2.5 rounded-xl border border-[#DEC9AC] bg-[#FBF8F3] text-sm">
                            <option value="Tersedia">Tersedia</option>
                            <option value="Disewa">Disewa</option>
                            <option value="Habis">Habis</option>
                        </select>
                    </div>
                    <div>
                        <label class="block font-bold text-stone-800 mb-1.5">Ganti Foto Busana (Opsional)</label>
                        <input type="file" name="foto" accept="image/*"
                               class="w-full px-3 py-2 rounded-xl border border-[#DEC9AC] bg-[#FBF8F3] text-xs file:mr-2 file:py-1 file:px-2.5 file:rounded-lg file:border-0 file:font-bold file:bg-[#6B1D24] file:text-white">
                        <div class="mt-2 flex items-center gap-2.5 bg-[#FBF8F3] p-2 rounded-xl border border-[#E8DEC8]">
                            <img id="lolita_edit_preview" src="" alt="Preview Foto"
                                 onerror="this.onerror=null;this.src='https://placehold.co/200x260?text=Lolita';"
                                 class="w-12 h-14 object-cover rounded-lg border border-[#E8DEC8] shrink-0">
                            <span id="lolita_edit_foto_label" class="text-[11px] text-stone-600 break-all">Foto saat ini</span>
                        </div>
                    </div>
                </div>

                <div>
                    <label class="block font-bold text-stone-800 mb-1.5">Deskripsi Busana</label>
                    <textarea id="lolita_edit_deskripsi" name="deskripsi" rows="3" placeholder="Detail bahan, ukuran, atau keterangan..."
                              class="w-full px-4 py-2.5 rounded-xl border border-[#DEC9AC] bg-[#FBF8F3] text-sm"></textarea>
                </div>

                <div class="pt-3 border-t border-[#E8DEC8] flex justify-end gap-3">
                    <button type="button" onclick="closeLolitaEditPopup()"
                            class="px-5 py-2.5 rounded-xl border border-[#DEC9AC] bg-[#FBF8F3] text-[#6B1D24] font-bold uppercase cursor-pointer">
                        Batal
                    </button>
                    <button type="submit"
                            class="bg-[#6B1D24] hover:bg-[#471015] text-[#FBF8F3] px-6 py-2.5 rounded-xl font-bold uppercase tracking-wider shadow-md cursor-pointer">
                        Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    (function () {
        const updateUrlTemplate = "{{ route('panel.products.update', ['product' => '__ID__']) }}";

        function lockBackgroundScroll() {
            document.documentElement.style.overflow = 'hidden';
            document.body.style.overflow = 'hidden';
        }

        function unlockBackgroundScrollIfNoPopup() {
            const addOpen = document.getElementById('lolitaAddOverlay')?.style.display === 'block';
            const editOpen = document.getElementById('lolitaEditOverlay')?.style.display === 'block';
            if (!addOpen && !editOpen) {
                document.documentElement.style.overflow = '';
                document.body.style.overflow = '';
            }
        }

        window.syncLolitaPopupPricing = function (prefix) {
            const select = document.getElementById(`lolita_${prefix}_category`);
            if (!select) return;

            const catId = parseInt(select.value || '0', 10);
            const opt = select.options[select.selectedIndex];
            const catName = opt ? (opt.getAttribute('data-nama') || '') : '';

            const isBajuEnde = catId === 1 || catName.includes('baju ende');
            const isSewaOnly = [2, 3].includes(catId) || catName.includes('gaun pengantin') || catName.includes('jas pengantin');
            const isSewaJual = [12, 13].includes(catId) || catName.includes('sewa dan jual');

            document.getElementById(`lolita_${prefix}_ende_box`).classList.toggle('hidden', !isBajuEnde);
            document.getElementById(`lolita_${prefix}_rental_box`).classList.toggle('hidden', !(isSewaOnly || isSewaJual));
            document.getElementById(`lolita_${prefix}_retail_box`).classList.toggle('hidden', isSewaOnly);
        };

        window.openLolitaAddPopup = function () {
            const overlay = document.getElementById('lolitaAddOverlay');
            if (!overlay) return;
            syncLolitaPopupPricing('add');
            overlay.style.display = 'block';
            lockBackgroundScroll();
        };

        window.closeLolitaAddPopup = function () {
            const overlay = document.getElementById('lolitaAddOverlay');
            if (!overlay) return;
            overlay.style.display = 'none';
            unlockBackgroundScrollIfNoPopup();
        };

        window.openLolitaEditPopupFromButton = function (btn) {
            const overlay = document.getElementById('lolitaEditOverlay');
            const form = document.getElementById('lolitaEditForm');
            if (!overlay || !form) return;

            form.action = updateUrlTemplate.replace('__ID__', btn.getAttribute('data-id'));

            document.getElementById('lolita_edit_kode').value = btn.getAttribute('data-kode') || '';
            document.getElementById('lolita_edit_category').value = btn.getAttribute('data-category-id') || '';
            document.getElementById('lolita_edit_nama').value = btn.getAttribute('data-nama') || '';
            document.getElementById('lolita_edit_sewa').value = btn.getAttribute('data-sewa') || '';
            document.getElementById('lolita_edit_eceran').value = btn.getAttribute('data-eceran') || '';
            document.getElementById('lolita_edit_grosir').value = btn.getAttribute('data-grosir') || '';
            document.getElementById('lolita_edit_min_grosir').value = btn.getAttribute('data-min-grosir') || '';
            document.getElementById('lolita_edit_retail_kemeja').value = '';
            document.getElementById('lolita_edit_grosir_kemeja').value = '';
            document.getElementById('lolita_edit_status').value = btn.getAttribute('data-status') || 'Tersedia';
            document.getElementById('lolita_edit_deskripsi').value = btn.getAttribute('data-deskripsi') || '';
            document.getElementById('lolita_edit_foto_label').textContent = btn.getAttribute('data-foto-label') || 'Foto saat ini';
            document.getElementById('lolita_edit_preview').src = btn.getAttribute('data-image') || 'https://placehold.co/200x260?text=Lolita';

            syncLolitaPopupPricing('edit');
            overlay.style.display = 'block';
            lockBackgroundScroll();
        };

        window.closeLolitaEditPopup = function () {
            const overlay = document.getElementById('lolitaEditOverlay');
            if (!overlay) return;
            overlay.style.display = 'none';
            unlockBackgroundScrollIfNoPopup();
        };
    })();
</script>
@endsection