<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // ลำดับสำคัญ: currencies และ users ต้องมีก่อน wallets/orders
        $this->call([
            CurrencySeeder::class,
            UserSeeder::class,
            WalletSeeder::class,
            OrderSeeder::class,
        ]);
    }
}
