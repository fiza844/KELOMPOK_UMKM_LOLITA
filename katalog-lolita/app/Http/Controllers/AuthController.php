<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class AuthController extends Controller
{
    public function showLoginForm()
    {
        if (session('lockout_time') && session('lockout_time') <= time()) {
            session()->forget(['lockout_time', 'failed_captcha_attempts']);
        }

        if (session('lockout_time') && session('lockout_time') > time()) {
            return view('auth.login');
        }

        $captchaText = strtoupper(Str::random(6));
        session(['captcha_string' => $captchaText]);

        return view('auth.login', ['captchaText' => $captchaText]);
    }

    public function login(Request $request)
    {
        if (session('lockout_time') && session('lockout_time') <= time()) {
            session()->forget(['lockout_time', 'failed_captcha_attempts']);
        }

        if (session('lockout_time') && session('lockout_time') > time()) {
            $sisaMenit = ceil((session('lockout_time') - time()) / 60);
            return back()
                ->withErrors(['captcha' => "Terlalu banyak percobaan gagal. Coba lagi dalam {$sisaMenit} menit."])
                ->withInput($request->only('email'));
        }

        $request->validate([
            'email' => 'required|email',
            'password' => 'required|string',
            'captcha' => 'required|string',
        ]);

        $sessionCaptcha = session('captcha_string');
        if (! $sessionCaptcha || strtoupper(trim($request->captcha)) !== strtoupper($sessionCaptcha)) {
            $failedAttempts = session('failed_captcha_attempts', 0) + 1;

            if ($failedAttempts >= 3) {
                session([
                    'lockout_time' => time() + 900,
                    'failed_captcha_attempts' => 0,
                ]);
                session()->forget('captcha_string');

                return back()
                    ->withErrors(['captcha' => 'Anda telah salah verifikasi CAPTCHA 3 kali. Login dikunci sementara selama 15 menit.'])
                    ->withInput($request->only('email'));
            }

            session([
                'failed_captcha_attempts' => $failedAttempts,
                'captcha_string' => strtoupper(Str::random(6)),
            ]);

            return back()
                ->withErrors(['captcha' => 'Kode verifikasi CAPTCHA salah! Silakan coba lagi.'])
                ->withInput($request->only('email'));
        }

        $credentials = [
            'email' => $request->email,
            'password' => $request->password,
        ];

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();
            session()->forget(['failed_captcha_attempts', 'lockout_time', 'captcha_string']);

            return redirect()->intended(route('panel.dashboard'));
        }

        session(['captcha_string' => strtoupper(Str::random(6))]);

        return back()
            ->withErrors(['email' => 'Email atau kata sandi yang Anda masukkan salah.'])
            ->withInput($request->only('email'));
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}