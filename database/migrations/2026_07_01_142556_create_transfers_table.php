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
        Schema::create('transfers', function (Blueprint $table) {
            $table->id();
            $table->foreignId('from_user_id')->constrained('users');
            // to_user_id เป็น null กรณีโอนออกไปนอกระบบ (external wallet address)
            $table->foreignId('to_user_id')->nullable()->constrained('users');
            $table->foreignId('from_wallet_id')->constrained('wallets');
            $table->foreignId('to_wallet_id')->nullable()->constrained('wallets');
            $table->foreignId('currency_id')->constrained();
            $table->decimal('amount', 30, 10);
            $table->decimal('fee', 30, 10)->default(0);
            $table->enum('type', ['internal', 'external']);
            $table->string('external_address')->nullable(); // ที่อยู่ปลายทางกรณีโอนออกนอกระบบ
            $table->string('tx_hash')->nullable(); // hash บน blockchain กรณี external
            $table->enum('status', ['pending', 'completed', 'failed'])->default('pending');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('transfers');
    }
};
