<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $users = [
            [
                'name' => 'Owner Butik Lolita Ende',
                'email' => 'owner@butiklolita.id',
                'password' => Hash::make('password123'),
                'role' => 'owner',
            ],
            [
                'name' => 'Staff Katalog Ende',
                'email' => 'staff@butiklolita.id',
                'password' => Hash::make('password123'),
                'role' => 'staff',
            ],
        ];

        foreach ($users as $userData) {
            User::updateOrCreate(
                ['email' => $userData['email']],
                $userData
            );
        }
    }
}