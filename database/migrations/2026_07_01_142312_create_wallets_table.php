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
        Schema::create('wallets', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('currency_id')->constrained()->cascadeOnDelete();
            $table->decimal('balance', 30, 10)->default(0);
            // ที่อยู่กระเป๋าออนไลน์ ใช้สำหรับฝาก/ถอนเหรียญ crypto ไปภายนอกระบบ
            $table->string('address')->nullable();
            $table->timestamps();

            // 1 user มีได้ 1 wallet ต่อ 1 สกุลเงินเท่านั้น
            $table->unique(['user_id', 'currency_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('wallets');
    }
};
