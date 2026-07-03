<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    protected $fillable = ['name', 'email', 'phone', 'password', 'kyc_status'];

    protected $hidden = ['password', 'remember_token'];

    /**
     * User หนึ่งคน มีได้หลาย Wallet (1 wallet ต่อ 1 สกุลเงิน)
     */
    public function wallets(): HasMany
    {
        return $this->hasMany(Wallet::class);
    }

    /**
     * Helper: ดึง wallet ตาม currency code เช่น $user->walletOf('BTC')
     */
    public function walletOf(string $currencyCode): ?Wallet
    {
        return $this->wallets()
            ->whereHas('currency', fn ($q) => $q->where('code', $currencyCode))
            ->first();
    }

    /**
     * User หนึ่งคน ตั้งประกาศซื้อ-ขาย (order) ได้หลายรายการ
     */
    public function orders(): HasMany
    {
        return $this->hasMany(Order::class);
    }

    /**
     * รายการ trade ที่ user คนนี้เป็นผู้ซื้อ
     */
    public function purchasesAsBuyer(): HasMany
    {
        return $this->hasMany(Trade::class, 'buyer_id');
    }

    /**
     * รายการ trade ที่ user คนนี้เป็นผู้ขาย
     */
    public function salesAsSeller(): HasMany
    {
        return $this->hasMany(Trade::class, 'seller_id');
    }

    /**
     * รายการโอนเงิน/เหรียญ ที่ user คนนี้เป็นผู้ส่ง
     */
    public function transfersSent(): HasMany
    {
        return $this->hasMany(Transfer::class, 'from_user_id');
    }

    /**
     * รายการโอนเงิน/เหรียญ ที่ user คนนี้เป็นผู้รับ (เฉพาะโอนภายในระบบ)
     */
    public function transfersReceived(): HasMany
    {
        return $this->hasMany(Transfer::class, 'to_user_id');
    }

    /**
     * ช่องทางการชำระเงิน (บัญชีธนาคาร) ของ user
     */
    public function paymentMethods(): HasMany
    {
        return $this->hasMany(PaymentMethod::class);
    }
}
