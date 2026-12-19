<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class ProductController extends Controller
{
    private const NUMERIC_FIELDS = [
        'tarif_sewa',
        'harga_eceran',
        'harga_grosir',
        'min_grosir',
    ];

    private const LEGACY_SHIRT_FIELDS = [
        'harga_retail_kemeja',
        'harga_grosir_kemeja',
    ];

    private function isOwner(): bool
    {
        $user = auth()->user();
        if (! $user) {
            return false;
        }

        return strtolower((string) ($user->role ?? '')) === 'owner'
            || (method_exists($user, 'isOwner') && $user->isOwner());
    }

    private function isTarifSewaCategory($categoryId): bool
    {
        if (! $categoryId) {
            return false;
        }

        $category = Category::find($categoryId);
        if (! $category) {
            return false;
        }

        $nama = strtolower((string) ($category->nama_kategori ?? ''));

        return str_contains($nama, 'sewa gaun pengantin') || str_contains($nama, 'jas pengantin');
    }

    private function normalizeNumericOrDash(mixed $value): ?int
    {
        if ($value === null) {
            return null;
        }

        $trimmed = trim((string) $value);
        if ($trimmed === '' || $trimmed === '-') {
            return null;
        }

        $digitsOnly = preg_replace('/[^0-9]/', '', $trimmed);
        if ($digitsOnly === null || $digitsOnly === '') {
            return null;
        }

        return (int) $digitsOnly;
    }

    private function normalizeRequestInputs(Request $request): void
    {
        $merged = [];

        foreach (array_merge(self::NUMERIC_FIELDS, self::LEGACY_SHIRT_FIELDS) as $field) {
            if ($request->has($field)) {
                $merged[$field] = $this->normalizeNumericOrDash($request->input($field));
            }
        }

        if (! empty($merged)) {
            $request->merge($merged);
        }
    }

    private function storeProductPhoto($file): string
    {
        $baseName = pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME);
        $safeSlug = Str::slug($baseName) ?: 'busana';
        $extension = strtolower($file->getClientOriginalExtension() ?: 'jpg');
        $filename = time() . '_' . Str::random(6) . '_' . $safeSlug . '.' . $extension;

        // Simpan ke storage/app/public/products (akses publik via /storage/products/...)
        Storage::disk('public')->putFileAs('products', $file, $filename);

        return 'products/' . $filename;
    }

    private function deleteProductPhoto(?string $photoPath): void
    {
        if (! $photoPath) {
            return;
        }

        $normalized = str_replace('\\', '/', trim($photoPath));
        $cleanPath = ltrim($normalized, '/');
        $cleanPath = preg_replace('#^(storage/|public/)#', '', $cleanPath);

        if (
            str_contains(strtolower($cleanPath), 'appdata/local/temp')
            || str_contains(strtolower($cleanPath), '/temp/')
            || preg_match('/^[a-zA-Z]:\//', $cleanPath)
        ) {
            return;
        }

        if (Storage::disk('public')->exists($cleanPath)) {
            Storage::disk('public')->delete($cleanPath);
        }
    }

    private function prepareProductPayload(Request $request, array $validated, bool $isOwner): array
    {
        $allPriceAndGrosirFields = array_merge(self::NUMERIC_FIELDS, self::LEGACY_SHIRT_FIELDS);

        if (! $isOwner) {
            foreach ($allPriceAndGrosirFields as $field) {
                $rawVal = $request->input($field);
                if ($rawVal !== null && trim((string) $rawVal) !== '' && trim((string) $rawVal) !== '-') {
                    abort(403, 'Staff tidak memiliki izin menetapkan atau mengubah harga busana.');
                }
            }
        }

        // Fallback jika form masih mengirim field lama kemeja
        if (($validated['harga_grosir'] ?? null) === null && ($validated['harga_grosir_kemeja'] ?? null) !== null) {
            $validated['harga_grosir'] = $validated['harga_grosir_kemeja'];
        }

        if (($validated['harga_eceran'] ?? null) === null && ($validated['harga_retail_kemeja'] ?? null) !== null) {
            $validated['harga_eceran'] = $validated['harga_retail_kemeja'];
        }

        // Tarif sewa hanya berlaku untuk kategori sewa gaun pengantin & jas pengantin
        if (! $this->isTarifSewaCategory($validated['category_id'] ?? null)) {
            $validated['tarif_sewa'] = null;
        }

        if (! $isOwner) {
            foreach (self::NUMERIC_FIELDS as $column) {
                $validated[$column] = null;
            }
        }

        unset($validated['harga_retail_kemeja'], $validated['harga_grosir_kemeja']);

        return $validated;
    }

    private function validationRules(?int $ignoreId = null, bool $isOwner = true, $categoryId = null): array
    {
        $kodeRule = Rule::unique('products', 'kode_produk');
        if ($ignoreId !== null) {
            $kodeRule = $kodeRule->ignore($ignoreId);
        }

        $tarifSewaRule = ($isOwner && $this->isTarifSewaCategory($categoryId))
            ? ['nullable', 'integer', 'min:0']
            : ['nullable', 'integer', 'min:0'];

        return [
            'kode_produk' => ['required', 'string', 'max:100', $kodeRule],
            'category_id' => ['required', 'exists:categories,id'],
            'nama_busana' => ['required', 'string', 'max:255'],
            'tarif_sewa' => $tarifSewaRule,
            'harga_eceran' => ['nullable', 'integer', 'min:0'],
            'harga_grosir' => ['nullable', 'integer', 'min:0'],
            'min_grosir' => ['nullable', 'integer', 'min:0'],
            'harga_retail_kemeja' => ['nullable', 'integer', 'min:0'],
            'harga_grosir_kemeja' => ['nullable', 'integer', 'min:0'],
            'status_ketersediaan' => ['required', Rule::in(['Tersedia', 'Disewa', 'Habis'])],
            'foto' => [$ignoreId === null ? 'required' : 'nullable', 'image', 'mimes:jpeg,png,jpg,webp', 'max:2048'],
            'deskripsi' => ['nullable', 'string'],
        ];
    }

    private function validationMessages(): array
    {
        return [
            'required' => 'Lengkapi formnya: :attribute wajib diisi.',
            'integer' => 'Lengkapi formnya: :attribute harus berupa angka atau tanda "-".',
            'min' => 'Lengkapi formnya: :attribute minimal :min.',
            'image' => 'Lengkapi formnya: :attribute harus berupa file gambar.',
            'mimes' => 'Lengkapi formnya: format :attribute harus jpeg, png, jpg, atau webp.',
            'max' => 'Lengkapi formnya: ukuran atau panjang :attribute melebihi batas.',
            'unique' => ':attribute sudah terdaftar.',
            'exists' => 'Lengkapi formnya: :attribute tidak valid.',
        ];
    }

    public function index()
    {
        $products = Product::with('category')->latest()->get();
        $categories = Category::orderBy('nama_kategori')->get();

        return view('admin.products.index', compact('products', 'categories'));
    }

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

    public function updateAvailability(Request $request, Product $product)
    {
        $this->normalizeRequestInputs($request);

        $validated = $request->validate([
            'status_ketersediaan' => ['required', Rule::in(['Tersedia', 'Disewa', 'Habis'])],
        ], $this->validationMessages());

        $product->update([
            'status_ketersediaan' => $validated['status_ketersediaan'],
        ]);

        return back()->with('success', "Status ketersediaan \"{$product->nama_busana}\" diperbarui menjadi {$validated['status_ketersediaan']}.");
    }

    public function create()
    {
        $categories = Category::orderBy('nama_kategori')->get();

        return view('admin.products.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $this->normalizeRequestInputs($request);

        $isOwner = $this->isOwner();
        $validated = $request->validate(
            $this->validationRules(null, $isOwner, $request->input('category_id')),
            $this->validationMessages()
        );
        $payload = $this->prepareProductPayload($request, $validated, $isOwner);

        if ($request->hasFile('foto')) {
            $payload['foto'] = $this->storeProductPhoto($request->file('foto'));
        }

        Product::create($payload);

        return redirect()
            ->route('panel.products.index')
            ->with('success', 'Koleksi busana baru berhasil ditambahkan!');
    }

    public function edit(Product $product)
    {
        $categories = Category::orderBy('nama_kategori')->get();

        return view('admin.products.edit', compact('product', 'categories'));
    }

    public function update(Request $request, Product $product)
    {
        $this->normalizeRequestInputs($request);

        $isOwner = $this->isOwner();
        $validated = $request->validate(
            $this->validationRules($product->id, $isOwner, $request->input('category_id')),
            $this->validationMessages()
        );
        $payload = $this->prepareProductPayload($request, $validated, $isOwner);

        if ($request->hasFile('foto')) {
            $this->deleteProductPhoto($product->foto);
            $payload['foto'] = $this->storeProductPhoto($request->file('foto'));
        } else {
            unset($payload['foto']);
        }

        $product->update($payload);

        return redirect()
            ->route('panel.products.index')
            ->with('success', 'Koleksi busana berhasil diperbarui!');
    }

    public function destroy(Product $product)
    {
        $this->deleteProductPhoto($product->foto);
        $product->delete();

        return redirect()
            ->route('panel.products.index')
            ->with('success', 'Koleksi busana berhasil dihapus!');
    }
}