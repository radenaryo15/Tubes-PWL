<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@pesanku.id'],
            [
                'name' => 'Admin PesanKu',
                'phone' => '081234567890',
                'address' => 'Jl. Raya Cibeber No. 10, Cimahi',
                'role' => 'admin',
                'password' => Hash::make('password123'),
            ]
        );

        User::updateOrCreate(
            ['email' => 'pelanggan@pesanku.id'],
            [
                'name' => 'Budi Santoso',
                'phone' => '085678901234',
                'address' => 'Jl. Kolonel Masturi No. 25, Cimahi',
                'role' => 'pelanggan',
                'password' => Hash::make('password123'),
            ]
        );
    }
}sljdao