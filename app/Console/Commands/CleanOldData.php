<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Order;          // <-- Tambahkan baris ini
use App\Models\RentalRequest;  // <-- Tambahkan baris ini

class CleanOldData extends Command {
    protected $signature = 'db:clean-old-records';
    protected $description = 'Menghapus data pesanan atau penyewaan lama yang berumur lebih dari 6 bulan';

    public function handle() {
        $threshold = now()->subMonths(6);

        $countOrders = Order::where('created_at', '<', $threshold)->delete();
        $countRentals = RentalRequest::where('created_at', '<', $threshold)->delete();

        $this->info("Pembersihan berhasil! Menghapus {$countOrders} pesanan lama dan {$countRentals} pengajuan penyewaan lama.");
    }
}