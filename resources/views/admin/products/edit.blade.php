<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Katalog Busana Butik — Butik Lolita Ende</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
        .font-serif { font-family: 'Playfair Display', serif; }
        dialog.lolita-popup::backdrop {
            background-color: rgba(20, 14, 15, 0.82);
            backdrop-filter: blur(5px);
        }
        dialog.lolita-popup {
            max-height: 90vh;
            overflow-y: auto;
        }
    </style>
</head>
<body class="bg-[#FBF8F3] text-[#231F20] antialiased min-h-screen">

<div class="min-h-screen flex flex-col lg:flex-row">

    <!-- SIDEBAR KIRI -->
    <aside class="w-full lg:w-64 bg-[#6B1D24] text-[#FBF8F3] flex flex-col justify-between shrink-0">
        <div class="p-6 space-y-6">
            <div>
                <span class="text-[10px] font-bold uppercase tracking-widest text-amber-200/80 block">Sistem Manajemen</span>
                <span class="font-serif text-xl font-bold tracking-wide block mt-0.5">Butik Lolita Ende</span>
            </div>

            <nav class="space-y-4 text-xs">
                <div>
                    <div class="text-[10px] font-bold uppercase tracking-wider text-amber-200/60 mb-2">Utama</div>
                    <a href="{{ url('/panel/dashboard') }}" class="block px-3 py-2 rounded-xl hover:bg-white/10 transition">
                        📊 Dashboard Ringkasan
                    </a>
                </div>

                <div>
                    <div class="text-[10px] font-bold uppercase tracking-wider text-amber-200/60 mb-2">Manajemen Busana</div>
                    <div class="space-y-1">
                        <a href="{{ route('panel.products.index') }}" class="block px-3 py-2 rounded-xl bg-white/15 font-bold">
                            👗 Katalog Busana
                        </a>
                        <a href="{{ route('panel.products.availability') }}" class="block px-3 py-2 rounded-xl hover:bg-white/10 transition">
                            🟢 Status Ketersediaan
                        </a>
                    </div>
                </div>

                <div class="pt-2 border-t border-white/15">
                    <a href="{{ route('catalog.index') }}" target="_blank" class="block px-3 py-2 rounded-xl hover:bg-white/10 transition">
                        🌐 Lihat Katalog Publik &#8599;
                    </a>
                </div>
            </nav>
        </div>

        <div class="p-4 border-t border-white/15">
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="w-full text-left px-3 py-2.5 rounded-xl bg-black/20 hover:bg-black/35 text-xs font-bold transition cursor-pointer">
                    🚪 Keluar / Logout
                </button>
            </form>
        </div>
    </aside>

    <!-- AREA KONTEN UTAMA -->
    <div class="flex-1 flex flex-col min-w-0">

        <!-- TOPBAR -->
        <header class="bg-white border-b border-[#E8DEC8] px-6 py-4 flex flex-wrap items-center justify-between gap-4">
            <div>
                <h1 class="font-serif text-xl sm:text-2xl font-bold text-[#6B1D24]">Katalog Busana Butik</h1>
                <p class="text-xs text-stone-500">Sistem Informasi Manajemen & Katalog Busana Butik Lolita Ende</p>
            </div>
            <div class="flex items-center gap-3">
                <div class="text-right">
                    <div class="text-xs font-bold text-[#231F20]">{{ auth()->user()->name ?? 'Owner Lolita' }}</div>
                    <span class="inline-block bg-[#F3E5D0] text-[#6B1D24] text-[10px] font-bold px-2 py-0.5 rounded uppercase">
                        {{ strtoupper(auth()->user()->role ?? 'OWNER') }}
                    </span>
                </div>
                <div class="w-9 h-9 rounded-full bg-[#6B1D24] text-white font-bold text-xs flex items-center justify-center">
                    {{ strtoupper(substr(auth()->user()->name ?? 'O', 0, 1)) }}
                </div>
            </div>
        </header>

        <!-- ISI HALAMAN -->
        <main class="p-6 space-y-6 flex-1">

            @if(session('success'))
                <div class="bg-emerald-50 border border-emerald-200 text-emerald-800 rounded-2xl px-5 py-3.5 text-xs font-semibold">
                    ✅ {{ session('success') }}
                </div>
            @endif

            @if($errors->any())
                <div class="bg-red-50 border border-red-200 text-red-700 rounded-2xl p-4 text-xs space-y-1">
                    <p class="font-bold">Terjadi kesalahan saat menyimpan data:</p>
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

                    <button type="button" onclick="openLolitaAddPopup()"
                            class="bg-[#6B1D24] hover:bg-[#471015] text-[#FBF8F3] px-5 py-2.5 rounded-2xl text-xs font-bold transition shadow-md cursor-pointer">
                        + Tambah Busana Baru
                    </button>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse text-xs">
                        <thead>
                            <tr class="bg-[#FBF8F3] border-b border-[#E8DEC8] text-[#6B1D24] uppercase tracking-wider text-[11px]">
                                <th class="py-4 px-5">No</th>
                                <th class="py-4 px-5">Busana</th>
                                <th class="py-4 px-5">Kategori</th>
                                <th class="py-4 px-5">Harga Sewa / Info</th>
                                <th class="py-4 px-5">Harga Retail / Grosir</th>
                                <th class="py-4 px-5">Status</th>
                                <th class="py-4 px-5 text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-[#F0E8D8]">
                            @forelse(($products ?? collect()) as $idx => $product)
                                @php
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
                                <tr class="hover:bg-[#FBF8F3]/70 transition">
                                    <td class="py-4 px-5">{{ $idx + 1 }}</td>
                                    <td class="py-4 px-5">
                                        <div class="flex items-center gap-3">
                                            <img src="{{ $imgUrl }}" alt="{{ $product->nama_busana }}"
                                                 onerror="this.onerror=null;this.src='https://placehold.co/200x260?text=Lolita';"
                                                 class="w-12 h-14 object-cover rounded-xl border border-[#E8DEC8] bg-[#FBF8F3] shrink-0">
                                            <div>
                                                <div class="font-bold text-[#231F20]">{{ $product->nama_busana }}</div>
                                                <div class="text-[10px] text-stone-400">{{ $product->kode_produk }}</div>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="py-4 px-5">{{ optional($product->category)->nama_kategori ?? '-' }}</td>
                                    <td class="py-4 px-5">
                                        @if(!empty($product->harga_sewa))
                                            <span class="bg-[#F3E5D0] text-[#6B1D24] text-[10px] font-bold px-2.5 py-1 rounded-full">
                                                Sewa: Rp {{ $product->harga_sewa }}
                                            </span>
                                        @elseif(!empty($product->harga_retail_kemeja) || !empty($product->harga_grosir_kemeja))
                                            <span class="bg-[#F3E5D0] text-[#6B1D24] text-[10px] font-bold px-2.5 py-1 rounded-full">
                                                Set Couple Kemeja
                                            </span>
                                        @else
                                            <span class="text-stone-400">-</span>
                                        @endif
                                    </td>
                                    <td class="py-4 px-5 text-stone-700 space-y-0.5">
                                        @if(!empty($product->harga_retail))
                                            <div>Retail: <strong>Rp {{ $product->harga_retail }}</strong></div>
                                        @endif
                                        @if(!empty($product->harga_grosir))
                                            <div class="text-[11px] text-stone-500">Grosir: Rp {{ $product->harga_grosir }}</div>
                                        @endif
                                        @if(!empty($product->harga_retail_kemeja))
                                            <div class="text-[11px] text-stone-600">Kemeja Retail: Rp {{ $product->harga_retail_kemeja }}</div>
                                        @endif
                                        @if(!empty($product->harga_grosir_kemeja))
                                            <div class="text-[11px] text-stone-600">Kemeja Grosir: Rp {{ $product->harga_grosir_kemeja }}</div>
                                        @endif
                                    </td>
                                    <td class="py-4 px-5">
                                        <span class="px-2.5 py-1 rounded-full text-[10px] font-bold {{ $product->status_ketersediaan === 'Tersedia' ? 'bg-emerald-100 text-emerald-800' : 'bg-amber-100 text-amber-800' }}">
                                            {{ $product->status_ketersediaan }}
                                        </span>
                                    </td>
                                    <td class="py-4 px-5 text-right">
                                        <div class="inline-flex items-center gap-2">
                                            <button type="button"
                                                    data-id="{{ $product->id }}"
                                                    data-kode="{{ $product->kode_produk }}"
                                                    data-category-id="{{ $product->category_id }}"
                                                    data-nama="{{ $product->nama_busana }}"
                                                    data-sewa="{{ $product->harga_sewa }}"
                                                    data-retail="{{ $product->harga_retail }}"
                                                    data-grosir="{{ $product->harga_grosir }}"
                                                    data-retail-kemeja="{{ $product->harga_retail_kemeja }}"
                                                    data-grosir-kemeja="{{ $product->harga_grosir_kemeja }}"
                                                    data-status="{{ $product->status_ketersediaan }}"
                                                    data-deskripsi="{{ $product->deskripsi }}"
                                                    data-foto-label="{{ $isInvalidLocalPath ? 'Belum ada foto tersimpan di storage (pilih file baru)' : $rawFoto }}"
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
                                    <td colspan="7" class="py-12 text-center text-stone-500">Belum ada koleksi busana.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </main>
    </div>
</div>

<!-- POPUP TAMBAH BUSANA (MEMBLOKIR LATAR BELAKANG) -->
<dialog id="lolitaAddPopup" class="lolita-popup bg-white rounded-3xl border border-[#E8DEC8] p-6 sm:p-8 max-w-2xl w-full shadow-2xl m-auto outline-none">
    <div class="space-y-5">
        <div class="flex justify-between items-center border-b border-[#E8DEC8] pb-4">
            <div>
                <span class="text-[10px] font-bold uppercase tracking-wider bg-[#F3E5D0] text-[#6B1D24] px-2.5 py-1 rounded-full">Popup Tambah</span>
                <h2 class="font-serif text-xl font-bold text-[#6B1D24] mt-1">Tambah Busana Baru</h2>
            </div>
            <button type="button" onclick="closeLolitaPopup('lolitaAddPopup')"
                    class="w-10 h-10 rounded-full bg-[#FBF8F3] hover:bg-[#6B1D24] text-[#6B1D24] hover:text-white border border-[#DEC9AC] font-bold text-2xl flex items-center justify-center transition cursor-pointer">
                &times;
            </button>
        </div>

        <form action="{{ route('panel.products.store') }}" method="POST" enctype="multipart/form-data" class="space-y-4 text-xs">
            @csrf

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block font-bold text-stone-800 mb-1.5">Kode Produk / SKU *</label>
                    <input type="text" name="kode_produk" required placeholder="Contoh: PRD001"
                           class="w-full px-4 py-2.5 rounded-xl border border-[#DEC9AC] bg-[#FBF8F3] focus:outline-none focus:border-[#6B1D24] text-sm">
                </div>
                <div>
                    <label class="block font-bold text-stone-800 mb-1.5">Kategori Busana *</label>
                    <select id="lolita_add_category" name="category_id" required onchange="syncLolitaPopupPricing('add')"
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
                <input type="text" name="nama_busana" required placeholder="Contoh: Baju Ende Bludru Modifikasi Bordir Tenun"
                       class="w-full px-4 py-2.5 rounded-xl border border-[#DEC9AC] bg-[#FBF8F3] focus:outline-none focus:border-[#6B1D24] text-sm">
            </div>

            <div id="lolita_add_ende_box" class="hidden bg-rose-50/70 border border-rose-200 rounded-2xl p-4 space-y-3">
                <div class="font-bold text-[#6B1D24] uppercase tracking-wider text-[11px]">✨ Harga Kemeja Set Couple Baju Ende</div>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div>
                        <label class="block font-bold text-stone-700 mb-1">Harga Retail Kemeja (Rp)</label>
                        <input type="text" name="harga_retail_kemeja" placeholder="Contoh: 100000-180000"
                               class="w-full px-3 py-2 rounded-xl border border-stone-300 bg-white text-sm">
                    </div>
                    <div>
                        <label class="block font-bold text-stone-700 mb-1">Harga Grosir Kemeja (Rp)</label>
                        <input type="text" name="harga_grosir_kemeja" placeholder="Contoh: 90000-150000"
                               class="w-full px-3 py-2 rounded-xl border border-stone-300 bg-white text-sm">
                    </div>
                </div>
            </div>

            <div id="lolita_add_rental_box" class="hidden bg-amber-50/70 border border-amber-200 rounded-2xl p-4 space-y-3">
                <div class="font-bold text-[#6B1D24] uppercase tracking-wider text-[11px]">👗 Tarif Sewa Busana</div>
                <div>
                    <label class="block font-bold text-stone-700 mb-1">Harga Sewa (Rp)</label>
                    <input type="text" name="harga_sewa" placeholder="Contoh: 350000-500000"
                           class="w-full px-3 py-2 rounded-xl border border-stone-300 bg-white text-sm">
                </div>
            </div>

            <div id="lolita_add_retail_box" class="bg-[#FBF8F3] border border-[#E8DEC8] rounded-2xl p-4 space-y-3">
                <div class="font-bold text-stone-700 uppercase tracking-wider text-[11px]">Harga Retail / Jual & Grosir (Rp)</div>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div>
                        <label class="block font-bold text-stone-700 mb-1">Harga Retail / Jual (Rp)</label>
                        <input type="text" name="harga_retail" placeholder="Contoh: 140000"
                               class="w-full px-3 py-2 rounded-xl border border-stone-300 bg-white text-sm">
                    </div>
                    <div>
                        <label class="block font-bold text-stone-700 mb-1">Harga Grosir (Rp)</label>
                        <input type="text" name="harga_grosir" placeholder="Contoh: 110000"
                               class="w-full px-3 py-2 rounded-xl border border-stone-300 bg-white text-sm">
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block font-bold text-stone-800 mb-1.5">Status Ketersediaan *</label>
                    <select name="status_ketersediaan" required
                            class="w-full px-4 py-2.5 rounded-xl border border-[#DEC9AC] bg-[#FBF8F3] text-sm">
                        <option value="Tersedia">Tersedia</option>
                        <option value="Disewa">Disewa</option>
                        <option value="Habis">Habis</option>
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
                          class="w-full px-4 py-2.5 rounded-xl border border-[#DEC9AC] bg-[#FBF8F3] text-sm"></textarea>
            </div>

            <div class="pt-3 border-t border-[#E8DEC8] flex justify-end gap-3">
                <button type="button" onclick="closeLolitaPopup('lolitaAddPopup')"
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
</dialog>

<!-- POPUP EDIT BUSANA (MEMBLOKIR LATAR BELAKANG) -->
<dialog id="lolitaEditPopup" class="lolita-popup bg-white rounded-3xl border border-[#E8DEC8] p-6 sm:p-8 max-w-2xl w-full shadow-2xl m-auto outline-none">
    <div class="space-y-5">
        <div class="flex justify-between items-center border-b border-[#E8DEC8] pb-4">
            <div>
                <span class="text-[10px] font-bold uppercase tracking-wider bg-[#F3E5D0] text-[#6B1D24] px-2.5 py-1 rounded-full">Popup Edit</span>
                <h2 class="font-serif text-xl font-bold text-[#6B1D24] mt-1">Edit Koleksi Busana</h2>
            </div>
            <button type="button" onclick="closeLolitaPopup('lolitaEditPopup')"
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
                        <label class="block font-bold text-stone-700 mb-1">Harga Retail Kemeja (Rp)</label>
                        <input type="text" id="lolita_edit_retail_kemeja" name="harga_retail_kemeja" placeholder="Contoh: 100000-180000"
                               class="w-full px-3 py-2 rounded-xl border border-stone-300 bg-white text-sm">
                    </div>
                    <div>
                        <label class="block font-bold text-stone-700 mb-1">Harga Grosir Kemeja (Rp)</label>
                        <input type="text" id="lolita_edit_grosir_kemeja" name="harga_grosir_kemeja" placeholder="Contoh: 90000-150000"
                               class="w-full px-3 py-2 rounded-xl border border-stone-300 bg-white text-sm">
                    </div>
                </div>
            </div>

            <div id="lolita_edit_rental_box" class="hidden bg-amber-50/70 border border-amber-200 rounded-2xl p-4 space-y-3">
                <div class="font-bold text-[#6B1D24] uppercase tracking-wider text-[11px]">👗 Tarif Sewa Busana</div>
                <div>
                    <label class="block font-bold text-stone-700 mb-1">Harga Sewa (Rp)</label>
                    <input type="text" id="lolita_edit_sewa" name="harga_sewa" placeholder="Contoh: 350000-500000"
                           class="w-full px-3 py-2 rounded-xl border border-stone-300 bg-white text-sm">
                </div>
            </div>

            <div id="lolita_edit_retail_box" class="bg-[#FBF8F3] border border-[#E8DEC8] rounded-2xl p-4 space-y-3">
                <div class="font-bold text-stone-700 uppercase tracking-wider text-[11px]">Harga Retail / Jual & Grosir (Rp)</div>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div>
                        <label class="block font-bold text-stone-700 mb-1">Harga Retail / Jual (Rp)</label>
                        <input type="text" id="lolita_edit_retail" name="harga_retail" placeholder="Contoh: 140000"
                               class="w-full px-3 py-2 rounded-xl border border-stone-300 bg-white text-sm">
                    </div>
                    <div>
                        <label class="block font-bold text-stone-700 mb-1">Harga Grosir (Rp)</label>
                        <input type="text" id="lolita_edit_grosir" name="harga_grosir" placeholder="Contoh: 110000"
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
                <button type="button" onclick="closeLolitaPopup('lolitaEditPopup')"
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
</dialog>

<script>
    (function () {
        const updateUrlTemplate = "{{ route('panel.products.update', ['product' => '__ID__']) }}";
        const popupIds = ['lolitaAddPopup', 'lolitaEditPopup'];

        popupIds.forEach((id) => {
            const dlg = document.getElementById(id);
            if (!dlg) return;

            dlg.addEventListener('cancel', (e) => {
                e.preventDefault();
                closeLolitaPopup(id);
            });

            dlg.addEventListener('click', (e) => {
                if (e.target === dlg) {
                    e.preventDefault();
                }
            });
        });

        window.showLolitaPopup = function (id) {
            const dlg = document.getElementById(id);
            if (!dlg) return;
            document.body.classList.add('overflow-hidden');
            if (typeof dlg.showModal === 'function') {
                dlg.showModal();
            }
        };

        window.closeLolitaPopup = function (id) {
            const dlg = document.getElementById(id);
            if (dlg && dlg.open) {
                dlg.close();
            }
            const anyOpen = popupIds.some((pId) => {
                const el = document.getElementById(pId);
                return el && el.open;
            });
            if (!anyOpen) {
                document.body.classList.remove('overflow-hidden');
            }
        };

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
            syncLolitaPopupPricing('add');
            showLolitaPopup('lolitaAddPopup');
        };

        window.openLolitaEditPopupFromButton = function (btn) {
            const form = document.getElementById('lolitaEditForm');
            form.action = updateUrlTemplate.replace('__ID__', btn.getAttribute('data-id'));

            document.getElementById('lolita_edit_kode').value = btn.getAttribute('data-kode') || '';
            document.getElementById('lolita_edit_category').value = btn.getAttribute('data-category-id') || '';
            document.getElementById('lolita_edit_nama').value = btn.getAttribute('data-nama') || '';
            document.getElementById('lolita_edit_sewa').value = btn.getAttribute('data-sewa') || '';
            document.getElementById('lolita_edit_retail').value = btn.getAttribute('data-retail') || '';
            document.getElementById('lolita_edit_grosir').value = btn.getAttribute('data-grosir') || '';
            document.getElementById('lolita_edit_retail_kemeja').value = btn.getAttribute('data-retail-kemeja') || '';
            document.getElementById('lolita_edit_grosir_kemeja').value = btn.getAttribute('data-grosir-kemeja') || '';
            document.getElementById('lolita_edit_status').value = btn.getAttribute('data-status') || 'Tersedia';
            document.getElementById('lolita_edit_deskripsi').value = btn.getAttribute('data-deskripsi') || '';
            document.getElementById('lolita_edit_foto_label').textContent = btn.getAttribute('data-foto-label') || 'Foto saat ini';
            document.getElementById('lolita_edit_preview').src = btn.getAttribute('data-image') || 'https://placehold.co/200x260?text=Lolita';

            syncLolitaPopupPricing('edit');
            showLolitaPopup('lolitaEditPopup');
        };
    })();
</script>

</body>
</html>