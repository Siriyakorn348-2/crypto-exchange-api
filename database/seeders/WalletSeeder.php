<?php

namespace Database\Seeders;

use App\Models\Currency;
use App\Models\User;
use Illuminate\Database\Seeder;

class WalletSeeder extends Seeder
{
    public function run(): void
    {
        // Somchai: มี BTC และ THB ไว้ตั้งขาย
        $somchai = User::where('email', 'somchai@example.com')->first();
        $this->giveWallet($somchai, 'BTC', 0.5);
        $this->giveWallet($somchai, 'THB', 10000);

        // Suda: มี THB ไว้ตั้งซื้อ
        $suda = User::where('email', 'suda@example.com')->first();
        $this->giveWallet($suda, 'THB', 500000);
        $this->giveWallet($suda, 'BTC', 0);

        // Anon: ผู้ใช้ใหม่ ยังไม่มีเหรียญ
        $anon = User::where('email', 'anon@example.com')->first();
        $this->giveWallet($anon, 'THB', 1000);
        $this->giveWallet($anon, 'DOGE', 0);
    }

    private function giveWallet(User $user, string $code, float $balance): void
    {
        $currency = Currency::where('code', $code)->firstOrFail();

        $user->wallets()->updateOrCreate(
            ['currency_id' => $currency->id],
            ['balance' => $balance]
        );
    }
}
