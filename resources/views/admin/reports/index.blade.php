@extends('layouts.panel')

@section('title', 'Laporan Butik')
@section('page_title', 'Pusat Laporan & Analisis Butik')

@section('content')
<div class="space-y-6">
    
    <!-- Tombol Cetak / Export Global -->
    <div class="flex justify-end">
        <a href="{{ route('panel.reports.print') }}" target="_blank" 
           class="px-4 py-2 bg-[#6b1d2f] text-white text-xs font-bold rounded-xl shadow hover:bg-[#521523] transition">
            🖨️ Cetak / Export Semua Laporan
        </a>
    </div>

    <!-- BAGIAN 1: LAPORAN KOLEKSI BUSANA -->
    <div class="bg-white rounded-2xl p-6 border border-stone-200 shadow-sm">
        <h3 class="text-sm font-bold text-stone-800 mb-4 uppercase tracking-wider">📑 Laporan Koleksi Busana</h3>
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead>
                    <tr class="bg-stone-50 text-stone-500 border-b">
                        <th class="p-3">Nama Busana</th>
                        <th class="p-3">Kategori</th>
                        <th class="p-3">Harga Sewa</th>
                        <th class="p-3">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-stone-100">
                    @foreach($products as $product)
                    <tr>
                        <td class="p-3 font-bold text-stone-800">{{ $product->name }}</td>
                        <td class="p-3 text-stone-600">{{ $product->category->name ?? '-' }}</td>
                        <td class="p-3 text-stone-600">Rp {{ number_format($product->rental_price ?? 0, 0, ',', '.') }}</td>
                        <td class="p-3">
                            <span class="px-2 py-0.5 rounded text-[10px] font-bold {{ $product->status == 'available' ? 'bg-emerald-100 text-emerald-800' : 'bg-amber-100 text-amber-800' }}">
                                {{ ucfirst($product->status) }}
                            </span>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <!-- BAGIAN 2: LAPORAN PENYEWAAN -->
    <div class="bg-white rounded-2xl p-6 border border-stone-200 shadow-sm">
        <h3 class="text-sm font-bold text-stone-800 mb-4 uppercase tracking-wider">📈 Laporan Riwayat Penyewaan</h3>
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead>
                    <tr class="bg-stone-50 text-stone-500 border-b">
                        <th class="p-3">Penyewa</th>
                        <th class="p-3">Busana</th>
                        <th class="p-3">Tanggal Sewa</th>
                        <th class="p-3">Status Pengembalian</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-stone-100">
                    @foreach($rentals as $rental)
                    <tr>
                        <td class="p-3 font-bold text-stone-800">{{ $rental->borrower_name ?? ($rental->user->name ?? '-') }}</td>
                        <td class="p-3 text-stone-600">{{ $rental->product->name ?? 'Busana Dihapus' }}</td>
                        <td class="p-3 text-stone-600">{{ $rental->rental_date ?? '-' }}</td>
                        <td class="p-3">
                            <span class="px-2 py-0.5 rounded text-[10px] font-bold {{ $rental->return_status == 'returned' ? 'bg-blue-100 text-blue-800' : 'bg-rose-100 text-rose-800' }}">
                                {{ ucfirst($rental->return_status ?? 'Sedang Disewa') }}
                            </span>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

</div>
@endsection