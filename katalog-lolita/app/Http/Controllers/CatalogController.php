<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use App\Models\Rental;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class CatalogController extends Controller
{
    public function index()
    {
        $products = Product::with('category')->latest()->get();
        $categories = Category::all();

        return view('catalog.index', compact('products', 'categories'));
    }

    public function show(Product $product)
    {
        $product->load('category');

        return view('catalog.show', compact('product'));
    }

    public function storeRental(Request $request)
    {
        $request->validate([
            'jenis_busana' => 'required|in:Jas Pengantin,Gaun Pengantin',
            'nama_pelanggan' => 'required|string|max:255',
            'no_hp' => 'required|string|max:30',
            'tanggal_sewa' => 'required|date',
            'tanggal_kembali' => 'required|date|after_or_equal:tanggal_sewa',
        ]);

        do {
            $kodeSewa = 'SEW-' . now()->format('Ymd') . '-' . strtoupper(Str::random(4));
        } while (Rental::where('kode_sewa', $kodeSewa)->exists());

        // Cari produk yang cocok; jika tidak ada, gunakan produk yang tersedia atau produk pertama sebagai fallback agar product_id tidak null
        $product = Product::where('nama_busana', 'like', '%' . $request->jenis_busana . '%')
            ->orWhereHas('category', function ($q) use ($request) {
                $q->where('nama_kategori', 'like', '%' . $request->jenis_busana . '%');
            })
            ->first()
            ?? Product::where('status_ketersediaan', '!=', 'Sedang Disewa')->first()
            ?? Product::first();

        if (! $product) {
            return back()
                ->withInput()
                ->with('error', 'Belum ada data produk di database. Tambahkan minimal satu produk di panel terlebih dahulu.');
        }

        DB::transaction(function () use ($request, $kodeSewa, $product) {
            Rental::create([
                'kode_sewa' => $kodeSewa,
                'product_id' => $product->id,
                'nama_pelanggan' => $request->nama_pelanggan . ' (' . $request->jenis_busana . ')',
                'no_hp' => $request->no_hp,
                'tanggal_sewa' => $request->tanggal_sewa,
                'tanggal_kembali' => $request->tanggal_kembali,
                'status_sewa' => 'Sedang Disewa',
            ]);

            $product->update([
                'status_ketersediaan' => 'Sedang Disewa',
            ]);
        });

        return back()->with('success', "Pengajuan sewa {$request->jenis_busana} berhasil dikirim! Kode sewa Anda: {$kodeSewa}.");
    }
}