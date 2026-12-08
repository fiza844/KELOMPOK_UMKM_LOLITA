@extends('layouts.panel')

@section('title', 'Riwayat Penyewaan')
@section('page_title', 'Riwayat Seluruh Penyewaan')
@section('page_subtitle', 'Rekapitulasi lengkap data penyewaan busana dari awal hingga selesai')

@section('content')
<div class="bg-white rounded-2xl border border-stone-200/80 shadow-sm p-6">
    <div class="mb-6 flex items-center justify-between">
        <div>
            <h3 class="text-base font-bold text-stone-800">Arsip Riwayat Penyewaan</h3>
            <p class="text-xs text-stone-500">Daftar semua transaksi penyewaan busana butik</p>
        </div>
    </div>

    <!-- Tabel Riwayat -->
    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="border-b border-stone-200 text-[11px] uppercase tracking-wider text-stone-400">
                    <th class="py-3 px-3">No</th>
                    <th class="py-3 px-3">Kode / Busana</th>
                    <th class="py-3 px-3">Nama Pelanggan</th>
                    <th class="py-3 px-3">Kontak (HP)</th>
                    <th class="py-3 px-3">Periode Sewa</th>
                    <th class="py-3 px-3">Status Sewa</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-stone-100 text-sm">
                @forelse($rentals as $index => $rental)
                <tr class="hover:bg-stone-50 transition">
                    <td class="py-3 px-3 text-stone-500 text-xs">{{ $index + 1 }}</td>
                    <td class="py-3 px-3">
                        <p class="font-bold text-stone-800">{{ $rental->product->nama_busana ?? '-' }}</p>
                        <span class="text-xs text-stone-400 font-mono">{{ $rental->product->kode_produk ?? '' }}</span>
                    </td>
                    <td class="py-3 px-3 text-stone-700 font-medium">{{ $rental->nama_pelanggan }}</td>
                    <td class="py-3 px-3 text-stone-600 text-xs">{{ $rental->no_hp }}</td>
                    <td class="py-3 px-3 text-stone-600 text-xs">
                        {{ $rental->tanggal_sewa }} s/d {{ $rental->tanggal_kembali }}
                    </td>
                    <td class="py-3 px-3">
                        <span class="px-2.5 py-1 rounded-full text-[11px] font-bold
                            {{ $rental->status_sewa === 'Dikembalikan' ? 'bg-emerald-50 text-emerald-700' : 'bg-amber-50 text-amber-700' }}">
                            {{ $rental->status_sewa }}
                        </span>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="py-12 text-center text-stone-400 text-xs italic">
                        Belum ada riwayat penyewaan busana yang tercatat dalam sistem.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection