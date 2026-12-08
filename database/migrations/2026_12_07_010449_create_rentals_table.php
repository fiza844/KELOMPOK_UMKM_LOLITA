<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('rentals', function (Blueprint $table) {
            $table->id();
            $table->string('kode_sewa')->unique();
            $table->foreignId('product_id')->constrained('products')->onDelete('cascade');
            $table->string('nama_pelanggan');
            $table->string('no_hp');
            $table->text('alamat')->nullable();
            $table->date('tanggal_sewa');
            $table->date('tanggal_kembali');
            $table->date('tanggal_dikembalikan')->nullable();
            $table->decimal('total_harga', 12, 2)->default(0);
            $table->enum('status_sewa', ['Sedang Disewa', 'Dikembalikan', 'Terlambat'])->default('Sedang Disewa');
            $table->text('catatan')->nullable();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('rentals');
    }
};