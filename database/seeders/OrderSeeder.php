<?php

namespace Database\Seeders;

use App\Models\Currency;
use App\Models\User;
use Illuminate\Database\Seeder;

class OrderSeeder extends Seeder
{
    public function run(): void
    {
        $somchai = User::where('email', 'somchai@example.com')->first();
        $btc = Currency::where('code', 'BTC')->first();
        $thb = Currency::where('code', 'THB')->first();

        $somchai->orders()->updateOrCreate(
            ['user_id' => $somchai->id, 'side' => 'sell', 'crypto_currency_id' => $btc->id],
            [
                'fiat_currency_id' => $thb->id,
                'price' => 2350000, // ราคาต่อ 1 BTC เป็นบาท
                'amount' => 0.3,
                'remaining_amount' => 0.3,
                'min_limit' => 1000,
                'max_limit' => 100000,
                'payment_method' => 'พร้อมเพย์ / โอนธนาคาร',
                'status' => 'open',
            ]
        );
    }
}
