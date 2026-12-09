<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('cart_orders', function (Blueprint $table) {
            $table->id();
            $table->string('kode_pesanan')->unique();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->string('nama_pelanggan');
            $table->string('no_hp');
            $table->text('alamat')->nullable();
            $table->date('tanggal_sewa')->nullable();
            $table->date('tanggal_kembali')->nullable();
            $table->decimal('total_harga', 12, 2)->default(0);
            $table->json('items');
            $table->text('catatan')->nullable();
            $table->string('status')->default('Dikirim ke WA');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('cart_orders');
    }
};