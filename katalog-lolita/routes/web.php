<?php

use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Admin\RentalController;
use App\Http\Controllers\Admin\ReportController;
use App\Http\Controllers\Admin\SettingController;
use App\Http\Controllers\Admin\StaffAccountController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CatalogController;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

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
    $products = Product::with('category')->latest()->get();
    $categories = Category::all();

    return view('catalog.index', compact('products', 'categories'));
})->name('etalase.publik');


// =========================================================================
// 2. RUTE AUTENTIKASI MANDIRI (Login, CAPTCHA, Forgot Password, & Logout)
// =========================================================================
Route::get('/login', function () {
    if (session('lockout_time') && session('lockout_time') <= time()) {
        session()->forget(['lockout_time', 'captcha_attempts']);
    }

    if (session('lockout_time') && session('lockout_time') > time()) {
        return view('auth.login');
    }

    $captchaText = strtoupper(substr(md5(mt_rand()), 0, 6));
    session(['captcha_string' => $captchaText]);

    return view('auth.login', compact('captchaText'));
})->name('login');

Route::post('/login', function (Request $request) {
    if (session('lockout_time') && session('lockout_time') <= time()) {
        session()->forget(['lockout_time', 'captcha_attempts']);
    }

    if (session('lockout_time') && session('lockout_time') > time()) {
        return back()->withInput($request->only('email'));
    }

    $request->validate([
        'email' => 'required|email',
        'password' => 'required',
        'captcha' => 'required|string',
    ]);

    $sessionCaptcha = session('captcha_string');
    if (! $sessionCaptcha || strcasecmp(trim($request->captcha), $sessionCaptcha) !== 0) {
        $attempts = session('captcha_attempts', 0) + 1;

        if ($attempts >= 3) {
            session([
                'lockout_time' => time() + 900,
                'captcha_attempts' => 0,
            ]);
            session()->forget('captcha_string');

            return back()->withInput($request->only('email'));
        }

        $captchaText = strtoupper(substr(md5(mt_rand()), 0, 6));
        session([
            'captcha_attempts' => $attempts,
            'captcha_string' => $captchaText,
        ]);

        return back()->withErrors([
            'captcha' => "Kode CAPTCHA salah! Percobaan gagal: {$attempts} dari 3.",
        ])->withInput($request->only('email'));
    }

    $credentials = $request->only('email', 'password');

    if (Auth::attempt($credentials)) {
        $request->session()->regenerate();
        session()->forget(['captcha_attempts', 'lockout_time', 'captcha_string']);

        return redirect()->intended(route('panel.dashboard'));
    }

    session(['captcha_string' => strtoupper(substr(md5(mt_rand()), 0, 6))]);

    return back()->withErrors([
        'email' => 'Email atau kata sandi yang Anda masukkan salah.',
    ])->withInput($request->only('email'));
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
// 3. PANEL MANAJEMEN OWNER/ADMIN & STAFF (Dilindungi Middleware 'auth' & 'role')
// =========================================================================
Route::middleware(['auth', 'role:admin,owner,staff'])->prefix('panel')->name('panel.')->group(function () {

    // Dashboard Tunggal (Controller memilih view sesuai role)
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Manajemen Produk / Kelola Katalog
    Route::resource('products', ProductController::class);
    Route::get('products-availability', [ProductController::class, 'availability'])->name('products.availability');

    // Manajemen Penyewaan, Pengembalian & Riwayat
    Route::get('rentals', [RentalController::class, 'index'])->name('rentals.index');
    Route::post('rentals', [RentalController::class, 'store'])->name('rentals.store');
    Route::get('rentals-history', [RentalController::class, 'history'])->name('rentals.history');
    Route::get('rentals-returns', [RentalController::class, 'returns'])->name('rentals.returns');
    Route::patch('rentals/{rental}/return', [RentalController::class, 'processReturn'])->name('rentals.return.process');

    // Pengaturan Akun & Profil Pengguna
    Route::get('settings/profile', [SettingController::class, 'profile'])->name('settings.profile');
    Route::put('settings/profile', [SettingController::class, 'updateProfile'])->name('settings.profile.update');

    Route::get('settings/account', [SettingController::class, 'account'])->name('settings.account');
    Route::put('settings/account', [SettingController::class, 'updateAccount'])->name('settings.account.update');

    // Rute Khusus Admin / Owner (Kelola Staff, Kategori & Laporan)
    Route::middleware('role:admin,owner')->group(function () {
        Route::prefix('staff')->name('staff.')->group(function () {
            Route::get('/', [StaffAccountController::class, 'index'])->name('index');
            Route::post('/', [StaffAccountController::class, 'store'])->name('store');
            Route::put('/{user}', [StaffAccountController::class, 'update'])
                ->whereNumber('user')
                ->name('update');
            Route::delete('/{user}', [StaffAccountController::class, 'destroy'])
                ->whereNumber('user')
                ->name('destroy');
        });

        Route::resource('categories', CategoryController::class);

        Route::get('reports', [ReportController::class, 'index'])->name('reports.index');
        Route::get('reports/print', [ReportController::class, 'print'])->name('reports.print');
    });

});


// =========================================================================
// 4. KERANJANG, CHECKOUT WHATSAPP & FORM PENYEWAAN PUBLIK (Tanpa Login)
// =========================================================================
Route::prefix('keranjang')->name('cart.')->group(function () {
    Route::get('/', [CartController::class, 'index'])->name('index');
    Route::post('/tambah/{product}', [CartController::class, 'add'])
        ->whereNumber('product')
        ->name('add');
    Route::patch('/update/{key}', [CartController::class, 'update'])
        ->where('key', '[A-Za-z0-9_-]+')
        ->name('update');
    Route::delete('/hapus/{key}', [CartController::class, 'remove'])
        ->where('key', '[A-Za-z0-9_-]+')
        ->name('remove');
    Route::delete('/kosongkan', [CartController::class, 'clear'])->name('clear');
    Route::post('/checkout-wa', [CartController::class, 'checkoutWhatsapp'])->name('checkout.wa');
});

// Form Penyewaan dari Halaman Katalog (Publik, Tanpa Login)
Route::post('/sewa', [CatalogController::class, 'storeRental'])->name('catalog.rental.store');