<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'name' => 'Admin GOR',
            'email' => 'admin@example.com',
            'password' => Hash::make('admin123'),
            'role' => 'admin',
            'phone' => '081234567890',
            'address' => 'Kupang',
        ]);

        User::create([
            'name' => 'Edgar Tabungo',
            'email' => 'edgar@example.com',
            'password' => Hash::make('edgar123'),
            'role' => 'user',
            'phone' => '089876543210',
            'address' => 'Kupang',
        ]);
    }
}
