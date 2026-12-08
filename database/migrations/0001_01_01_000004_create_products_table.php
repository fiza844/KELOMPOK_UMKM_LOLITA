<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->string('kode_produk')->unique();
            $table->foreignId('category_id')->constrained('categories')->onDelete('cascade');
            $table->string('nama_busana');
            
            // Kolom harga dengan tipe string untuk mendukung format rentang (misal: 100000-180000)
            $table->string('harga_retail_kemeja')->nullable();
            $table->string('harga_grosir_kemeja')->nullable();
            $table->string('harga_retail')->nullable();
            $table->string('harga_grosir')->nullable();
            $table->string('harga_sewa')->nullable();
            
            $table->string('status_ketersediaan')->default('Tersedia');
            $table->string('foto')->nullable();
            $table->text('deskripsi')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};