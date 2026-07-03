<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\TradeController;
use App\Http\Controllers\TransferController;
use App\Http\Controllers\WalletController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes - Crypto Exchange (C2C)
|--------------------------------------------------------------------------
| ทุก route ในกลุ่ม auth:sanctum ต้อง login ก่อน (ผ่าน Bearer token)
*/

// Public routes - ไม่ต้อง login
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

Route::middleware('auth:sanctum')->group(function () {

    Route::post('/logout', [AuthController::class, 'logout']);


    // Wallets
    Route::get('/wallets', [WalletController::class, 'index']);
    Route::get('/wallets/{wallet}/transactions', [WalletController::class, 'transactions']);
    Route::post('/wallets/deposit', [WalletController::class, 'depositFiat']);

    // Orders (ตั้งซื้อ-ขาย C2C)
    Route::get('/orders', [OrderController::class, 'index']);
    Route::post('/orders', [OrderController::class, 'store']);
    Route::get('/orders/{order}', [OrderController::class, 'show']);
    Route::patch('/orders/{order}/cancel', [OrderController::class, 'cancel']);

    // Trades (จับคู่ซื้อขายจริงจาก order)
    Route::post('/orders/{order}/trades', [TradeController::class, 'store']);
    Route::patch('/trades/{trade}/confirm-payment', [TradeController::class, 'confirmPayment']);
    Route::patch('/trades/{trade}/release', [TradeController::class, 'release']);

    // Transfers (โอนเหรียญภายใน/ภายนอกระบบ)
    Route::post('/transfers/internal', [TransferController::class, 'internal']);
    Route::post('/transfers/external', [TransferController::class, 'external']);
});
