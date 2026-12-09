<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Category;
use App\Http\Controllers\CatalogController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\RentalController;
use App\Http\Controllers\Admin\ReportController;
use App\Http\Controllers\Admin\SettingController;
use App\Http\Controllers\CartController;


/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// =========================================================================
// 1. KATALOG PUBLIK PELANGGAN (Halaman Utama / Beranda, Tanpa Login)
// =========================================================================
Route::get('/', [CatalogController::class, 'index'])->name('catalog.index');
Route::get('/busana/{product}', [CatalogController::class, 'show'])->name('catalog.show');

// Halaman Etalase Publik Alternatif (Opsional)
Route::get('/etalase-publik', function () {
    $products = Product::with('category')->get();
    $categories = Category::all();
    return view('catalog.index', compact('products', 'categories'));
})->name('etalase.publik');


// =========================================================================
// 2. RUTE AUTENTIKASI MANDIRI (Login, CAPTCHA, Forgot Password, & Logout)
// =========================================================================
Route::get('/login', function () {
    // Generate teks CAPTCHA dinamis untuk form login
    $captchaText = strtoupper(substr(md5(mt_rand()), 0, 6));
    session(['captcha_string' => $captchaText]);

    return view('auth.login', compact('captchaText'));
})->name('login');

Route::post('/login', function (Request $request) {
    // Cek apakah akun sedang dalam masa blokir 15 menit
    if (session('lockout_time') && session('lockout_time') > time()) {
        return back()->withInput();
    }

    // 1. Validasi input form
    $request->validate([
        'email' => 'required|email',
        'password' => 'required',
        'captcha' => 'required'
    ]);

    // 2. Validasi CAPTCHA & hitung percobaan gagal (maksimal 3x)
    if (strcasecmp($request->captcha, session('captcha_string')) !== 0) {
        $attempts = session('captcha_attempts', 0) + 1;
        session(['captcha_attempts' => $attempts]);

        if ($attempts >= 3) {
            session([
                'lockout_time' => time() + 900, // Blokir 15 menit (900 detik)
                'captcha_attempts' => 0
            ]);
            return back()->withInput();
        }

        return back()->withErrors([
            'captcha' => "Kode CAPTCHA salah! Percobaan gagal: {$attempts} dari 3."
        ])->withInput();
    }

    // Reset counter CAPTCHA jika kode sudah benar
    session()->forget(['captcha_attempts', 'lockout_time']);

    // 3. Verifikasi Email & Password ke database
    $credentials = $request->only('email', 'password');

    if (Auth::attempt($credentials)) {
        $request->session()->regenerate();
        return redirect()->intended(route('panel.dashboard'));
    }

    return back()->withErrors([
        'email' => 'Email atau kata sandi yang Anda masukkan salah.'
    ])->withInput();
})->name('login.submit');

Route::get('/forgot-password', function () {
    return view('auth.forgot-password');
})->name('password.request');

Route::post('/logout', function (Request $request) {
    Auth::logout();
    $request->session()->invalidate();
    $request->session()->regenerateToken();
    return redirect('/');
})->name('logout');


// =========================================================================
// 3. PANEL MANAJEMEN ADMIN (Dilindungi Middleware Auth & Prefix 'panel')
// =========================================================================
Route::middleware(['auth'])->prefix('panel')->name('panel.')->group(function () {

    // Dashboard Utama Admin
    Route::get('/dashboard', function () {
        return view('admin.dashboard');
    })->name('dashboard');

    // Manajemen Produk / Kelola Katalog Admin (Mengarah ke ProductController)
    Route::resource('products', ProductController::class);
    Route::get('products-availability', [ProductController::class, 'availability'])->name('products.availability');

    // Manajemen Kategori Busana
    Route::resource('categories', CategoryController::class);

    // Manajemen Penyewaan
    Route::get('rentals', [RentalController::class, 'index'])->name('rentals.index');
    Route::post('rentals', [RentalController::class, 'store'])->name('rentals.store');
    Route::get('rentals-history', [RentalController::class, 'history'])->name('rentals.history');
    Route::get('rentals-returns', [RentalController::class, 'returns'])->name('rentals.returns');

    // Laporan Butik (Analisis & Cetak)
    Route::get('reports', [ReportController::class, 'index'])->name('reports.index');
    Route::get('reports/print', [ReportController::class, 'print'])->name('reports.print');

    // Pengaturan Akun & Profil Pengguna
    Route::get('settings/profile', [SettingController::class, 'profile'])->name('settings.profile');
    Route::put('settings/profile', [SettingController::class, 'updateProfile'])->name('settings.profile.update');

    Route::get('settings/account', [SettingController::class, 'account'])->name('settings.account');
    Route::put('settings/account', [SettingController::class, 'updateAccount'])->name('settings.account.update');

});

// =========================================================================
// 4. untuk keranjang
// =========================================================================
Route::get('/keranjang', [CartController::class, 'index'])->name('cart.index');
Route::post('/keranjang/tambah/{product}', [CartController::class, 'add'])->name('cart.add');
Route::patch('/keranjang/update/{key}', [CartController::class, 'update'])->name('cart.update');
Route::delete('/keranjang/hapus/{key}', [CartController::class, 'remove'])->name('cart.remove');
Route::delete('/keranjang/kosongkan', [CartController::class, 'clear'])->name('cart.clear');
Route::post('/keranjang/checkout-wa', [CartController::class, 'checkoutWhatsapp'])->name('cart.checkout.wa');