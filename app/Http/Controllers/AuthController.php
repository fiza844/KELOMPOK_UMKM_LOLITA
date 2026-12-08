<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;

class AuthController extends Controller
{
    /**
     * Menampilkan halaman login dengan menghasilkan teks CAPTCHA acak.
     */
    public function showLoginForm()
    {
        // Jika waktu blokir sudah kedaluwarsa dari waktu sekarang, bersihkan sesi lockout
        if (session('lockout_time') && session('lockout_time') <= time()) {
            session()->forget(['lockout_time', 'failed_captcha_attempts']);
        }

        // Jika sedang dalam masa lockout yang aktif
        if (session('lockout_time') && session('lockout_time') > time()) {
            return view('auth.login');
        }

        // Buat string acak untuk CAPTCHA (6 karakter)
        $captchaText = strtoupper(substr(md5(mt_rand()), 0, 6));
        session(['captcha_string' => $captchaText]);

        return view('auth.login', ['captchaText' => $captchaText]);
    }

    /**
     * Proses autentikasi login dan pemeriksaan CAPTCHA serta sistem blokir.
     */
    public function login(Request $request)
    {
        // Validasi input form dasar
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
            'captcha' => 'required|string',
        ]);

        // 1. Cek Validasi CAPTCHA (Tidak peduli huruf besar/kecil)
        $sessionCaptcha = session('captcha_string');
        if (!$sessionCaptcha || strtoupper($request->captcha) !== strtoupper($sessionCaptcha)) {
            
            // Tambah counter kesalahan CAPTCHA di sesi
            $failedAttempts = session('failed_captcha_attempts', 0) + 1;
            session(['failed_captcha_attempts' => $failedAttempts]);

            // Jika sudah salah 3 kali, aktifkan lockout tepat selama 15 menit (900 detik)
            if ($failedAttempts >= 3) {
                $lockoutTime = time() + 900; // 900 detik = 15 menit ke depan
                session(['lockout_time' => $lockoutTime]);
                session()->forget('failed_captcha_attempts');

                return back()->withErrors(['captcha' => 'Anda telah salah verifikasi CAPTCHA 3 kali. Akun dikunci sementara.']);
            }

            return back()->withErrors(['captcha' => 'Kode verifikasi CAPTCHA salah! Silakan coba lagi.'])->withInput();
        }

        // 2. Cek Proses Kredensial Login (Email & Password)
        $credentials = $request->only('email', 'password');

        if (Auth::attempt($credentials)) {
            // Jika login sukses, bersihkan seluruh data sesi keamanan yang terkait lockout & captcha
            $request->session()->regenerate();
            session()->forget(['failed_captcha_attempts', 'lockout_time', 'captcha_string']);

            return redirect()->intended('/panel/dashboard');
        }

        // Jika login gagal (email atau password salah)
        return back()->withErrors(['email' => 'Email atau kata sandi yang Anda masukkan salah.'])->withInput();
    }

    /**
     * Proses keluar (logout) dari panel.
     */
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}