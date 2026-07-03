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
        Schema::create('trades', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_id')->constrained()->cascadeOnDelete();
            $table->foreignId('buyer_id')->constrained('users');
            $table->foreignId('seller_id')->constrained('users');
            $table->decimal('price', 20, 2);
            $table->decimal('amount', 30, 10); // จำนวนเหรียญที่ซื้อขาย
            $table->decimal('total', 20, 2); // price * amount เป็น fiat
            $table->decimal('fee', 20, 2)->default(0);
            $table->enum('status', ['pending_payment', 'paid', 'completed', 'cancelled', 'disputed'])
                ->default('pending_payment');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('trades');
    }
};
