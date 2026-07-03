<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('transactions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('wallet_id')->constrained()->cascadeOnDelete();
            $table->enum('type', [
                'deposit', 'withdraw', 'trade_buy', 'trade_sell',
                'transfer_in', 'transfer_out', 'fee',
            ]);
            $table->decimal('amount', 30, 10); // ค่าบวก = เข้า, ค่าลบ = ออก
            $table->decimal('balance_before', 30, 10);
            $table->decimal('balance_after', 30, 10);
            // อ้างอิงกลับไปยัง record ต้นเหตุ เช่น Trade, Transfer
            $table->string('reference_type')->nullable();
            $table->unsignedBigInteger('reference_id')->nullable();
            $table->string('description')->nullable();
            $table->timestamps();

            $table->index(['reference_type', 'reference_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('transactions');
    }
};
