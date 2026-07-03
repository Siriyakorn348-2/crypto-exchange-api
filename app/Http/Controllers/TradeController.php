<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Trade;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class TradeController extends Controller
{
    /**
     * POST /api/orders/{order}/trades
     * ผู้ใช้กด "ซื้อ" หรือ "ขาย" จับคู่กับประกาศ (order) ที่เปิดอยู่
     * เฉพาะฝั่งเหรียญ (crypto) เท่านั้นที่ถูกล็อคไว้ในขั้นนี้ ส่วนเงิน fiat
     * จะโอนกันนอกระบบ (เช่น โอนผ่านธนาคาร) แล้วค่อยกดยืนยันที่ confirmPayment()
     */
    public function store(Request $request, Order $order)
    {
        $validator = Validator::make($request->all(), [
            'amount' => 'required|numeric|min:0.00000001',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        if ($order->status !== 'open') {
            return response()->json(['message' => 'ประกาศนี้ปิดรับแล้ว'], 422);
        }

        if ($request->amount > $order->remaining_amount) {
            return response()->json(['message' => 'จำนวนเหรียญเกินกว่าที่เหลืออยู่ในประกาศ'], 422);
        }

        $counterparty = Auth::user();
        abort_if($counterparty->id === $order->user_id, 422, 'ไม่สามารถจับคู่กับประกาศของตัวเองได้');

        // ผู้ตั้งประกาศ "ขาย" คือผู้ขาย, ผู้ตั้งประกาศ "ซื้อ" คือผู้ซื้อ
        $buyerId = $order->side === 'sell' ? $counterparty->id : $order->user_id;
        $sellerId = $order->side === 'sell' ? $order->user_id : $counterparty->id;

        $trade = DB::transaction(function () use ($order, $request, $buyerId, $sellerId) {
            // ถ้าผู้ขายเป็นฝั่งตั้งประกาศ ให้ล็อคเหรียญของผู้ขายไว้ทันที (ย้ายเข้ากระเป๋ากลาง/หัก balance)
            $seller = \App\Models\User::findOrFail($sellerId);
            $sellerWallet = $seller->walletOf($order->cryptoCurrency->code);

            abort_if(! $sellerWallet || $sellerWallet->balance < $request->amount, 422, 'ยอดเหรียญของผู้ขายไม่เพียงพอ');

            $total = round($order->price * $request->amount, 2);

            $trade = $order->trades()->create([
                'buyer_id' => $buyerId,
                'seller_id' => $sellerId,
                'price' => $order->price,
                'amount' => $request->amount,
                'total' => $total,
                'fee' => 0,
                'status' => 'pending_payment',
            ]);

            // หักเหรียญออกจากผู้ขายทันที เพื่อล็อคไว้ระหว่างรอผู้ซื้อโอนเงิน fiat
            $sellerWallet->debit(
                $request->amount, 'trade_sell', 'trade', $trade->id, "ล็อคเหรียญสำหรับ trade #{$trade->id}"
            );

            $order->decrement('remaining_amount', $request->amount);
            $order->refresh();

            if ($order->remaining_amount <= 0) {
                $order->update([
                    'status' => 'completed'
                ]);
            }

            return $trade;
        });

        return response()->json($trade, 201);
    }

    /**
     * PATCH /api/trades/{trade}/confirm-payment
     * ผู้ซื้อกดยืนยันว่าโอนเงิน fiat ให้ผู้ขายแล้ว (นอกระบบ)
     */
    public function confirmPayment(Trade $trade)
    {
        abort_unless(Auth::id() === $trade->buyer_id, 403);
        abort_unless($trade->status === 'pending_payment', 422, 'สถานะรายการไม่ถูกต้อง');

        $trade->update(['status' => 'paid']);

        return response()->json($trade);
    }

    /**
     * PATCH /api/trades/{trade}/release
     * ผู้ขายยืนยันว่าได้รับเงินแล้ว -> ปล่อยเหรียญเข้ากระเป๋าผู้ซื้อ
     */
    public function release(Trade $trade)
    {
        abort_unless(Auth::id() === $trade->seller_id, 403);
        abort_unless($trade->status === 'paid', 422, 'ยังไม่ได้รับการยืนยันการโอนเงินจากผู้ซื้อ');

        DB::transaction(function () use ($trade) {
            $buyer = \App\Models\User::findOrFail($trade->buyer_id);
            $cryptoCode = $trade->order->cryptoCurrency->code;

            $buyerWallet = $buyer->wallets()->firstOrCreate(
                ['currency_id' => $trade->order->crypto_currency_id],
                ['balance' => 0]
            );

            $buyerWallet->credit(
                $trade->amount, 'trade_buy', 'trade', $trade->id, "รับเหรียญจาก trade #{$trade->id}"
            );

            $trade->update(['status' => 'completed']);
        });

        return response()->json($trade->fresh());
    }
}
