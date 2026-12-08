<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Rental;
use App\Models\Category;

class ReportController extends Controller
{
    /**
     * Menampilkan semua laporan butik secara terpusat dalam satu halaman.
     */
    public function index()
    {
        // Pengecekan keamanan manual di dalam controller
        $user = auth()->user();
        $isOwner = $user && ($user->role === 'owner' || (method_exists($user, 'isOwner') && $user->isOwner()));
        
        if (!$isOwner) {
            abort(403, 'Akses ditolak. Halaman ini khusus untuk Owner Butik.');
        }

        $products = Product::with('category')->latest()->get();
        $rentals = Rental::with('product', 'user')->latest()->get();
        $categories = Category::withCount('products')->get();

        return view('admin.reports.index', compact('products', 'rentals', 'categories'));
    }

    /**
     * Fungsi untuk mencetak seluruh laporan gabungan.
     */
    public function print()
    {
        $user = auth()->user();
        $isOwner = $user && ($user->role === 'owner' || (method_exists($user, 'isOwner') && $user->isOwner()));
        
        if (!$isOwner) {
            abort(403, 'Akses ditolak. Halaman ini khusus untuk Owner Butik.');
        }

        $products = Product::with('category')->latest()->get();
        $rentals = Rental::with('product', 'user')->latest()->get();
        
        return view('admin.reports.print', compact('products', 'rentals'));
    }
}