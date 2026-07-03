<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Order extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id', 'side', 'crypto_currency_id', 'fiat_currency_id',
        'price', 'amount', 'remaining_amount', 'min_limit', 'max_limit',
        'payment_method', 'status',
    ];

    /**
     * ประกาศนี้ตั้งโดย user คนไหน
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * สกุลเหรียญ crypto ที่ต้องการซื้อ/ขาย เช่น BTC
     */
    public function cryptoCurrency(): BelongsTo
    {
        return $this->belongsTo(Currency::class, 'crypto_currency_id');
    }

    /**
     * สกุลเงิน fiat ที่ใช้ตั้งราคา เช่น THB
     */
    public function fiatCurrency(): BelongsTo
    {
        return $this->belongsTo(Currency::class, 'fiat_currency_id');
    }

    /**
     * ประกาศหนึ่งรายการ ถูกจับคู่ซื้อขาย (trade) ได้หลายครั้ง
     * เช่น ตั้งขาย 1 BTC แต่มีคนมาซื้อทีละส่วน หลายคน
     */
    public function trades(): HasMany
    {
        return $this->hasMany(Trade::class);
    }

    public function scopeOpen($query)
    {
        return $query->where('status', 'open');
    }
}
