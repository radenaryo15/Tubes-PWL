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
                'name' => 'Admin 1',
                'phone' => '081234567890',
                'address' => 'Jl. Raya Cibeber No. 10, Cimahi',
                'role' => 'admin',
                'password' => Hash::make('password123'),
            ]
        );
        User::updateOrCreate(
            ['email' => 'admin2@pesanku.id'],
            [
            'name' => 'Admin 2',
            'phone' => '081234567891',
            'address' => 'Outlet PesanKu',
            'password' => Hash::make('password1234'),
            'role' => 'admin',
            ]
        );

        User::updateOrCreate(
            ['email' => 'pelanggan@pesanku.id'],
            [
                'name' => 'Aripin Ilham',
                'phone' => '085678901234',
                'address' => 'Jl. Kolonel Masturi No. 25, Cimahi',
                'role' => 'pelanggan',
                'password' => Hash::make('password123'),
            ]
        );
    }
}