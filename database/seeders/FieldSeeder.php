<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Field;

class FieldSeeder extends Seeder
{
    public function run(): void
    {
        Field::create([
            'name' => 'Lapangan A',
            'price' => 45000,
            'image' => 'lapangan_a.jpg',
        ]);

        Field::create([
            'name' => 'Lapangan B',
            'price' => 45000,
            'image' => 'lapangan_b.jpg',
        ]);

        Field::create([
            'name' => 'Lapangan C',
            'price' => 45000,
            'image' => 'lapangan_c.jpg',
        ]);
    }
}