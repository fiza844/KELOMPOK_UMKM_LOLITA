@extends('layouts.panel')

@section('title', 'Profil Pengguna')
@section('page_title', 'Profil Pengguna')
@section('page_subtitle', 'Kelola informasi profil dan identitas akun Anda')

@section('content')
<div class="max-w-2xl mx-auto bg-white rounded-2xl border border-stone-200/80 shadow-sm p-6">
    <div class="mb-6">
        <h3 class="text-base font-bold text-stone-800">Informasi Profil</h3>
        <p class="text-xs text-stone-500">Perbarui nama dan alamat email akun Anda</p>
    </div>

    @if(session('success'))
        <div class="mb-4 p-4 bg-emerald-50 border-l-4 border-emerald-600 text-emerald-800 text-sm rounded-r-xl">
            ✅ {{ session('success') }}
        </div>
    @endif

    <form action="{{ route('panel.settings.profile.update') }}" method="POST" class="space-y-4">
        @csrf
        @method('PUT')

        <!-- Nama -->
        <div>
            <label class="block text-xs font-bold uppercase tracking-wider text-stone-600 mb-1">Nama Lengkap *</label>
            <input type="text" name="name" value="{{ old('name', $user->name) }}" required
                   class="w-full px-3 py-2.5 rounded-xl border border-stone-300 text-sm focus:outline-none focus:border-[#6b1d2f]">
            @error('name') <span class="text-xs text-red-600 mt-1 block">{{ $message }}</span> @enderror
        </div>

        <!-- Email -->
        <div>
            <label class="block text-xs font-bold uppercase tracking-wider text-stone-600 mb-1">Alamat Email *</label>
            <input type="email" name="email" value="{{ old('email', $user->email) }}" required
                   class="w-full px-3 py-2.5 rounded-xl border border-stone-300 text-sm focus:outline-none focus:border-[#6b1d2f]">
            @error('email') <span class="text-xs text-red-600 mt-1 block">{{ $message }}</span> @enderror
        </div>

        <!-- Role -->
        <div>
            <label class="block text-xs font-bold uppercase tracking-wider text-stone-600 mb-1">Peran / Hak Akses</label>
            <input type="text" value="{{ ucfirst($user->role) }}" disabled
                   class="w-full px-3 py-2.5 rounded-xl border border-stone-200 bg-stone-100 text-stone-500 text-sm cursor-not-allowed">
        </div>

        <!-- Tombol Simpan -->
        <div class="flex items-center justify-end pt-4 border-t border-stone-100">
            <button type="submit" class="px-5 py-2.5 bg-[#6b1d2f] hover:bg-[#521523] text-white text-xs font-bold rounded-xl transition shadow-sm">
                Simpan Perubahan
            </button>
        </div>
    </form>
</div>
@endsection