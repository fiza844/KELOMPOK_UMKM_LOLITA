<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class SettingController extends Controller
{
    // 1. Menampilkan halaman profil pengguna
    public function profile()
    {
        return view('settings.profile', ['user' => auth()->user()]);
    }

    // 2. Memperbarui informasi profil pengguna (Nama & Email)
    public function updateProfile(Request $request)
    {
        $user = auth()->user();

        $request->validate([
            'name' => 'required|string|max:150',
            'email' => 'required|email|unique:users,email,' . $user->id,
        ]);

        $user->update($request->only('name', 'email'));

        return back()->with('success', 'Profil pengguna berhasil diperbarui!');
    }

    // 3. Menampilkan halaman pengaturan akun / ubah password
    public function account()
    {
        return view('settings.account', ['user' => auth()->user()]);
    }

    // 4. Memperbarui password akun
    public function updateAccount(Request $request)
    {
        $request->validate([
            'current_password' => 'required|current_password',
            'password' => 'required|string|min:6|confirmed',
        ]);

        $user = auth()->user();
        $user->update([
            'password' => Hash::make($request->password),
        ]);

        return back()->with('success', 'Kata sandi akun berhasil diperbarui!');
    }
}