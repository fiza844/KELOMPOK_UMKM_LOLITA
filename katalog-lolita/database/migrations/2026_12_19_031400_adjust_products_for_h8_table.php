<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('products')) {
            Schema::create('products', function (Blueprint $table) {
                $table->id();
                $table->string('kode_produk')->unique();

                if (Schema::hasTable('categories')) {
                    $table->foreignId('category_id')->nullable()->constrained('categories')->nullOnDelete();
                } else {
                    $table->unsignedBigInteger('category_id')->nullable()->index();
                }

                $table->string('nama_busana');
                $table->unsignedBigInteger('harga_eceran')->nullable();
                $table->unsignedBigInteger('harga_grosir')->nullable();
                $table->unsignedInteger('min_grosir')->nullable();
                $table->unsignedBigInteger('tarif_sewa')->nullable();
                $table->string('status_ketersediaan')->default('Tersedia');
                $table->string('foto')->nullable();
                $table->text('deskripsi')->nullable();
                $table->timestamps();
            });

            return;
        }

        Schema::table('products', function (Blueprint $table) {
            if (Schema::hasColumn('products', 'harga_retail') && ! Schema::hasColumn('products', 'harga_eceran')) {
                $table->renameColumn('harga_retail', 'harga_eceran');
            }

            if (Schema::hasColumn('products', 'harga_sewa') && ! Schema::hasColumn('products', 'tarif_sewa')) {
                $table->renameColumn('harga_sewa', 'tarif_sewa');
            }
        });

        Schema::table('products', function (Blueprint $table) {
            if (! Schema::hasColumn('products', 'min_grosir')) {
                $col = $table->unsignedInteger('min_grosir')->nullable();
                if (Schema::hasColumn('products', 'harga_grosir')) {
                    $col->after('harga_grosir');
                }
            }
        });

        Schema::table('products', function (Blueprint $table) {
            $dropColumns = array_filter([
                'harga_retail_kemeja',
                'harga_grosir_kemeja',
            ], fn ($col) => Schema::hasColumn('products', $col));

            if (! empty($dropColumns)) {
                $table->dropColumn($dropColumns);
            }
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};