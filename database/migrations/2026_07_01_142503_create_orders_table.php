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
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete(); // ผู้ตั้งประกาศ
            $table->enum('side', ['buy', 'sell']); // ผู้ตั้งประกาศต้องการซื้อ หรือ ขาย เหรียญ
            $table->foreignId('crypto_currency_id')->constrained('currencies');
            $table->foreignId('fiat_currency_id')->constrained('currencies');
            $table->decimal('price', 20, 2); // ราคาต่อเหรียญ เป็นสกุล fiat
            $table->decimal('amount', 30, 10); // จำนวนเหรียญทั้งหมดที่ตั้งประกาศ
            $table->decimal('remaining_amount', 30, 10); // จำนวนที่ยังเหลือให้จับคู่
            $table->decimal('min_limit', 20, 2)->nullable();
            $table->decimal('max_limit', 20, 2)->nullable();
            $table->string('payment_method')->nullable();
            $table->enum('status', ['open', 'completed', 'cancelled'])->default('open');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
