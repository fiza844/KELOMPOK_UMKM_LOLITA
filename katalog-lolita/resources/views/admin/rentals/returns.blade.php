@extends('layouts.panel')

@section('title', 'Status Pengembalian')
@section('page_title', 'Status Pengembalian Busana')
@section('page_subtitle', 'Pantau daftar penyewaan aktif yang harus segera dikembalikan oleh pelanggan')

@section('content')
<div class="bg-white rounded-2xl border border-stone-200/80 shadow-sm p-6">
    <div class="mb-6 flex items-center justify-between">
        <div>
            <h3 class="text-base font-bold text-stone-800">Daftar Pengembalian Tertunda</h3>
            <p class="text-xs text-stone-500">Busana yang masih berada di tangan pelanggan</p>
        </div>
    </div>

    <!-- Tabel Status Pengembalian -->
    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="border-b border-stone-200 text-[11px] uppercase tracking-wider text-stone-400">
                    <th class="py-3 px-3">No</th>
                    <th class="py-3 px-3">Kode / Busana</th>
                    <th class="py-3 px-3">Nama Pelanggan</th>
                    <th class="py-3 px-3">Kontak (HP)</th>
                    <th class="py-3 px-3">Batas Waktu Kembali</th>
                    <th class="py-3 px-3 text-center">Aksi Pengembalian</th>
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
                    <td class="py-3 px-3 text-stone-600 text-xs font-semibold text-amber-700">
                        {{ $rental->tanggal_kembali }}
                    </td>
                    <td class="py-3 px-3 text-center">
                        <form action="{{ route('panel.rentals.return.process', $rental->id) }}" method="POST" onsubmit="return confirm('Konfirmasi busana ini sudah dikembalikan?');">
                            @csrf
                            @method('PATCH')
                            <button type="submit" class="px-3 py-1.5 bg-emerald-50 hover:bg-emerald-100 text-emerald-700 text-xs font-bold rounded-lg transition shadow-sm">
                                ✓ Selesaikan / Kembalikan
                            </button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="py-12 text-center text-stone-400 text-xs italic">
                        Semua busana telah dikembalikan. Tidak ada pengembalian tertunda saat ini.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection