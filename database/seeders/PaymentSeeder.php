<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Payment;

class PaymentSeeder extends Seeder
{
    public function run()
    {
        Payment::create([
            'method' => 'Bank BCA',
            'account_number' => '1234567890',
            'logo' => 'bca.png',
        ]);

        Payment::create([
            'method' => 'Dana',
            'account_number' => '085212345678',
            'logo' => 'dana.png',
        ]);
    }
}
