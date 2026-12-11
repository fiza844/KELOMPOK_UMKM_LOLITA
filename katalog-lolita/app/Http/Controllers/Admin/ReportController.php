<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use App\Models\Rental;

class ReportController extends Controller
{
    private function authorizeOwner(): void
    {
        $user = auth()->user();
        $isOwner = $user && (
            strtolower((string) ($user->role ?? '')) === 'owner'
            || (method_exists($user, 'isOwner') && $user->isOwner())
        );

        if (! $isOwner) {
            abort(403, 'Akses ditolak. Halaman ini khusus untuk Owner Butik.');
        }
    }

    /**
     * Menampilkan semua laporan butik secara terpusat dalam satu halaman.
     */
    public function index()
    {
        $this->authorizeOwner();

        $products = Product::with('category')->latest()->get();
        $rentals = Rental::with('product')->latest()->get();
        $categories = Category::withCount('products')->get();

        return view('admin.reports.index', compact('products', 'rentals', 'categories'));
    }

    /**
     * Fungsi untuk mencetak seluruh laporan gabungan.
     */
    public function print()
    {
        $this->authorizeOwner();

        $products = Product::with('category')->latest()->get();
        $rentals = Rental::with('product')->latest()->get();
        $categories = Category::withCount('products')->get();

        return view('admin.reports.print', compact('products', 'rentals', 'categories'));
    }
}