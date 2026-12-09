<?php

namespace App\Http\Controllers;

use App\Models\CartOrder;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class CartController extends Controller
{
    private function parsePrice($value): float
    {
        if (is_null($value)) {
            return 0;
        }
        $cleaned = preg_replace('/[^0-9.]/', '', (string) $value);
        return is_numeric($cleaned) ? (float) $cleaned : 0;
    }

    private function getPriceByType(Product $product, string $priceType): float
    {
        return match ($priceType) {
            'sewa' => $this->parsePrice($product->harga_sewa),
            'grosir' => $this->parsePrice($product->harga_grosir),
            'retail_kemeja' => $this->parsePrice($product->harga_retail_kemeja),
            'grosir_kemeja' => $this->parsePrice($product->harga_grosir_kemeja),
            default => $this->parsePrice($product->harga_retail),
        };
    }

    private function getPriceLabel(string $priceType): string
    {
        return match ($priceType) {
            'sewa' => 'Sewa',
            'grosir' => 'Grosir',
            'retail_kemeja' => 'Retail Kemeja',
            'grosir_kemeja' => 'Grosir Kemeja',
            default => 'Retail',
        };
    }

    public function index()
    {
        $cart = session()->get('lolita_cart', []);
        $total = collect($cart)->sum('subtotal');

        return view('cart.index', compact('cart', 'total'));
    }

    public function add(Request $request, Product $product)
    {
        $validated = $request->validate([
            'qty' => 'nullable|integer|min:1',
            'price_type' => 'nullable|in:retail,grosir,sewa,retail_kemeja,grosir_kemeja',
        ]);

        $qty = $validated['qty'] ?? 1;
        $priceType = $validated['price_type'] ?? 'retail';
        $price = $this->getPriceByType($product, $priceType);

        if ($price <= 0) {
            $price = $this->parsePrice($product->harga_sewa)
                ?: $this->parsePrice($product->harga_retail)
                ?: $this->parsePrice($product->harga_grosir);
        }

        $cart = session()->get('lolita_cart', []);
        $key = $product->id . '_' . $priceType;

        if (isset($cart[$key])) {
            $cart[$key]['qty'] += $qty;
            $cart[$key]['subtotal'] = $cart[$key]['qty'] * $cart[$key]['price'];
        } else {
            $cart[$key] = [
                'key' => $key,
                'product_id' => $product->id,
                'kode_produk' => $product->kode_produk ?? '-',
                'nama_busana' => $product->nama_busana,
                'foto' => $product->foto ?? null,
                'price_type' => $priceType,
                'price_label' => $this->getPriceLabel($priceType),
                'price' => $price,
                'qty' => $qty,
                'subtotal' => $price * $qty,
            ];
        }

        session()->put('lolita_cart', $cart);

        return back()->with('success', 'Produk berhasil ditambahkan ke keranjang.');
    }

    public function update(Request $request, string $key)
    {
        $request->validate([
            'qty' => 'required|integer|min:1',
        ]);

        $cart = session()->get('lolita_cart', []);

        if (isset($cart[$key])) {
            $cart[$key]['qty'] = (int) $request->qty;
            $cart[$key]['subtotal'] = $cart[$key]['qty'] * $cart[$key]['price'];
            session()->put('lolita_cart', $cart);
        }

        return back()->with('success', 'Jumlah item diperbarui.');
    }

    public function remove(string $key)
    {
        $cart = session()->get('lolita_cart', []);

        if (isset($cart[$key])) {
            unset($cart[$key]);
            session()->put('lolita_cart', $cart);
        }

        return back()->with('success', 'Item dihapus dari keranjang.');
    }

    public function clear()
    {
        session()->forget('lolita_cart');
        return back()->with('success', 'Keranjang dikosongkan.');
    }

    public function checkoutWhatsapp(Request $request)
    {
        $cart = session()->get('lolita_cart', []);

        if (empty($cart)) {
            return back()->with('error', 'Keranjang masih kosong.');
        }

        $validated = $request->validate([
            'nama_pelanggan' => 'required|string|max:255',
            'no_hp' => 'required|string|max:50',
            'alamat' => 'nullable|string',
            'tanggal_sewa' => 'nullable|date',
            'tanggal_kembali' => 'nullable|date|after_or_equal:tanggal_sewa',
            'catatan' => 'nullable|string',
        ]);

        $totalHarga = collect($cart)->sum('subtotal');
        $kodePesanan = 'LTA-' . now()->format('Ymd') . '-' . strtoupper(Str::random(4));

        CartOrder::create([
            'kode_pesanan' => $kodePesanan,
            'user_id' => auth()->id(),
            'nama_pelanggan' => $validated['nama_pelanggan'],
            'no_hp' => $validated['no_hp'],
            'alamat' => $validated['alamat'] ?? null,
            'tanggal_sewa' => $validated['tanggal_sewa'] ?? null,
            'tanggal_kembali' => $validated['tanggal_kembali'] ?? null,
            'total_harga' => $totalHarga,
            'items' => array_values($cart),
            'catatan' => $validated['catatan'] ?? null,
            'status' => 'Dikirim ke WA',
        ]);

        // Ganti nomor WA admin di bawah dengan nomor toko Lolita (format 628xxxxxxxxxx)
        $adminWa = env('WHATSAPP_ADMIN_NUMBER', '6281234567890');

        $lines = [
            "Halo Toko Lolita, saya ingin memesan:",
            "Kode Pesanan: *{$kodePesanan}*",
            "Nama: {$validated['nama_pelanggan']}",
            "No. HP: {$validated['no_hp']}",
        ];

        if (!empty($validated['alamat'])) {
            $lines[] = "Alamat: {$validated['alamat']}";
        }
        if (!empty($validated['tanggal_sewa'])) {
            $lines[] = "Tanggal Sewa: {$validated['tanggal_sewa']}";
        }
        if (!empty($validated['tanggal_kembali'])) {
            $lines[] = "Tanggal Kembali: {$validated['tanggal_kembali']}";
        }

        $lines[] = "";
        $lines[] = "*Detail Pesanan:*";

        $no = 1;
        foreach ($cart as $item) {
            $hargaFmt = 'Rp ' . number_format((float) $item['price'], 0, ',', '.');
            $subFmt = 'Rp ' . number_format((float) $item['subtotal'], 0, ',', '.');
            $lines[] = "{$no}. {$item['nama_busana']} ({$item['price_label']})";
            $lines[] = "   {$item['qty']} x {$hargaFmt} = *{$subFmt}*";
            $no++;
        }

        $lines[] = "";
        $lines[] = "*Total Keseluruhan: Rp " . number_format($totalHarga, 0, ',', '.') . "*";

        if (!empty($validated['catatan'])) {
            $lines[] = "Catatan: {$validated['catatan']}";
        }

        $message = urlencode(implode("\n", $lines));
        $waUrl = "https://wa.me/{$adminWa}?text={$message}";

        session()->forget('lolita_cart');

        return redirect()->away($waUrl);
    }
}