@extends('layouts.panel')

@section('title', 'Pengaturan Akun')
@section('page_title', 'Keamanan Akun')
@section('page_subtitle', 'Ubah kata sandi atau sandi akses akun panel Anda')

@section('content')
<div class="max-w-2xl mx-auto bg-white rounded-2xl border border-stone-200/80 shadow-sm p-6 sm:p-8">
    <div class="mb-6 pb-4 border-b border-stone-100">
        <h3 class="text-base font-bold text-stone-800">Ubah Kata Sandi</h3>
        <p class="text-xs text-stone-500 mt-0.5">Pastikan akun Anda menggunakan kata sandi yang aman dan tidak mudah ditebak</p>
    </div>

    @if(session('success'))
        <div class="mb-6 p-4 bg-emerald-50 border-l-4 border-emerald-600 text-emerald-800 text-sm rounded-r-xl flex items-center shadow-sm">
            <span>✅ {{ session('success') }}</span>
        </div>
    @endif

    <form action="{{ route('panel.settings.account.update') }}" method="POST" class="space-y-5">
        @csrf
        @method('PUT')

        <!-- Password Lama -->
        <div>
            <label class="block text-xs font-bold uppercase tracking-wider text-stone-600 mb-1.5">Kata Sandi Saat Ini *</label>
            <input type="password" name="current_password" required
                   class="w-full px-4 py-2.5 rounded-xl border border-stone-300 text-sm focus:outline-none focus:border-[#6b1d2f] focus:ring-1 focus:ring-[#6b1d2f]" placeholder="••••••••">
            @error('current_password') <span class="text-xs text-red-600 mt-1 block font-medium">{{ $message }}</span> @enderror
        </div>

        <!-- Password Baru -->
        <div>
            <label class="block text-xs font-bold uppercase tracking-wider text-stone-600 mb-1.5">Kata Sandi Baru *</label>
            <input type="password" name="password" required
                   class="w-full px-4 py-2.5 rounded-xl border border-stone-300 text-sm focus:outline-none focus:border-[#6b1d2f] focus:ring-1 focus:ring-[#6b1d2f]" placeholder="Minimal 6 karakter">
            @error('password') <span class="text-xs text-red-600 mt-1 block font-medium">{{ $message }}</span> @enderror
        </div>

        <!-- Konfirmasi Password Baru -->
        <div>
            <label class="block text-xs font-bold uppercase tracking-wider text-stone-600 mb-1.5">Konfirmasi Kata Sandi Baru *</label>
            <input type="password" name="password_confirmation" required
                   class="w-full px-4 py-2.5 rounded-xl border border-stone-300 text-sm focus:outline-none focus:border-[#6b1d2f] focus:ring-1 focus:ring-[#6b1d2f]" placeholder="Ulangi kata sandi baru">
        </div>

        <!-- Tombol Simpan -->
        <div class="flex items-center justify-end pt-4 border-t border-stone-100">
            <button type="submit" class="px-6 py-2.5 bg-[#6b1d2f] hover:bg-[#521523] text-white text-xs font-bold rounded-xl transition shadow-sm">
                Perbarui Kata Sandi
            </button>
        </div>
    </form>
</div>
@endsection