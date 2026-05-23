<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Order;

class OrderSeeder extends Seeder
{
    public function run(): void
    {
        Order::create([
            'user_id' => 2,
            'booking_id' => 1,
            'total_price' => 45000,
            'status' => 'unpaid',
        ]);
    }
}
