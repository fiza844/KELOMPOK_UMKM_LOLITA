<?php

namespace App\Http\Controllers\Staff;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Category;
use App\Models\Rental;
use Illuminate\Support\Carbon;

class StaffDashboardController extends Controller
{
    public function index()
    {
        $totalKoleksi = Product::count();
        $busanaTersedia = Product::where('status_ketersediaan', 'Tersedia')->count();
        $busanaDisewa = Product::where('status_ketersediaan', 'Sedang Disewa')
            ->orWhere('status_ketersediaan', 'Disewa')->count();
        $busanaHabis = Product::whereIn('status_ketersediaan', ['Habis', 'Tidak Tersedia'])->count();
        $totalKategori = Category::count();
        $produkBaruBulanIni = Product::where('created_at', '>=', Carbon::now()->subDays(30))->count();

        $produkTerbaru = Product::with('category')->latest()->take(6)->get();
        $sedangDisewaList = Rental::with('product')->where('status_sewa', 'Sedang Disewa')->latest()->take(5)->get();
        $aktivitasTerakhir = Product::with('category')->latest('updated_at')->take(5)->get();

        $ringkasanKategori = Category::withCount('products')->orderByDesc('products_count')->take(6)->get();

        return view('staff.dashboard', compact(
            'totalKoleksi', 'busanaTersedia', 'busanaDisewa', 'busanaHabis',
            'totalKategori', 'produkBaruBulanIni', 'produkTerbaru',
            'sedangDisewaList', 'aktivitasTerakhir', 'ringkasanKategori'
        ));
    }
}