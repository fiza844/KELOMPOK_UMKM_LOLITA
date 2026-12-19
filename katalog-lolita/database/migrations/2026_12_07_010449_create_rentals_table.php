<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('rentals')) {
            return;
        }

        Schema::create('rentals', function (Blueprint $table) {
            $table->id();
            $table->string('kode_sewa')->unique();

            if (Schema::hasTable('products')) {
                $table->foreignId('product_id')->constrained('products')->onDelete('cascade');
            } else {
                $table->unsignedBigInteger('product_id')->index();
            }

            $table->string('nama_pelanggan');
            $table->string('no_hp');
            $table->text('alamat')->nullable();
            $table->date('tanggal_sewa');
            $table->date('tanggal_kembali');
            $table->date('tanggal_dikembalikan')->nullable();
            $table->decimal('total_harga', 12, 2)->default(0);
            $table->enum('status_sewa', ['Sedang Disewa', 'Dikembalikan', 'Terlambat'])->default('Sedang Disewa');
            $table->text('catatan')->nullable();

            if (Schema::hasTable('users')) {
                $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            } else {
                $table->unsignedBigInteger('user_id')->nullable()->index();
            }

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('rentals');
    }
};