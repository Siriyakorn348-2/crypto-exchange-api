<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Currency extends Model
{
    use HasFactory;

    protected $fillable = ['code', 'name', 'type', 'decimal_places', 'is_active'];

    /**
     * สกุลเงินหนึ่งชนิด ถูกใช้เป็นสกุลของ wallet ได้หลายอัน (คนละ user)
     */
    public function wallets(): HasMany
    {
        return $this->hasMany(Wallet::class);
    }

    /**
     * Order ฝั่งที่ใช้สกุลเงินนี้เป็นเหรียญ crypto ที่จะซื้อ-ขาย
     */
    public function ordersAsCrypto(): HasMany
    {
        return $this->hasMany(Order::class, 'crypto_currency_id');
    }

    /**
     * Order ฝั่งที่ใช้สกุลเงินนี้เป็น fiat สำหรับตั้งราคา
     */
    public function ordersAsFiat(): HasMany
    {
        return $this->hasMany(Order::class, 'fiat_currency_id');
    }

    public function scopeCrypto($query)
    {
        return $query->where('type', 'crypto');
    }

    public function scopeFiat($query)
    {
        return $query->where('type', 'fiat');
    }
}
