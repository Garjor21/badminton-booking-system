<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            UserSeeder::class,
            FieldSeeder::class,
            BookingSeeder::class,
            ConfirmationSeeder::class,
            OrderSeeder::class,
            PaymentSeeder::class,
        ]);
    }
}
