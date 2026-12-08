@extends('layouts.panel')

@section('title', 'Penyewaan')
@section('page_title', 'Manajemen Penyewaan Aktif')
@section('page_subtitle', 'Kelola data busana yang sedang dalam masa penyewaan oleh pelanggan')

@section('content')
<div class="space-y-6">

    <!-- Form Tambah Penyewaan Baru -->
    <div class="bg-white rounded-2xl border border-stone-200/80 shadow-sm p-6">
        <h3 class="text-base font-bold text-stone-800 mb-4">➕ Catat Penyewaan Busana Baru</h3>
        
        <form action="{{ route('panel.rentals.store') }}" method="POST" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
            @csrf

            <!-- Pilih Busana -->
            <div>
                <label class="block text-xs font-bold uppercase tracking-wider text-stone-600 mb-1">Pilih Busana Tersedia *</label>
                <select name="product_id" required class="w-full px-3 py-2.5 rounded-xl border border-stone-300 text-sm focus:outline-none focus:border-[#6b1d2f]">
                    <option value="">-- Pilih Busana --</option>
                    @foreach($availableProducts as $prod)
                        <option value="{{ $prod->id }}">{{ $prod->nama_busana }} ({{ $prod->kode_produk }})</option>
                    @endforeach
                </select>
            </div>

            <!-- Nama Pelanggan -->
            <div>
                <label class="block text-xs font-bold uppercase tracking-wider text-stone-600 mb-1">Nama Pelanggan *</label>
                <input type="text" name="nama_pelanggan" required class="w-full px-3 py-2.5 rounded-xl border border-stone-300 text-sm focus:outline-none focus:border-[#6b1d2f]" placeholder="Nama lengkap penyewa">
            </div>

            <!-- No HP / Kontak -->
            <div>
                <label class="block text-xs font-bold uppercase tracking-wider text-stone-600 mb-1">No. WhatsApp / HP *</label>
                <input type="text" name="no_hp" required class="w-full px-3 py-2.5 rounded-xl border border-stone-300 text-sm focus:outline-none focus:border-[#6b1d2f]" placeholder="08xxxxxxxxxx">
            </div>

            <!-- Tanggal Sewa -->
            <div>
                <label class="block text-xs font-bold uppercase tracking-wider text-stone-600 mb-1">Tanggal Mulai Sewa *</label>
                <input type="date" name="tanggal_sewa" required class="w-full px-3 py-2.5 rounded-xl border border-stone-300 text-sm focus:outline-none focus:border-[#6b1d2f]">
            </div>

            <!-- Tanggal Kembali -->
            <div>
                <label class="block text-xs font-bold uppercase tracking-wider text-stone-600 mb-1">Rencana Tanggal Kembali *</label>
                <input type="date" name="tanggal_kembali" required class="w-full px-3 py-2.5 rounded-xl border border-stone-300 text-sm focus:outline-none focus:border-[#6b1d2f]">
            </div>

            <!-- Tombol Submit -->
            <div class="flex items-end">
                <button type="submit" class="w-full px-4 py-2.5 bg-[#6b1d2f] hover:bg-[#521523] text-white text-xs font-bold rounded-xl transition shadow-sm">
                    Proses Penyewaan
                </button>
            </div>
        </form>
    </div>

    <!-- Tabel Daftar Sedang Disewa -->
    <div class="bg-white rounded-2xl border border-stone-200/80 shadow-sm p-6">
        <h3 class="text-base font-bold text-stone-800 mb-4">📋 Daftar Busana yang Sedang Disewa</h3>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="border-b border-stone-200 text-[11px] uppercase tracking-wider text-stone-400">
                        <th class="py-3 px-3">No</th>
                        <th class="py-3 px-3">Busana</th>
                        <th class="py-3 px-3">Pelanggan</th>
                        <th class="py-3 px-3">Kontak (HP)</th>
                        <th class="py-3 px-3">Periode Sewa</th>
                        <th class="py-3 px-3 text-center">Aksi Pengembalian</th>
                    </tr>
                </thead>
             <tbody class="divide-y divide-stone-100 text-sm">
                    @forelse($activeRentals as $index => $rental)
                    <tr class="hover:bg-stone-50 transition">
                        <td class="py-3 px-3 text-stone-500 text-xs">{{ $index + 1 }}</td>
                        <td class="py-3 px-3 font-bold text-stone-800">
                            {{ $rental->product->nama_busana ?? '-' }}
                            <span class="block text-xs text-stone-400 font-mono">{{ $rental->product->kode_produk ?? '' }}</span>
                        </td>
                        <td class="py-3 px-3 text-stone-700 font-medium">{{ $rental->nama_pelanggan }}</td>
                        <td class="py-3 px-3 text-stone-600 text-xs">{{ $rental->no_hp }}</td>
                        <td class="py-3 px-3 text-stone-600 text-xs">
                            {{ $rental->tanggal_sewa }} s/d {{ $rental->tanggal_kembali }}
                        </td>
                        <td class="py-3 px-3 text-center">
                            <form action="{{ route('panel.rentals.return.process', $rental->id) }}" method="POST" onsubmit="return confirm('Konfirmasi busana ini sudah dikembalikan?');">
                                @csrf
                                @method('PATCH')
                                <button type="submit" class="px-3 py-1.5 bg-emerald-50 hover:bg-emerald-100 text-emerald-700 text-xs font-bold rounded-lg transition">
                                    Selesai / Kembalikan
                                </button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="py-12 text-center text-stone-400 text-xs italic">
                            Tidak ada busana yang sedang disewa saat ini.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>
@endsection