@extends('layouts.panel')

@section('title', 'Kelola Kategori Busana — Butik Lolita Ende')
@section('page_title', 'Kelola Kategori Busana')

@section('content')
<div class="space-y-6">
    
    <!-- Notifikasi Sukses / Error -->
    @if(session('success'))
        <div class="p-4 bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs font-bold rounded-2xl shadow-sm">
            ✅ {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="p-4 bg-red-50 border border-red-200 text-red-700 text-xs font-bold rounded-2xl shadow-sm">
            ⚠️ {{ session('error') }}
        </div>
    @endif

    @if ($errors->any())
        <div class="p-4 bg-red-50 border border-red-200 text-red-600 text-xs rounded-2xl">
            <ul class="list-disc pl-4 space-y-1">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <!-- Header dengan Tombol Tambah yang Sangat Jelas di Kanan Atas -->
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center bg-white p-6 rounded-3xl border border-sand shadow-sm gap-4">
        <div>
            <h3 class="font-serif text-xl font-bold text-wine">Daftar Seluruh Kategori</h3>
            <p class="text-xs text-ink/60">Kelola kategori busana, ubah nama, atau hapus kategori dengan mudah.</p>
        </div>
        <button onclick="openModal('addModal')" type="button" class="bg-[#6B1D24] hover:bg-[#471015] text-white font-bold px-6 py-3.5 rounded-2xl transition-all shadow-lg text-xs uppercase tracking-wider flex items-center space-x-2">
            <span>+ Tambah Kategori Baru</span>
        </button>
    </div>

    <!-- Tabel Daftar Kategori -->
    <div class="bg-white p-6 sm:p-8 rounded-3xl border border-sand shadow-sm">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-xs">
                <thead>
                    <tr class="bg-sand/60 border-b border-sand text-ink/70">
                        <th class="p-4 font-bold rounded-l-2xl">No</th>
                        <th class="p-4 font-bold">Nama Kategori</th>
                        <th class="p-4 font-bold">Slug URL</th>
                        <th class="p-4 font-bold text-center">Stok / Jumlah Produk</th>
                        <th class="p-4 font-bold text-center rounded-r-2xl">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-sand/40">
                    @forelse($categories as $index => $cat)
                        <tr class="hover:bg-cream/50 transition-colors">
                            <td class="p-4 text-ink/60 font-semibold">{{ $index + 1 }}</td>
                            <td class="p-4 font-bold text-ink text-sm">{{ $cat->nama_kategori }}</td>
                            <td class="p-4 text-ink/50 font-mono text-[11px]">{{ $cat->slug }}</td>
                            <td class="p-4 text-center">
                                <span class="bg-sand text-wine font-bold px-3 py-1 rounded-full text-[10px]">
                                    {{ $cat->products_count ?? 0 }} Item / Stok
                                </span>
                            </td>
                            <td class="p-4 text-center">
                                <div class="flex items-center justify-center space-x-2">
                                    <!-- Tombol Edit Jelas -->
                                    <button onclick="openEditModal('{{ $cat->id }}', '{{ $cat->nama_kategori }}', '{{ $cat->slug }}')" type="button" class="bg-amber-500 hover:bg-amber-600 text-white font-bold px-3.5 py-2 rounded-xl transition-all shadow-sm text-xs">
                                        ✏️ Edit
                                    </button>
                                    
                                    <!-- Tombol Hapus Jelas -->
                                    <form action="{{ route('panel.categories.destroy', $cat->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus kategori ini?')" class="inline-block">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="bg-red-600 hover:bg-red-700 text-white font-bold px-3.5 py-2 rounded-xl transition-all shadow-sm text-xs">
                                            🗑️ Hapus
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="p-10 text-center text-ink/50 font-medium">Belum ada kategori busana yang ditambahkan.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>

<!-- MODAL TAMBAH KATEGORI -->
<div id="addModal" class="fixed inset-0 z-50 flex items-center justify-center bg-ink/50 backdrop-blur-sm hidden">
    <div class="bg-white rounded-3xl border border-sand p-6 sm:p-8 max-w-md w-full mx-4 shadow-2xl space-y-6">
        <div class="flex justify-between items-center border-b border-sand pb-4">
            <h3 class="font-serif text-lg font-bold text-wine">Tambah Kategori Baru</h3>
            <button onclick="closeModal('addModal')" type="button" class="text-ink/40 hover:text-ink font-bold text-xl">&times;</button>
        </div>
        <form action="{{ route('panel.categories.store') }}" method="POST" class="space-y-4 text-xs font-medium">
            @csrf
            <div>
                <label class="block font-bold text-ink mb-2 text-sm">Nama Kategori</label>
                <input type="text" name="nama_kategori" required placeholder="Contoh: Tenun Ikat Premium" class="w-full px-4 py-3.5 border border-sand rounded-2xl bg-cream/30 focus:outline-none focus:border-wine transition-all text-sm text-ink">
            </div>
            <div>
                <label class="block font-bold text-ink mb-2 text-sm">Slug URL (Opsional)</label>
                <input type="text" name="slug" placeholder="Kosongkan jika ingin dibuat otomatis" class="w-full px-4 py-3.5 border border-sand rounded-2xl bg-cream/30 focus:outline-none focus:border-wine transition-all text-sm font-mono text-ink">
            </div>
            <div>
                <label class="block font-bold text-ink mb-2 text-sm">Keterangan / Stok Awal</label>
                <input type="text" name="stok_keterangan" placeholder="Contoh: Tersedia / Stok Gudang" class="w-full px-4 py-3.5 border border-sand rounded-2xl bg-cream/30 focus:outline-none focus:border-wine transition-all text-sm text-ink">
            </div>
            <div class="flex justify-end space-x-3 pt-4 border-t border-sand">
                <button type="button" onclick="closeModal('addModal')" class="px-5 py-3 rounded-xl border border-sand text-ink font-bold hover:bg-cream transition-all bg-stone-100">Batal</button>
                <button type="submit" class="bg-[#6B1D24] hover:bg-[#471015] text-white font-bold px-6 py-3 rounded-xl transition-all shadow-md text-xs uppercase tracking-wider">Simpan Kategori</button>
            </div>
        </form>
    </div>
</div>

<!-- MODAL EDIT KATEGORI -->
<div id="editModal" class="fixed inset-0 z-50 flex items-center justify-center bg-ink/50 backdrop-blur-sm hidden">
    <div class="bg-white rounded-3xl border border-sand p-6 sm:p-8 max-w-md w-full mx-4 shadow-2xl space-y-6">
        <div class="flex justify-between items-center border-b border-sand pb-4">
            <h3 class="font-serif text-lg font-bold text-wine">Edit Kategori Busana</h3>
            <button onclick="closeModal('editModal')" type="button" class="text-ink/40 hover:text-ink font-bold text-xl">&times;</button>
        </div>
        <form id="editForm" method="POST" class="space-y-4 text-xs font-medium">
            @csrf
            @method('PUT')
            <div>
                <label class="block font-bold text-ink mb-2 text-sm">Nama Kategori</label>
                <input type="text" id="edit_nama_kategori" name="nama_kategori" required class="w-full px-4 py-3.5 border border-sand rounded-2xl bg-cream/30 focus:outline-none focus:border-wine transition-all text-sm text-ink">
            </div>
            <div>
                <label class="block font-bold text-ink mb-2 text-sm">Slug URL</label>
                <input type="text" id="edit_slug" name="slug" class="w-full px-4 py-3.5 border border-sand rounded-2xl bg-cream/30 focus:outline-none focus:border-wine transition-all text-sm font-mono text-ink">
            </div>
            <div>
                <label class="block font-bold text-ink mb-2 text-sm">Keterangan / Stok</label>
                <input type="text" id="edit_stok" name="stok_keterangan" class="w-full px-4 py-3.5 border border-sand rounded-2xl bg-cream/30 focus:outline-none focus:border-wine transition-all text-sm text-ink">
            </div>
            <div class="flex justify-end space-x-3 pt-4 border-t border-sand">
                <button type="button" onclick="closeModal('editModal')" class="px-5 py-3 rounded-xl border border-sand text-ink font-bold hover:bg-cream transition-all bg-stone-100">Batal</button>
                <button type="submit" class="bg-[#6B1D24] hover:bg-[#471015] text-white font-bold px-6 py-3 rounded-xl transition-all shadow-md text-xs uppercase tracking-wider">Perbarui Kategori</button>
            </div>
        </form>
    </div>
</div>

<!-- SCRIPT PENGATUR MODAL -->
<script>
    function openModal(modalId) {
        document.getElementById(modalId).classList.remove('hidden');
    }

    function closeModal(modalId) {
        document.getElementById(modalId).classList.add('hidden');
    }

    function openEditModal(id, name, slug) {
        const form = document.getElementById('editForm');
        form.action = `/panel/kategori/${id}`;
        document.getElementById('edit_nama_kategori').value = name;
        document.getElementById('edit_slug').value = slug;
        openModal('editModal');
    }
</script>
@endsection