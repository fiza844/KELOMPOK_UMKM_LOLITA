<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('products')) {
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
        if (! Schema::hasTable('products')) {
            return;
        }

        Schema::table('products', function (Blueprint $table) {
            if (! Schema::hasColumn('products', 'harga_retail_kemeja')) {
                $table->string('harga_retail_kemeja')->nullable();
            }

            if (! Schema::hasColumn('products', 'harga_grosir_kemeja')) {
                $table->string('harga_grosir_kemeja')->nullable();
            }
        });

        Schema::table('products', function (Blueprint $table) {
            if (Schema::hasColumn('products', 'harga_eceran') && ! Schema::hasColumn('products', 'harga_retail')) {
                $table->renameColumn('harga_eceran', 'harga_retail');
            }

            if (Schema::hasColumn('products', 'tarif_sewa') && ! Schema::hasColumn('products', 'harga_sewa')) {
                $table->renameColumn('tarif_sewa', 'harga_sewa');
            }

            if (Schema::hasColumn('products', 'min_grosir')) {
                $table->dropColumn('min_grosir');
            }
        });
    }
};