<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Category;

class CatalogController extends Controller
{
    public function index(Request $request)
    {
        // Mengambil semua produk beserta relasi kategorinya
        $products = Product::with('category')->latest()->get();
        
        // Mengambil seluruh kategori untuk navigasi jika diperlukan
        $categories = Category::all();

        return view('catalog.index', compact('products', 'categories'));
    }
}