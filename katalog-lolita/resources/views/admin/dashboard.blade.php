@extends('layouts.panel')

@section('title', 'Dashboard Ringkas')
@section('page_title', 'Dashboard Ringkas Butik')
@section('page_subtitle', 'Ringkasan produk, ketersediaan stok, dan aktivitas penyewaan terkini')

@section('content')
@php
    $user = auth()->user();
    $isOwner = $user && (
        strtolower(trim((string) ($user->role ?? ''))) === 'owner'
        || (method_exists($user, 'isOwner') && $user->isOwner())
    );
@endphp

<!-- 6 CARD KPI UTAMA (Full Width Grid) -->
<div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-3 gap-6 mb-8">
    <!-- 1. Total Produk -->
    <div class="bg-white p-7 rounded-2xl border border-stone-200/80 shadow-sm hover:shadow-md hover:border-[#6b1d2f]/40 transition flex items-center justify-between">
        <div>
            <p class="text-xs font-bold uppercase tracking-wider text-stone-400">1. Total Produk</p>
            <h3 class="text-4xl font-extrabold text-stone-800 mt-2">{{ $totalKoleksi ?? 0 }}</h3>
            <p class="text-xs text-stone-500 mt-1">Seluruh produk terdaftar di katalog</p>
        </div>
        <div class="w-14 h-14 rounded-2xl bg-[#6b1d2f]/10 text-[#6b1d2f] flex items-center justify-center text-2xl">🛍️</div>
    </div>

    <!-- 2. Produk Tersedia -->
    <div class="bg-white p-7 rounded-2xl border border-stone-200/80 shadow-sm hover:shadow-md hover:border-emerald-400 transition flex items-center justify-between">
        <div>
            <p class="text-xs font-bold uppercase tracking-wider text-emerald-600">2. Produk Tersedia</p>
            <h3 class="text-4xl font-extrabold text-emerald-700 mt-2">{{ $busanaTersedia ?? 0 }}</h3>
            <p class="text-xs text-stone-500 mt-1">Siap disewa atau dibeli pelanggan</p>
        </div>
        <div class="w-14 h-14 rounded-2xl bg-emerald-50 text-emerald-600 flex items-center justify-center text-2xl">✅</div>
    </div>

    <!-- 3. Produk Sedang Disewa -->
    <div class="bg-white p-7 rounded-2xl border border-stone-200/80 shadow-sm hover:shadow-md hover:border-amber-400 transition flex items-center justify-between">
        <div>
            <p class="text-xs font-bold uppercase tracking-wider text-amber-600">3. Produk Sedang Disewa</p>
            <h3 class="text-4xl font-extrabold text-amber-600 mt-2">{{ $busanaDisewa ?? 0 }}</h3>
            <p class="text-xs text-stone-500 mt-1">Sedang berada di tangan penyewa</p>
        </div>
        <div class="w-14 h-14 rounded-2xl bg-amber-50 text-amber-600 flex items-center justify-center text-2xl">⏳</div>
    </div>

    <!-- 4. Habis / Tidak Tersedia -->
    <div class="bg-white p-7 rounded-2xl border border-stone-200/80 shadow-sm hover:shadow-md hover:border-red-400 transition flex items-center justify-between">
        <div>
            <p class="text-xs font-bold uppercase tracking-wider text-red-600">4. Habis / Tidak Tersedia</p>
            <h3 class="text-4xl font-extrabold text-red-600 mt-2">{{ $busanaHabis ?? 0 }}</h3>
            <p class="text-xs text-stone-500 mt-1">Perlu restock / perawatan / terjual</p>
        </div>
        <div class="w-14 h-14 rounded-2xl bg-red-50 text-red-600 flex items-center justify-center text-2xl">🚫</div>
    </div>

    <!-- 5. Total Kategori Produk -->
    <div class="bg-white p-7 rounded-2xl border border-stone-200/80 shadow-sm hover:shadow-md hover:border-[#6b1d2f]/40 transition flex items-center justify-between">
        <div>
            <p class="text-xs font-bold uppercase tracking-wider text-stone-400">5. Total Kategori Produk</p>
            <h3 class="text-4xl font-extrabold text-stone-800 mt-2">{{ $totalKategori ?? 0 }}</h3>
            <p class="text-xs text-stone-500 mt-1">Kategori resmi Butik Lolita Ende</p>
        </div>
        <div class="w-14 h-14 rounded-2xl bg-rose-50 text-[#6b1d2f] flex items-center justify-center text-2xl">🏷️</div>
    </div>

    <!-- 6. Produk Baru Ditambahkan -->
    <div class="bg-white p-7 rounded-2xl border border-stone-200/80 shadow-sm hover:shadow-md hover:border-indigo-400 transition flex items-center justify-between">
        <div>
            <p class="text-xs font-bold uppercase tracking-wider text-indigo-600">6. Produk Baru (30 Hari)</p>
            <h3 class="text-4xl font-extrabold text-indigo-700 mt-2">{{ $produkBaruBulanIni ?? 0 }}</h3>
            <p class="text-xs text-stone-500 mt-1">Produk terbaru yang ditambahkan</p>
        </div>
        <div class="w-14 h-14 rounded-2xl bg-indigo-50 text-indigo-600 flex items-center justify-center text-2xl">✨</div>
    </div>
</div>

<!-- BARIS 2: TABEL PRODUK TERBARU & PENYEWAAN AKTIF -->
<div class="grid grid-cols-1 xl:grid-cols-12 gap-6 mb-8">

    <!-- Daftar Produk Terbaru (7 Kolom) -->
    <div class="xl:col-span-7 bg-white rounded-2xl border border-stone-200/80 shadow-sm p-6 flex flex-col justify-between">
        <div>
            <div class="flex items-center justify-between gap-3 mb-5">
                <div>
                    <h3 class="text-base font-bold text-stone-800">Produk Terbaru</h3>
                    <p class="text-xs text-stone-500">Data produk terakhir yang masuk ke katalog</p>
                </div>
                <a href="{{ route('panel.products.create') }}" class="px-4 py-2 bg-[#6b1d2f] hover:bg-[#521523] text-white text-xs font-bold rounded-xl transition shadow-sm shrink-0">
                    + Tambah Produk
                </a>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="border-b border-stone-200 text-[11px] uppercase tracking-wider text-stone-400">
                            <th class="py-3 px-3">Produk</th>
                            <th class="py-3 px-3">Kategori</th>
                            @if($isOwner)
                            <th class="py-3 px-3">Harga Sewa</th>
                            @endif
                            <th class="py-3 px-3">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-stone-100 text-sm">
                        @forelse($produkTerbaru ?? [] as $item)
                        @php
                            $statusNorm = strtolower(trim((string) ($item->status_ketersediaan ?? '')));
                            $badgeClass = str_contains($statusNorm, 'tersedia')
                                ? 'bg-emerald-50 text-emerald-700'
                                : (str_contains($statusNorm, 'sewa') ? 'bg-amber-50 text-amber-700' : 'bg-red-50 text-red-700');
                        @endphp
                        <tr class="hover:bg-stone-50 transition">
                            <td class="py-3 px-3 flex items-center gap-3">
                                <img src="{{ $item->foto ? asset('storage/products/'.$item->foto) : 'https://placehold.co/60x60?text=No+Img' }}"
                                     class="w-10 h-10 rounded-lg object-cover border border-stone-200 shrink-0" alt="{{ $item->nama_busana }}">
                                <div>
                                    <p class="font-bold text-stone-800">{{ $item->nama_busana }}</p>
                                    <span class="text-xs text-stone-400">{{ $item->kode_produk }}</span>
                                </div>
                            </td>
                            <td class="py-3 px-3 text-stone-600 text-xs">{{ $item->category->nama_kategori ?? '-' }}</td>
                            @if($isOwner)
                            <td class="py-3 px-3 font-semibold text-stone-700 text-xs">Rp {{ number_format((float) ($item->harga_sewa ?? 0), 0, ',', '.') }}</td>
                            @endif
                            <td class="py-3 px-3">
                                <span class="px-2.5 py-1 rounded-full text-[11px] font-bold {{ $badgeClass }}">
                                    {{ $item->status_ketersediaan }}
                                </span>
                            </td>
                        </tr>
                        @empty
                        <tr><td colspan="{{ $isOwner ? 4 : 3 }}" class="py-6 text-center text-stone-400 text-xs italic">Belum ada data produk.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div class="pt-4 mt-4 border-t border-stone-100 text-right">
            <a href="{{ route('panel.products.index') }}" class="text-xs font-bold text-[#6b1d2f] hover:underline">Lihat Semua Katalog Produk &rarr;</a>
        </div>
    </div>

    <!-- Daftar Produk Sedang Disewa (5 Kolom) -->
    <div class="xl:col-span-5 bg-white rounded-2xl border border-stone-200/80 shadow-sm p-6 flex flex-col justify-between">
        <div>
            <div class="flex items-center justify-between gap-3 mb-5">
                <div>
                    <h3 class="text-base font-bold text-stone-800">Produk Sedang Disewa</h3>
                    <p class="text-xs text-stone-500">Pantauan jadwal pengembalian pelanggan</p>
                </div>
                <a href="{{ route('panel.rentals.index') }}" class="px-3 py-1.5 bg-amber-50 text-amber-800 hover:bg-amber-100 text-xs font-bold rounded-lg transition shrink-0">
                    Kelola Sewa
                </a>
            </div>

            <div class="space-y-3">
                @forelse($sedangDisewaList ?? [] as $sewa)
                @php
                    $tglKembali = $sewa->tanggal_kembali
                        ? \Illuminate\Support\Carbon::parse($sewa->tanggal_kembali)->format('d M Y')
                        : '-';
                @endphp
                <div class="p-3.5 rounded-xl border border-stone-200/80 bg-stone-50/50 hover:bg-white transition flex items-center justify-between gap-2">
                    <div>
                        <p class="text-sm font-bold text-stone-800">{{ $sewa->product->nama_busana ?? 'Produk' }}</p>
                        <p class="text-xs text-stone-500">Penyewa: <span class="font-semibold text-stone-700">{{ $sewa->nama_pelanggan }}</span> ({{ $sewa->no_hp }})</p>
                    </div>
                    <div class="text-right shrink-0">
                        <span class="text-[11px] font-bold px-2 py-0.5 rounded bg-amber-100 text-amber-800">Kembali: {{ $tglKembali }}</span>
                    </div>
                </div>
                @empty
                <div class="py-10 text-center text-stone-400 text-xs italic border border-dashed border-stone-200 rounded-xl">
                    Tidak ada produk yang sedang disewa saat ini.
                </div>
                @endforelse
            </div>
        </div>

        <div class="pt-4 mt-4 border-t border-stone-100 text-right">
            <a href="{{ route('panel.rentals.returns') }}" class="text-xs font-bold text-[#6b1d2f] hover:underline">Cek Status Pengembalian &rarr;</a>
        </div>
    </div>
</div>

<!-- BARIS 3: RINGKASAN KATEGORI & AKTIVITAS -->
<div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
    <div class="bg-white rounded-2xl border border-stone-200/80 shadow-sm p-6">
        <h3 class="text-base font-bold text-stone-800 mb-1">Ringkasan Distribusi Kategori</h3>
        <p class="text-xs text-stone-500 mb-5">Jumlah produk pada kategori teratas</p>
        <div class="space-y-3">
            @foreach($ringkasanKategori ?? [] as $kat)
            <div>
                <div class="flex justify-between text-xs font-semibold mb-1">
                    <span class="text-stone-700">{{ $kat->nama_kategori }}</span>
                    <span class="text-[#6b1d2f]">{{ $kat->products_count }} Produk</span>
                </div>
                <div class="w-full bg-stone-100 rounded-full h-2">
                    @php $persen = ($totalKoleksi ?? 0) > 0 ? min(100, round(($kat->products_count / $totalKoleksi) * 100)) : 0; @endphp
                    <div class="bg-[#6b1d2f] h-2 rounded-full" style="width: {{ $persen }}%"></div>
                </div>
            </div>
            @endforeach
        </div>
    </div>

    <div class="bg-white rounded-2xl border border-stone-200/80 shadow-sm p-6">
        <h3 class="text-base font-bold text-stone-800 mb-1">Aktivitas Pembaruan Produk Terakhir</h3>
        <p class="text-xs text-stone-500 mb-5">Perubahan data atau status produk terbaru di sistem</p>
        <div class="divide-y divide-stone-100">
            @forelse($aktivitasTerakhir ?? [] as $act)
            <div class="py-3 flex items-center justify-between gap-2 text-xs">
                <div>
                    <span class="font-bold text-stone-800">{{ $act->nama_busana }}</span>
                    <span class="text-stone-500">({{ $act->kode_produk }}) diperbarui ke status</span>
                    <strong class="text-[#6b1d2f]">{{ $act->status_ketersediaan }}</strong>
                </div>
                <span class="text-stone-400 shrink-0">{{ optional($act->updated_at)->diffForHumans() }}</span>
            </div>
            @empty
            <p class="text-xs text-stone-400 italic py-4">Belum ada aktivitas tercatat.</p>
            @endforelse
        </div>
    </div>
</div>
@endsection