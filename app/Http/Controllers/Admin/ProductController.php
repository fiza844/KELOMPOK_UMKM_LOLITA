<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Category;
use Illuminate\Support\Facades\File;

class ProductController extends Controller
{
    // 1. Menampilkan halaman daftar produk khusus panel admin
    public function index()
    {
        $products = Product::with('category')->latest()->get();
        $categories = Category::all(); 
        return view('admin.products.index', compact('products', 'categories'));
    }

    // 2. Menampilkan halaman status ketersediaan busana
    public function availability()
    {
        $products = Product::with('category')->latest()->get();
        return view('admin.products.availability', compact('products'));
    }

    // 3. Menampilkan form tambah produk (jika diakses via halaman terpisah)
    public function create()
    {
        $categories = Category::all(); 
        return view('admin.products.create', compact('categories'));
    }

    // 4. Menyimpan produk baru ke database (Proteksi harga untuk Staff)
    public function store(Request $request)
    {
        $isOwner = auth()->user()->role === 'owner' || (method_exists(auth()->user(), 'isOwner') && auth()->user()->isOwner());

        if (!$isOwner) {
            if ($request->filled('tarif_sewa_harian') || $request->filled('harga_eceran')) {
                abort(403, 'Staff tidak memiliki izin menetapkan atau mengubah harga busana.');
            }
        }

        $request->validate([
            'category_id' => 'required|exists:categories,id',
            'nama_busana' => 'required|string|max:255',
            'tarif_sewa_harian' => 'nullable|numeric',
            'harga_eceran' => 'nullable|numeric',
            'status_ketersediaan' => 'required|string',
            'foto_produk' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'deskripsi_bahan' => 'nullable|string',
        ]);

        $data = $request->all();

        if (!$isOwner) {
            $data['tarif_sewa_harian'] = 0;
            $data['harga_eceran'] = 0;
        }

        if ($request->hasFile('foto_produk')) {
            $file = $request->file('foto_produk');
            $filename = time() . '_' . $file->getClientOriginalName();
            
            // Pastikan folder tujuan tersedia
            $destinationPath = public_path('storage/products');
            if (!File::exists($destinationPath)) {
                File::makeDirectory($destinationPath, 0755, true, true);
            }

            $file->move($destinationPath, $filename);
            $data['foto_produk'] = 'products/' . $filename;
        }

        Product::create($data);

        return redirect()->route('panel.products.index')->with('success', 'Koleksi busana baru berhasil ditambahkan!');
    }

    // 5. Menampilkan form edit produk
    public function edit(Product $product)
    {
        $categories = Category::all();
        return view('admin.products.edit', compact('product', 'categories'));
    }

    // 6. Menyimpan perubahan data produk / Update
    public function update(Request $request, Product $product)
    {
        $isOwner = auth()->user()->role === 'owner' || (method_exists(auth()->user(), 'isOwner') && auth()->user()->isOwner());

        if (!$isOwner) {
            if ($request->filled('tarif_sewa_harian') || $request->filled('harga_eceran')) {
                abort(403, 'Staff tidak memiliki izin menetapkan atau mengubah harga busana.');
            }
        }

        $request->validate([
            'category_id' => 'required|exists:categories,id',
            'nama_busana' => 'required|string|max:255',
            'tarif_sewa_harian' => 'nullable|numeric',
            'harga_eceran' => 'nullable|numeric',
            'status_ketersediaan' => 'required|string',
            'foto_produk' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'deskripsi_bahan' => 'nullable|string',
        ]);

        $data = $request->all();

        if (!$isOwner) {
            unset($data['tarif_sewa_harian'], $data['harga_eceran']);
        }

        if ($request->hasFile('foto_produk')) {
            // Hapus foto lama jika ada
            if ($product->foto_produk && File::exists(public_path('storage/' . $product->foto_produk))) {
                File::delete(public_path('storage/' . $product->foto_produk));
            }

            $file = $request->file('foto_produk');
            $filename = time() . '_' . $file->getClientOriginalName();
            
            $destinationPath = public_path('storage/products');
            if (!File::exists($destinationPath)) {
                File::makeDirectory($destinationPath, 0755, true, true);
            }

            $file->move($destinationPath, $filename);
            $data['foto_produk'] = 'products/' . $filename;
        }

        $product->update($data);

        return redirect()->route('panel.products.index')->with('success', 'Koleksi busana berhasil diperbarui!');
    }

    // 7. Menghapus produk dari database
    public function destroy(Product $product)
    {
        if ($product->foto_produk && File::exists(public_path('storage/' . $product->foto_produk))) {
            File::delete(public_path('storage/' . $product->foto_produk));
        }

        $product->delete();

        return redirect()->route('panel.products.index')->with('success', 'Koleksi busana berhasil dihapus!');
    }
}