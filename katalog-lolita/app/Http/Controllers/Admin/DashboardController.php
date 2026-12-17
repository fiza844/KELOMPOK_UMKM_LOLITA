<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CartOrder;
use App\Models\Category;
use App\Models\Product;
use App\Models\Rental;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $role = strtolower(trim((string) ($request->user()?->role ?? 'staff')));

        $totalKoleksi = Product::count();
        $busanaTersedia = Product::where('status_ketersediaan', 'Tersedia')->count();
        $busanaDisewa = Product::whereIn('status_ketersediaan', ['Sedang Disewa', 'Disewa'])->count();
        $busanaHabis = Product::whereIn('status_ketersediaan', ['Habis', 'Tidak Tersedia'])->count();
        $totalKategori = Category::count();
        $produkBaruBulanIni = Product::where('created_at', '>=', Carbon::now()->subDays(30))->count();
        $totalPesananKeranjang = CartOrder::count();

        $produkTerbaru = Product::with('category')->latest()->take(6)->get();
        $sedangDisewaList = Rental::with('product')->where('status_sewa', 'Sedang Disewa')->latest()->take(5)->get();
        $aktivitasTerakhir = Product::with('category')->latest('updated_at')->take(5)->get();
        $ringkasanKategori = Category::withCount('products')->orderByDesc('products_count')->take(6)->get();

        $data = compact(
            'role',
            'totalKoleksi',
            'busanaTersedia',
            'busanaDisewa',
            'busanaHabis',
            'totalKategori',
            'produkBaruBulanIni',
            'totalPesananKeranjang',
            'produkTerbaru',
            'sedangDisewaList',
            'aktivitasTerakhir',
            'ringkasanKategori'
        );

        if ($role === 'owner') {
            return view('admin.dashboard', $data);
        }

        return view('staff.dashboard', $data);
    }
}
