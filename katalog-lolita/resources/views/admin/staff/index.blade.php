@extends('layouts.panel')

@section('title', 'Kelola Akun Staff — Butik Lolita Ende')
@section('page_title', 'Kelola Akun Staff')

@section('content')
@php
    $staffList = $staffAccounts ?? ($staffs ?? collect());
@endphp

<div class="space-y-6">

    <!-- Notifikasi -->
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

    @if($errors->any())
        <div class="p-4 bg-rose-50 border border-rose-200 text-rose-700 text-xs rounded-2xl">
            <ul class="list-disc pl-4 space-y-1 font-medium">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <!-- Card 1: + Tambah Akun Staff Baru -->
    <div class="bg-white rounded-3xl border border-[#E8DEC8] p-6 sm:p-8 shadow-sm space-y-5">
        <div class="border-b border-[#F0E8D8] pb-4">
            <h3 class="font-serif text-lg sm:text-xl font-bold text-[#6B1D24]">+ Tambah Akun Staff Baru</h3>
            <p class="text-xs text-stone-500 mt-0.5">Buat akun staff operasional untuk membantu mengelola katalog dan penyewaan.</p>
        </div>

        <form action="{{ route('panel.staff.store') }}" method="POST" class="space-y-4 text-xs">
            @csrf

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
                <div>
                    <label for="add_name" class="block font-bold text-[#231F20] mb-1.5">
                        Nama Staff <span class="text-[#6B1D24]">*</span>
                    </label>
                    <input type="text"
                           id="add_name"
                           name="name"
                           value="{{ old('name') }}"
                           required
                           placeholder="Contoh: Staff Toko 2"
                           class="w-full px-4 py-2.5 rounded-xl border border-[#DEC9AC] bg-[#FBF8F3] text-xs text-[#231F20] focus:outline-none focus:border-[#6B1D24]">
                </div>

                <div>
                    <label for="add_email" class="block font-bold text-[#231F20] mb-1.5">
                        Email Login <span class="text-[#6B1D24]">*</span>
                    </label>
                    <input type="email"
                           id="add_email"
                           name="email"
                           value="{{ old('email') }}"
                           required
                           placeholder="staff2@lolitaende.com"
                           class="w-full px-4 py-2.5 rounded-xl border border-[#DEC9AC] bg-[#FBF8F3] text-xs text-[#231F20] focus:outline-none focus:border-[#6B1D24]">
                </div>

                <div>
                    <label for="add_password" class="block font-bold text-[#231F20] mb-1.5">
                        Password <span class="text-[#6B1D24]">*</span>
                    </label>
                    <input type="password"
                           id="add_password"
                           name="password"
                           required
                           minlength="6"
                           placeholder="Minimal 6 karakter"
                           class="w-full px-4 py-2.5 rounded-xl border border-[#DEC9AC] bg-[#FBF8F3] text-xs text-[#231F20] focus:outline-none focus:border-[#6B1D24]">
                </div>

                <div>
                    <label for="add_password_confirmation" class="block font-bold text-[#231F20] mb-1.5">
                        Konfirmasi Password <span class="text-[#6B1D24]">*</span>
                    </label>
                    <input type="password"
                           id="add_password_confirmation"
                           name="password_confirmation"
                           required
                           minlength="6"
                           placeholder="Ulangi password"
                           class="w-full px-4 py-2.5 rounded-xl border border-[#DEC9AC] bg-[#FBF8F3] text-xs text-[#231F20] focus:outline-none focus:border-[#6B1D24]">
                </div>
            </div>

            <div class="flex justify-end pt-2">
                <button type="submit"
                        class="bg-[#6B1D24] hover:bg-[#471015] text-[#FBF8F3] font-bold px-6 py-2.5 rounded-xl transition shadow-sm text-xs uppercase tracking-wider cursor-pointer">
                    Simpan Akun Staff
                </button>
            </div>
        </form>
    </div>

    <!-- Card 2: Daftar Akun Staff Terdaftar -->
    <div class="bg-white rounded-3xl border border-[#E8DEC8] p-6 sm:p-8 shadow-sm space-y-5">
        <div class="border-b border-[#F0E8D8] pb-4 flex flex-wrap items-center justify-between gap-2">
            <div>
                <h3 class="font-serif text-lg sm:text-xl font-bold text-[#6B1D24]">Daftar Akun Staff Terdaftar</h3>
                <p class="text-xs text-stone-500 mt-0.5">Kelola data login dan status akun staff yang aktif.</p>
            </div>
            <span class="bg-[#F3E5D0] text-[#6B1D24] font-bold px-3 py-1 rounded-full text-[11px]">
                {{ $staffList->count() }} Akun Staff
            </span>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-xs">
                <thead>
                    <tr class="bg-[#FBF8F3] border-b border-[#E8DEC8] text-[#6B1D24] uppercase tracking-wider text-[11px]">
                        <th class="py-3.5 px-4 font-bold rounded-l-xl w-14">No</th>
                        <th class="py-3.5 px-4 font-bold">Nama Staff</th>
                        <th class="py-3.5 px-4 font-bold">Email Login</th>
                        <th class="py-3.5 px-4 font-bold text-center w-28">Role</th>
                        <th class="py-3.5 px-4 font-bold text-right rounded-r-xl w-44">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#F0E8D8]">
                    @forelse($staffList as $index => $staff)
                        <tr class="hover:bg-[#FBF8F3]/70 transition">
                            <td class="py-3.5 px-4 text-stone-500 font-semibold">{{ $index + 1 }}</td>
                            <td class="py-3.5 px-4 font-bold text-[#231F20]">{{ $staff->name }}</td>
                            <td class="py-3.5 px-4 text-stone-600">{{ $staff->email }}</td>
                            <td class="py-3.5 px-4 text-center">
                                <span class="bg-[#F3E5D0] text-[#6B1D24] font-bold px-2.5 py-1 rounded-full text-[10px] uppercase">
                                    {{ $staff->role }}
                                </span>
                            </td>
                            <td class="py-3.5 px-4">
                                <div class="flex items-center justify-end gap-2">
                                    <button type="button"
                                            data-id="{{ $staff->id }}"
                                            data-name="{{ $staff->name }}"
                                            data-email="{{ $staff->email }}"
                                            onclick="openEditStaffModal(this)"
                                            class="px-3 py-1.5 rounded-lg bg-amber-500 hover:bg-amber-600 text-white font-bold text-[11px] transition cursor-pointer">
                                        Edit
                                    </button>

                                    <form action="{{ route('panel.staff.destroy', $staff->id) }}" method="POST"
                                          onsubmit="return confirm('Yakin ingin menghapus akun staff {{ addslashes($staff->name) }}?')"
                                          class="inline-block">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                                class="px-3 py-1.5 rounded-lg bg-rose-600 hover:bg-rose-700 text-white font-bold text-[11px] transition cursor-pointer">
                                            Hapus
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="py-10 text-center text-stone-500 font-medium">
                                Belum ada akun staff yang terdaftar.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>

<!-- MODAL EDIT AKUN STAFF -->
<div id="editStaffModal" class="fixed inset-0 z-50 flex items-center justify-center bg-stone-950/60 backdrop-blur-sm hidden">
    <div class="bg-white rounded-3xl border border-[#E8DEC8] p-6 sm:p-8 max-w-md w-full mx-4 shadow-2xl space-y-5">
        <div class="flex justify-between items-center border-b border-[#E8DEC8] pb-4">
            <h3 class="font-serif text-lg font-bold text-[#6B1D24]">Edit Akun Staff</h3>
            <button type="button" onclick="closeEditStaffModal()"
                    class="w-8 h-8 rounded-full bg-[#FBF8F3] hover:bg-[#6B1D24] text-stone-500 hover:text-white font-bold text-lg flex items-center justify-center transition cursor-pointer">
                &times;
            </button>
        </div>

        <form id="editStaffForm" method="POST" class="space-y-4 text-xs">
            @csrf
            @method('PUT')

            <div>
                <label for="edit_staff_name" class="block font-bold text-[#231F20] mb-1.5">
                    Nama Staff <span class="text-[#6B1D24]">*</span>
                </label>
                <input type="text"
                       id="edit_staff_name"
                       name="name"
                       required
                       class="w-full px-4 py-2.5 rounded-xl border border-[#DEC9AC] bg-[#FBF8F3] text-xs text-[#231F20] focus:outline-none focus:border-[#6B1D24]">
            </div>

            <div>
                <label for="edit_staff_email" class="block font-bold text-[#231F20] mb-1.5">
                    Email Login <span class="text-[#6B1D24]">*</span>
                </label>
                <input type="email"
                       id="edit_staff_email"
                       name="email"
                       required
                       class="w-full px-4 py-2.5 rounded-xl border border-[#DEC9AC] bg-[#FBF8F3] text-xs text-[#231F20] focus:outline-none focus:border-[#6B1D24]">
            </div>

            <div>
                <label for="edit_staff_password" class="block font-bold text-[#231F20] mb-1.5">
                    Password Baru (Opsional)
                </label>
                <input type="password"
                       id="edit_staff_password"
                       name="password"
                       minlength="6"
                       placeholder="Kosongkan jika tidak diubah"
                       class="w-full px-4 py-2.5 rounded-xl border border-[#DEC9AC] bg-[#FBF8F3] text-xs text-[#231F20] focus:outline-none focus:border-[#6B1D24]">
            </div>

            <div>
                <label for="edit_staff_password_confirmation" class="block font-bold text-[#231F20] mb-1.5">
                    Konfirmasi Password Baru
                </label>
                <input type="password"
                       id="edit_staff_password_confirmation"
                       name="password_confirmation"
                       minlength="6"
                       placeholder="Ulangi password baru"
                       class="w-full px-4 py-2.5 rounded-xl border border-[#DEC9AC] bg-[#FBF8F3] text-xs text-[#231F20] focus:outline-none focus:border-[#6B1D24]">
            </div>

            <div class="flex justify-end gap-3 pt-3 border-t border-[#E8DEC8]">
                <button type="button" onclick="closeEditStaffModal()"
                        class="px-4 py-2.5 rounded-xl border border-[#DEC9AC] bg-[#FBF8F3] text-[#6B1D24] font-bold cursor-pointer">
                    Batal
                </button>
                <button type="submit"
                        class="bg-[#6B1D24] hover:bg-[#471015] text-[#FBF8F3] font-bold px-5 py-2.5 rounded-xl shadow-sm text-xs uppercase tracking-wider cursor-pointer">
                    Update Akun
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    function openEditStaffModal(button) {
        const id = button.getAttribute('data-id');
        const name = button.getAttribute('data-name');
        const email = button.getAttribute('data-email');
        const form = document.getElementById('editStaffForm');

        form.action = `{{ url('/panel/staff') }}/${id}`;
        document.getElementById('edit_staff_name').value = name;
        document.getElementById('edit_staff_email').value = email;
        document.getElementById('edit_staff_password').value = '';
        document.getElementById('edit_staff_password_confirmation').value = '';
        document.getElementById('editStaffModal').classList.remove('hidden');
    }

    function closeEditStaffModal() {
        document.getElementById('editStaffModal').classList.add('hidden');
    }
</script>
@endsection