<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Rental;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class RentalController extends Controller
{
    public function index()
    {
        $activeRentals = Rental::with('product')
            ->where('status_sewa', 'Sedang Disewa')
            ->latest()
            ->get();

        $rentals = $activeRentals;

        $products = Product::latest()->get();

        $availableProducts = Product::where('status_ketersediaan', '!=', 'Sedang Disewa')
            ->orWhereNull('status_ketersediaan')
            ->latest()
            ->get();

        return view('admin.rentals.index', compact('activeRentals', 'rentals', 'products', 'availableProducts'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'nama_pelanggan' => 'required|string|max:255',
            'no_hp' => 'required|string|max:30',
            'tanggal_sewa' => 'required|date',
            'tanggal_kembali' => 'required|date|after_or_equal:tanggal_sewa',
        ]);

        do {
            $kodeSewa = 'SEW-' . now()->format('Ymd') . '-' . strtoupper(Str::random(4));
        } while (Rental::where('kode_sewa', $kodeSewa)->exists());

        DB::transaction(function () use ($request, $kodeSewa) {
            Rental::create([
                'kode_sewa' => $kodeSewa,
                'product_id' => $request->product_id,
                'nama_pelanggan' => $request->nama_pelanggan,
                'no_hp' => $request->no_hp,
                'tanggal_sewa' => $request->tanggal_sewa,
                'tanggal_kembali' => $request->tanggal_kembali,
                'status_sewa' => 'Sedang Disewa',
            ]);

            $product = Product::find($request->product_id);
            if ($product) {
                $product->update([
                    'status_ketersediaan' => 'Sedang Disewa',
                ]);
            }
        });

        return redirect()
            ->route('panel.rentals.index')
            ->with('success', "Penyewaan berhasil disimpan dengan kode {$kodeSewa}.");
    }

    public function history()
    {
        $rentals = Rental::with('product')
            ->where('status_sewa', '!=', 'Sedang Disewa')
            ->latest()
            ->get();

        return view('admin.rentals.history', compact('rentals'));
    }

    public function returns()
    {
        $activeRentals = Rental::with('product')
            ->where('status_sewa', 'Sedang Disewa')
            ->latest()
            ->get();

        $rentals = $activeRentals;

        return view('admin.rentals.returns', compact('activeRentals', 'rentals'));
    }

    public function processReturn(Rental $rental)
    {
        if ($rental->status_sewa === 'Dikembalikan') {
            return redirect()
                ->route('panel.rentals.index')
                ->with('success', "Penyewaan {$rental->kode_sewa} sudah tercatat dikembalikan sebelumnya.");
        }

        DB::transaction(function () use ($rental) {
            $rental->update([
                'status_sewa' => 'Dikembalikan',
            ]);

            $product = $rental->product ?? Product::find($rental->product_id);
            if ($product) {
                $product->update([
                    'status_ketersediaan' => 'Tersedia',
                ]);
            }
        });

        return redirect()
            ->route('panel.rentals.index')
            ->with('success', "Busana untuk kode sewa {$rental->kode_sewa} telah dikembalikan.");
    }
}