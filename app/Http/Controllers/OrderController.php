<?php

namespace App\Http\Controllers;

use App\Models\Currency;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;

class OrderController extends Controller
{
    /**
     * GET /api/orders
     * แสดงรายการประกาศซื้อ-ขายที่เปิดอยู่ กรองตามเหรียญและฝั่ง (buy/sell) ได้
     * ตัวอย่าง: /api/orders?crypto=BTC&side=sell
     */
    public function index(Request $request)
    {
        $query = Order::with(['user', 'cryptoCurrency', 'fiatCurrency'])->open();

        if ($request->filled('crypto')) {
            $query->whereHas('cryptoCurrency', fn ($q) => $q->where('code', $request->crypto));
        }

        if ($request->filled('side')) {
            $query->where('side', $request->side);
        }

        return response()->json(
            $query->orderBy('price', $request->side === 'sell' ? 'asc' : 'desc')->paginate(20)
        );
    }

    /**
     * POST /api/orders
     * ตั้งประกาศซื้อ หรือ ขาย เหรียญ
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'side' => 'required|in:buy,sell',
            'crypto_code' => 'required|string|exists:currencies,code',
            'fiat_code' => 'required|string|exists:currencies,code',
            'price' => 'required|numeric|min:0.01',
            'amount' => 'required|numeric|min:0.00000001',
            'min_limit' => 'nullable|numeric|min:0',
            'max_limit' => 'nullable|numeric|min:0',
            'payment_method' => 'nullable|string',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $crypto = Currency::where('code', $request->crypto_code)->crypto()->firstOrFail();
        $fiat = Currency::where('code', $request->fiat_code)->fiat()->firstOrFail();
        $user = Auth::user();

        // ถ้าเป็นฝั่งตั้ง "ขาย" ต้องมีเหรียญพอในกระเป๋าก่อนตั้งประกาศ
        if ($request->side === 'sell') {
            $wallet = $user->walletOf($crypto->code);
            if (! $wallet || $wallet->balance < $request->amount) {
                return response()->json(['message' => 'ยอดเหรียญในกระเป๋าไม่เพียงพอ'], 422);
            }
        }

        $order = $user->orders()->create([
            'side' => $request->side,
            'crypto_currency_id' => $crypto->id,
            'fiat_currency_id' => $fiat->id,
            'price' => $request->price,
            'amount' => $request->amount,
            'remaining_amount' => $request->amount,
            'min_limit' => $request->min_limit,
            'max_limit' => $request->max_limit,
            'payment_method' => $request->payment_method,
            'status' => 'open',
        ]);

        return response()->json($order, 201);
    }

    /**
     * GET /api/orders/{order}
     */
    public function show(Order $order)
    {
        return response()->json($order->load(['user', 'cryptoCurrency', 'fiatCurrency', 'trades']));
    }

    /**
     * PATCH /api/orders/{order}/cancel
     */
    public function cancel(Order $order)
    {
        abort_unless($order->user_id === Auth::id(), 403);

        $order->update(['status' => 'cancelled']);

        return response()->json($order);
    }
}
