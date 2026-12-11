<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class ProductController extends Controller
{
    private function isOwner(): bool
    {
        $user = auth()->user();
        if (! $user) {
            return false;
        }

        return strtolower((string) ($user->role ?? '')) === 'owner'
            || (method_exists($user, 'isOwner') && $user->isOwner());
    }

    private function storeProductPhoto($file): string
    {
        $destinationPath = public_path('storage/products');
        if (! File::exists($destinationPath)) {
            File::makeDirectory($destinationPath, 0755, true, true);
        }

        $baseName = pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME);
        $safeSlug = Str::slug($baseName) ?: 'busana';
        $extension = strtolower($file->getClientOriginalExtension() ?: 'jpg');
        $filename = time() . '_' . Str::random(6) . '_' . $safeSlug . '.' . $extension;

        $file->move($destinationPath, $filename);

        return 'products/' . $filename;
    }

    private function deleteProductPhoto(?string $photoPath): void
    {
        if (! $photoPath) {
            return;
        }

        $cleanPath = ltrim($photoPath, '/');
        $cleanPath = preg_replace('#^(storage/|public/)#', '', $cleanPath);

        if (str_contains($cleanPath, 'AppData\\Local\\Temp') || preg_match('/^[a-zA-Z]:\\\\/', $cleanPath)) {
            return;
        }

        $fullPath = public_path('storage/' . $cleanPath);
        if (File::exists($fullPath)) {
            File::delete($fullPath);
        }
    }

    // 1. Menampilkan halaman daftar produk khusus panel admin
    public function index()
    {
        $products = Product::with('category')->latest()->get();
        $categories = Category::orderBy('nama_kategori')->get();

        return view('admin.products.index', compact('products', 'categories'));
    }

    // 2. Menampilkan halaman status ketersediaan busana
    public function availability(Request $request)
    {
        $statusFilter = $request->get('status');
        $query = Product::with('category')->orderBy('nama_busana');

        if (in_array($statusFilter, ['Tersedia', 'Disewa', 'Habis'], true)) {
            $query->where('status_ketersediaan', $statusFilter);
        }

        $products = $query->get();

        $counts = [
            'all' => Product::count(),
            'Tersedia' => Product::where('status_ketersediaan', 'Tersedia')->count(),
            'Disewa' => Product::where('status_ketersediaan', 'Disewa')->count(),
            'Habis' => Product::where('status_ketersediaan', 'Habis')->count(),
        ];

        return view('admin.products.availability', compact('products', 'counts', 'statusFilter'));
    }

    // 2b. Memperbarui status ketersediaan dari halaman availability
    public function updateAvailability(Request $request, Product $product)
    {
        $validated = $request->validate([
            'status_ketersediaan' => ['required', Rule::in(['Tersedia', 'Disewa', 'Habis'])],
        ]);

        $product->update([
            'status_ketersediaan' => $validated['status_ketersediaan'],
        ]);

        return back()->with('success', "Status ketersediaan \"{$product->nama_busana}\" diperbarui menjadi {$validated['status_ketersediaan']}.");
    }

    // 3. Menampilkan form tambah produk (jika diakses via halaman terpisah)
    public function create()
    {
        $categories = Category::orderBy('nama_kategori')->get();

        return view('admin.products.create', compact('categories'));
    }

    // 4. Menyimpan produk baru ke database (Proteksi harga untuk non-Owner)
    public function store(Request $request)
    {
        $isOwner = $this->isOwner();
        $priceFields = [
            'harga_sewa',
            'harga_retail',
            'harga_grosir',
            'harga_retail_kemeja',
            'harga_grosir_kemeja',
        ];

        if (! $isOwner) {
            foreach ($priceFields as $field) {
                if ($request->filled($field)) {
                    abort(403, 'Staff tidak memiliki izin menetapkan atau mengubah harga busana.');
                }
            }
        }

        $validated = $request->validate([
            'kode_produk' => ['required', 'string', 'max:100', 'unique:products,kode_produk'],
            'category_id' => ['required', 'exists:categories,id'],
            'nama_busana' => ['required', 'string', 'max:255'],
            'harga_sewa' => ['nullable', 'string', 'max:100'],
            'harga_retail' => ['nullable', 'string', 'max:100'],
            'harga_grosir' => ['nullable', 'string', 'max:100'],
            'harga_retail_kemeja' => ['nullable', 'string', 'max:100'],
            'harga_grosir_kemeja' => ['nullable', 'string', 'max:100'],
            'status_ketersediaan' => ['required', Rule::in(['Tersedia', 'Disewa', 'Habis'])],
            'foto' => ['nullable', 'image', 'mimes:jpeg,png,jpg,webp', 'max:2048'],
            'deskripsi' => ['nullable', 'string'],
        ]);

        if (! $isOwner) {
            foreach ($priceFields as $field) {
                $validated[$field] = null;
            }
        }

        if ($request->hasFile('foto')) {
            $validated['foto'] = $this->storeProductPhoto($request->file('foto'));
        }

        Product::create($validated);

        return redirect()
            ->route('panel.products.index')
            ->with('success', 'Koleksi busana baru berhasil ditambahkan!');
    }

    // 5. Menampilkan form edit produk
    public function edit(Product $product)
    {
        $categories = Category::orderBy('nama_kategori')->get();

        return view('admin.products.edit', compact('product', 'categories'));
    }

    // 6. Menyimpan perubahan data produk / Update
    public function update(Request $request, Product $product)
    {
        $isOwner = $this->isOwner();
        $priceFields = [
            'harga_sewa',
            'harga_retail',
            'harga_grosir',
            'harga_retail_kemeja',
            'harga_grosir_kemeja',
        ];

        if (! $isOwner) {
            foreach ($priceFields as $field) {
                if ($request->filled($field)) {
                    abort(403, 'Staff tidak memiliki izin menetapkan atau mengubah harga busana.');
                }
            }
        }

        $validated = $request->validate([
            'kode_produk' => ['required', 'string', 'max:100', Rule::unique('products', 'kode_produk')->ignore($product->id)],
            'category_id' => ['required', 'exists:categories,id'],
            'nama_busana' => ['required', 'string', 'max:255'],
            'harga_sewa' => ['nullable', 'string', 'max:100'],
            'harga_retail' => ['nullable', 'string', 'max:100'],
            'harga_grosir' => ['nullable', 'string', 'max:100'],
            'harga_retail_kemeja' => ['nullable', 'string', 'max:100'],
            'harga_grosir_kemeja' => ['nullable', 'string', 'max:100'],
            'status_ketersediaan' => ['required', Rule::in(['Tersedia', 'Disewa', 'Habis'])],
            'foto' => ['nullable', 'image', 'mimes:jpeg,png,jpg,webp', 'max:2048'],
            'deskripsi' => ['nullable', 'string'],
        ]);

        if (! $isOwner) {
            foreach ($priceFields as $field) {
                unset($validated[$field]);
            }
        }

        if ($request->hasFile('foto')) {
            $this->deleteProductPhoto($product->foto);
            $validated['foto'] = $this->storeProductPhoto($request->file('foto'));
        }

        $product->update($validated);

        return redirect()
            ->route('panel.products.index')
            ->with('success', 'Koleksi busana berhasil diperbarui!');
    }

    // 7. Menghapus produk dari database
    public function destroy(Product $product)
    {
        $this->deleteProductPhoto($product->foto);
        $product->delete();

        return redirect()
            ->route('panel.products.index')
            ->with('success', 'Koleksi busana berhasil dihapus!');
    }
}