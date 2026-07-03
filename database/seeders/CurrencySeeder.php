<?php

namespace Database\Seeders;

use App\Models\Currency;
use Illuminate\Database\Seeder;

class CurrencySeeder extends Seeder
{
    public function run(): void
    {
        $currencies = [
            ['code' => 'BTC', 'name' => 'Bitcoin', 'type' => 'crypto', 'decimal_places' => 8],
            ['code' => 'ETH', 'name' => 'Ethereum', 'type' => 'crypto', 'decimal_places' => 8],
            ['code' => 'XRP', 'name' => 'Ripple', 'type' => 'crypto', 'decimal_places' => 6],
            ['code' => 'DOGE', 'name' => 'Dogecoin', 'type' => 'crypto', 'decimal_places' => 6],
            ['code' => 'THB', 'name' => 'Thai Baht', 'type' => 'fiat', 'decimal_places' => 2],
            ['code' => 'USD', 'name' => 'US Dollar', 'type' => 'fiat', 'decimal_places' => 2],
        ];

        foreach ($currencies as $currency) {
            Currency::updateOrCreate(['code' => $currency['code']], $currency);
        }
    }
}
