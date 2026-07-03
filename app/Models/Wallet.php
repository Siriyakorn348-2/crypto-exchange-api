<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Wallet extends Model
{
    use HasFactory;

    protected $fillable = ['user_id', 'currency_id', 'balance', 'address'];

    protected $casts = ['balance' => 'decimal:10'];

    /**
     * Wallet นี้เป็นของ user คนไหน
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Wallet นี้เป็นสกุลเงินอะไร
     */
    public function currency(): BelongsTo
    {
        return $this->belongsTo(Currency::class);
    }

    /**
     * ประวัติการเข้า-ออกของเงินใน wallet นี้ (ledger)
     */
    public function transactions(): HasMany
    {
        return $this->hasMany(Transaction::class);
    }

    /**
     * รายการโอนที่ออกจาก wallet นี้
     */
    public function transfersOut(): HasMany
    {
        return $this->hasMany(Transfer::class, 'from_wallet_id');
    }

    /**
     * รายการโอนที่เข้ามาที่ wallet นี้
     */
    public function transfersIn(): HasMany
    {
        return $this->hasMany(Transfer::class, 'to_wallet_id');
    }

    /**
     * เพิ่มยอดเงินและบันทึกลง ledger (transaction) พร้อมกัน
     */
    public function credit(float $amount, string $type, ?string $referenceType = null, ?int $referenceId = null, ?string $description = null): Transaction
    {
        $before = $this->balance;
        $this->increment('balance', $amount);

        return $this->transactions()->create([
            'type' => $type,
            'amount' => $amount,
            'balance_before' => $before,
            'balance_after' => $this->balance,
            'reference_type' => $referenceType,
            'reference_id' => $referenceId,
            'description' => $description,
        ]);
    }

    /**
     * หักยอดเงินและบันทึกลง ledger (transaction) พร้อมกัน
     */
    public function debit(float $amount, string $type, ?string $referenceType = null, ?int $referenceId = null, ?string $description = null): Transaction
    {
        $before = $this->balance;
        $this->decrement('balance', $amount);

        return $this->transactions()->create([
            'type' => $type,
            'amount' => -$amount,
            'balance_before' => $before,
            'balance_after' => $this->balance,
            'reference_type' => $referenceType,
            'reference_id' => $referenceId,
            'description' => $description,
        ]);
    }
}
