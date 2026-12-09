<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;
use Illuminate\Support\Str;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            'Baju Ende',
            'Gaun Pengantin',
            'Jas Pengantin',
            'Kain Tenun',
            'Kebaya',
            'Gaun Sambut Baru',
            'Jas Sambut Baru',
            'Kemeja Tenun',
            'Rok Tenun',
            'Kemeja Printing',
            'Rok Printing',
            'Sewa dan Jual Gaun Pengantin',
            'Sewa dan Jual Jas Pengantin',
            'Baju Natal',
            'Baju Lebaran',
            'Baju Sekolah',
        ];

        foreach ($categories as $nama) {
            Category::firstOrCreate(
                ['nama_kategori' => $nama],
                ['slug' => Str::slug($nama)]
            );
        }
    }
}