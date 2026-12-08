@extends('layouts.panel')

@section('title', 'Status Ketersediaan Busana')
@section('page_title', 'Status Ketersediaan Koleksi')
@section('page_subtitle', 'Pantau status busana yang tersedia, sedang disewa, atau habis')

@section('content')
<div class="bg-white rounded-2xl border border-stone-200/80 shadow-sm p-6">
    <div class="mb-6">
        <h3 class="text-base font-bold text-stone-800">Monitoring Ketersediaan Busana</h3>
        <p class="text-xs text-stone-500">Daftar status real-time seluruh inventaris busana butik</p>
    </div>

    <!-- Tabel Ketersediaan -->
    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="border-b border-stone-200 text-[11px] uppercase tracking-wider text-stone-400">
                    <th class="py-3 px-3">No</th>
                    <th class="py-3 px-3">Kode / SKU</th>
                    <th class="py-3 px-3">Nama Busana</th>
                    <th class="py-3 px-3">Kategori</th>
                    <th class="py-3 px-3">Status Saat Ini</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-stone-100 text-sm">
                @forelse($products as $index => $item)
                <tr class="hover:bg-stone-50 transition">
                    <td class="py-3 px-3 text-stone-500 text-xs">{{ $index + 1 }}</td>
                    <td class="py-3 px-3 font-mono text-xs text-stone-600">{{ $item->kode_produk }}</td>
                    <td class="py-3 px-3 font-bold text-stone-800">{{ $item->nama_busana }}</td>
                    <td class="py-3 px-3 text-stone-600 text-xs">{{ $item->category->nama_kategori ?? '-' }}</td>
                    <td class="py-3 px-3">
                        <span class="px-2.5 py-1 rounded-full text-[11px] font-bold
                            {{ $item->status_ketersediaan === 'Tersedia' ? 'bg-emerald-50 text-emerald-700' : ($item->status_ketersediaan === 'Sedang Disewa' || $item->status_ketersediaan === 'Disewa' ? 'bg-amber-50 text-amber-700' : 'bg-red-50 text-red-700') }}">
                            {{ $item->status_ketersediaan }}
                        </span>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="py-12 text-center text-stone-400 text-xs italic">
                        Belum ada data busana untuk dipantau ketersediaannya.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection