<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Confirmation;

class ConfirmationSeeder extends Seeder
{
    public function run()
    {
        Confirmation::create([
            'order_code' => 'ORD001',
            'user_id' => 2,
            'payment_method' => 'Bank BCA',
            'account_name' => 'Edgar Tabungo',
            'payment_date' => now(),
            'submitted_at' => now(),
        ]);
    }
}
