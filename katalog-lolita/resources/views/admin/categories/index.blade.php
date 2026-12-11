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
        <div class="p-4 bg-rose-50 border border-rose-200 text-rose-700 text-xs font-bold rounded-2xl shadow-sm">
            ⚠️ {{ session('error') }}
        </div>
    @endif

    @if ($errors->any())
        <div class="p-4 bg-rose-50 border border-rose-200 text-rose-700 text-xs rounded-2xl">
            <ul class="list-disc pl-4 space-y-1 font-medium">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <!-- Header dengan Tombol Tambah di Kanan Atas -->
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center bg-white p-6 rounded-3xl border border-[#E8DEC8] shadow-sm gap-4">
        <div>
            <h3 class="font-serif text-xl font-bold text-[#6B1D24]">Daftar Seluruh Kategori</h3>
            <p class="text-xs text-stone-500 mt-0.5">Kelola kategori busana, ubah nama, atau hapus kategori dengan mudah.</p>
        </div>
        <button onclick="openModal('addModal')" type="button"
                class="bg-[#6B1D24] hover:bg-[#471015] text-[#FBF8F3] font-bold px-6 py-3.5 rounded-2xl transition-all shadow-lg text-xs uppercase tracking-wider flex items-center gap-2 cursor-pointer">
            <span>+ Tambah Kategori Baru</span>
        </button>
    </div>

    <!-- Tabel Daftar Kategori (Sesuai Kolom DB: id & nama_kategori) -->
    <div class="bg-white p-6 sm:p-8 rounded-3xl border border-[#E8DEC8] shadow-sm">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-xs">
                <thead>
                    <tr class="bg-[#FBF8F3] border-b border-[#E8DEC8] text-[#6B1D24] uppercase tracking-wider text-[11px]">
                        <th class="p-4 font-bold rounded-l-2xl w-16">No</th>
                        <th class="p-4 font-bold">Nama Kategori</th>
                        <th class="p-4 font-bold text-center">Jumlah Busana</th>
                        <th class="p-4 font-bold text-center rounded-r-2xl">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#F0E8D8]">
                    @forelse($categories as $index => $cat)
                        <tr class="hover:bg-[#FBF8F3]/70 transition-colors">
                            <td class="p-4 text-stone-500 font-semibold">{{ $index + 1 }}</td>
                            <td class="p-4 font-bold text-[#231F20] text-sm">{{ $cat->nama_kategori }}</td>
                            <td class="p-4 text-center">
                                <span class="bg-[#F3E5D0] text-[#6B1D24] font-bold px-3 py-1 rounded-full text-[11px]">
                                    {{ $cat->products_count ?? $cat->products()->count() }} Busana
                                </span>
                            </td>
                            <td class="p-4 text-center">
                                <div class="flex items-center justify-center gap-2">
                                    <!-- Tombol Edit -->
                                    <button type="button"
                                            data-id="{{ $cat->id }}"
                                            data-name="{{ $cat->nama_kategori }}"
                                            onclick="openEditModal(this)"
                                            class="bg-amber-500 hover:bg-amber-600 text-white font-bold px-3.5 py-2 rounded-xl transition-all shadow-sm text-xs cursor-pointer">
                                        ✏️ Edit
                                    </button>

                                    <!-- Tombol Hapus -->
                                    <form action="{{ route('panel.categories.destroy', $cat->id) }}" method="POST"
                                          onsubmit="return confirm('Yakin ingin menghapus kategori {{ addslashes($cat->nama_kategori) }}?')"
                                          class="inline-block">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                                class="bg-rose-600 hover:bg-rose-700 text-white font-bold px-3.5 py-2 rounded-xl transition-all shadow-sm text-xs cursor-pointer">
                                            🗑️ Hapus
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="p-10 text-center text-stone-500 font-medium">
                                Belum ada kategori busana yang ditambahkan.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>

<!-- MODAL TAMBAH KATEGORI -->
<div id="addModal" class="fixed inset-0 z-50 flex items-center justify-center bg-stone-950/60 backdrop-blur-sm hidden">
    <div class="bg-white rounded-3xl border border-[#E8DEC8] p-6 sm:p-8 max-w-md w-full mx-4 shadow-2xl space-y-6">
        <div class="flex justify-between items-center border-b border-[#E8DEC8] pb-4">
            <h3 class="font-serif text-lg font-bold text-[#6B1D24]">Tambah Kategori Baru</h3>
            <button onclick="closeModal('addModal')" type="button"
                    class="w-8 h-8 rounded-full bg-[#FBF8F3] hover:bg-[#6B1D24] text-stone-500 hover:text-white font-bold text-lg flex items-center justify-center transition cursor-pointer">
                &times;
            </button>
        </div>

        <form action="{{ route('panel.categories.store') }}" method="POST" class="space-y-4 text-xs font-medium">
            @csrf
            <div>
                <label for="add_nama_kategori" class="block font-bold text-[#231F20] mb-2 text-sm">
                    Nama Kategori <span class="text-[#6B1D24]">*</span>
                </label>
                <input type="text"
                       id="add_nama_kategori"
                       name="nama_kategori"
                       required
                       placeholder="Contoh: Baju ende, Kebaya, Kain tenun"
                       class="w-full px-4 py-3.5 border border-[#DEC9AC] rounded-2xl bg-[#FBF8F3] focus:outline-none focus:border-[#6B1D24] transition-all text-sm text-[#231F20]">
            </div>

            <div class="flex justify-end gap-3 pt-4 border-t border-[#E8DEC8]">
                <button type="button" onclick="closeModal('addModal')"
                        class="px-5 py-3 rounded-xl border border-[#DEC9AC] text-[#6B1D24] font-bold hover:bg-[#F3E5D0] transition-all bg-[#FBF8F3] cursor-pointer">
                    Batal
                </button>
                <button type="submit"
                        class="bg-[#6B1D24] hover:bg-[#471015] text-[#FBF8F3] font-bold px-6 py-3 rounded-xl transition-all shadow-md text-xs uppercase tracking-wider cursor-pointer">
                    Simpan Kategori
                </button>
            </div>
        </form>
    </div>
</div>

<!-- MODAL EDIT KATEGORI -->
<div id="editModal" class="fixed inset-0 z-50 flex items-center justify-center bg-stone-950/60 backdrop-blur-sm hidden">
    <div class="bg-white rounded-3xl border border-[#E8DEC8] p-6 sm:p-8 max-w-md w-full mx-4 shadow-2xl space-y-6">
        <div class="flex justify-between items-center border-b border-[#E8DEC8] pb-4">
            <h3 class="font-serif text-lg font-bold text-[#6B1D24]">Edit Kategori Busana</h3>
            <button onclick="closeModal('editModal')" type="button"
                    class="w-8 h-8 rounded-full bg-[#FBF8F3] hover:bg-[#6B1D24] text-stone-500 hover:text-white font-bold text-lg flex items-center justify-center transition cursor-pointer">
                &times;
            </button>
        </div>

        <form id="editForm" method="POST" class="space-y-4 text-xs font-medium">
            @csrf
            @method('PUT')
            <div>
                <label for="edit_nama_kategori" class="block font-bold text-[#231F20] mb-2 text-sm">
                    Nama Kategori <span class="text-[#6B1D24]">*</span>
                </label>
                <input type="text"
                       id="edit_nama_kategori"
                       name="nama_kategori"
                       required
                       class="w-full px-4 py-3.5 border border-[#DEC9AC] rounded-2xl bg-[#FBF8F3] focus:outline-none focus:border-[#6B1D24] transition-all text-sm text-[#231F20]">
            </div>

            <div class="flex justify-end gap-3 pt-4 border-t border-[#E8DEC8]">
                <button type="button" onclick="closeModal('editModal')"
                        class="px-5 py-3 rounded-xl border border-[#DEC9AC] text-[#6B1D24] font-bold hover:bg-[#F3E5D0] transition-all bg-[#FBF8F3] cursor-pointer">
                    Batal
                </button>
                <button type="submit"
                        class="bg-[#6B1D24] hover:bg-[#471015] text-[#FBF8F3] font-bold px-6 py-3 rounded-xl transition-all shadow-md text-xs uppercase tracking-wider cursor-pointer">
                    Perbarui Kategori
                </button>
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

    function openEditModal(button) {
        const id = button.getAttribute('data-id');
        const name = button.getAttribute('data-name');
        const form = document.getElementById('editForm');

        form.action = `{{ url('/panel/categories') }}/${id}`;
        document.getElementById('edit_nama_kategori').value = name;
        openModal('editModal');
    }
</script>
@endsection