<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Akun Owner
        User::updateOrCreate(
            ['email' => 'owner@lolita.com'],
            [
                'name' => 'Owner Lolita',
                'password' => Hash::make('password123'),
                'role' => 'owner',
            ]
        );

        // 2. Akun Staff
        $staffList = [
            ['name' => 'Staff Toko 1', 'email' => 'staff1@lolita.com'],
            ['name' => 'Staff Toko 2', 'email' => 'staff2@lolita.com'],
        ];

        foreach ($staffList as $staff) {
            User::updateOrCreate(
                ['email' => $staff['email']],
                [
                    'name' => $staff['name'],
                    'password' => Hash::make('password123'),
                    'role' => 'staff',
                ]
            );
        }

        // 3. 16 Kategori Busana Butik Lolita Ende
        $categories = [
            1  => 'Baju ende',
            2  => 'Gaun pengantin',
            3  => 'Jas pengantin',
            4  => 'Kain tenun',
            5  => 'Kebaya',
            6  => 'Gaun sambut baru',
            7  => 'Jas sambut baru',
            8  => 'Kemeja tenun',
            9  => 'Rok tenun',
            10 => 'Kemeja printing',
            11 => 'Rok printing',
            12 => 'Sewa dan jual gaun pemgantin',
            13 => 'Sewa dan jual jas pengantin',
            14 => 'Baju natal',
            15 => 'Baju lebaran',
            16 => 'Baju sekolah',
        ];

        foreach ($categories as $id => $nama) {
            Category::updateOrCreate(
                ['id' => $id],
                ['nama_kategori' => $nama]
            );
        }

        // 4. Koleksi Busana Butik Lolita Ende
        $this->call([
            ProductSeeder::class,
        ]);
    }
}