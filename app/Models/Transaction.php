<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Transaction extends Model
{
    use HasFactory;

    protected $fillable = [
        'wallet_id', 'type', 'amount', 'balance_before', 'balance_after',
        'reference_type', 'reference_id', 'description',
    ];

    /**
     * รายการนี้เกิดขึ้นกับ wallet ไหน
     */
    public function wallet(): BelongsTo
    {
        return $this->belongsTo(Wallet::class);
    }

    /**
     * ดึง model ต้นเหตุของรายการนี้ (Trade หรือ Transfer) แบบ dynamic
     * ตัวอย่าง: $transaction->reference() -> คืนค่า Trade หรือ Transfer object
     */
    public function reference(): ?Model
    {
        if (! $this->reference_type || ! $this->reference_id) {
            return null;
        }

        return match ($this->reference_type) {
            'trade' => Trade::find($this->reference_id),
            'transfer' => Transfer::find($this->reference_id),
            default => null,
        };
    }
}
