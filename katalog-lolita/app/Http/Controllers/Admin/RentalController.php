<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Rental;
use App\Models\Product;

class RentalController extends Controller
{
    // 1. Menampilkan daftar penyewaan aktif dan produk yang tersedia untuk disewa
    public function index()
    {
        $activeRentals = Rental::with('product')->where('status_sewa', '!=', 'Dikembalikan')->latest()->get();
        $availableProducts = Product::where('status_ketersediaan', 'Tersedia')->orderBy('nama_busana')->get();
        
        return view('admin.rentals.index', compact('activeRentals', 'availableProducts'));
    }

    // 2. Menyimpan data penyewaan baru dan mengubah status produk menjadi 'Sedang Disewa'
    public function store(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'nama_pelanggan' => 'required|string|max:150',
            'no_hp' => 'required|string|max:30',
            'tanggal_sewa' => 'required|date',
            'tanggal_kembali' => 'required|date|after_or_equal:tanggal_sewa',
        ]);

        // Simpan data penyewaan baru
        Rental::create([
            'product_id' => $request->product_id,
            'nama_pelanggan' => $request->nama_pelanggan,
            'no_hp' => $request->no_hp,
            'tanggal_sewa' => $request->tanggal_sewa,
            'tanggal_kembali' => $request->tanggal_kembali,
            'status_sewa' => 'Sedang Disewa',
        ]);

        // Update status ketersediaan busana menjadi 'Sedang Disewa'
        $product = Product::find($request->product_id);
        if ($product) {
            $product->update(['status_ketersediaan' => 'Sedang Disewa']);
        }

        return redirect()->route('panel.rentals.index')->with('success', 'Penyewaan busana berhasil dicatat!');
    }

    // 3. Menampilkan riwayat seluruh penyewaan
    public function history()
    {
        $rentals = Rental::with('product')->latest()->get();
        return view('admin.rentals.history', compact('rentals'));
    }

    // 4. Menampilkan status pengembalian
    public function returns()
    {
        $rentals = Rental::with('product')->where('status_sewa', '!=', 'Dikembalikan')->latest()->get();
        return view('admin.rentals.returns', compact('rentals'));
    }

    // 5. Memproses pengembalian busana (ubah status jadi Dikembalikan & produk jadi Tersedia)
    public function markReturned(Rental $rental)
    {
        $rental->update(['status_sewa' => 'Dikembalikan']);

        if ($rental->product) {
            $rental->product->update(['status_ketersediaan' => 'Tersedia']);
        }

        return redirect()->back()->with('success', 'Busana telah dikembalikan dan status kembali Tersedia.');
    }
}