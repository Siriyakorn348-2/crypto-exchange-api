<?php

namespace App\Http\Controllers;

use App\Models\Currency;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class TransferController extends Controller
{
    /**
     * POST /api/transfers/internal
     * โอนเหรียญให้ user คนอื่นภายในระบบ (ระบุด้วย email)
     */
    public function internal(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'to_email' => 'required|email|exists:users,email',
            'currency_code' => 'required|string|exists:currencies,code',
            'amount' => 'required|numeric|min:0.00000001',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $sender = Auth::user();
        $receiver = User::where('email', $request->to_email)->firstOrFail();
        abort_if($sender->id === $receiver->id, 422, 'ไม่สามารถโอนหาตัวเองได้');

        $currency = Currency::where('code', $request->currency_code)->firstOrFail();

        $fromWallet = $sender->walletOf($currency->code);
        abort_if(! $fromWallet || $fromWallet->balance < $request->amount, 422, 'ยอดเงินไม่เพียงพอ');

        $transfer = DB::transaction(function () use ($sender, $receiver, $currency, $request, $fromWallet) {
            $toWallet = $receiver->wallets()->firstOrCreate(
                ['currency_id' => $currency->id],
                ['balance' => 0]
            );

            $transfer = $sender->transfersSent()->create([
                'to_user_id' => $receiver->id,
                'from_wallet_id' => $fromWallet->id,
                'to_wallet_id' => $toWallet->id,
                'currency_id' => $currency->id,
                'amount' => $request->amount,
                'fee' => 0,
                'type' => 'internal',
                'status' => 'pending',
            ]);

            $fromWallet->debit($request->amount, 'transfer_out', 'transfer', $transfer->id, "โอนไปหา {$receiver->email}");
            $toWallet->credit($request->amount, 'transfer_in', 'transfer', $transfer->id, "รับโอนจาก {$sender->email}");

            $transfer->update(['status' => 'completed']);

            return $transfer;
        });

        return response()->json($transfer, 201);
    }

    /**
     * POST /api/transfers/external
     * โอนเหรียญออกไปยัง address ภายนอกระบบ 
     */
    public function external(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'currency_code' => 'required|string|exists:currencies,code',
            'amount' => 'required|numeric|min:0.00000001',
            'external_address' => 'required|string|min:10',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $sender = Auth::user();
        abort_if($sender->kyc_status !== 'verified', 403, 'ต้องยืนยันตัวตน (KYC) ก่อนถอนเหรียญออกนอกระบบ');

        $currency = Currency::where('code', $request->currency_code)->crypto()->firstOrFail();
        $fromWallet = $sender->walletOf($currency->code);
        abort_if(! $fromWallet || $fromWallet->balance < $request->amount, 422, 'ยอดเงินไม่เพียงพอ');

        $transfer = DB::transaction(function () use ($sender, $currency, $request, $fromWallet) {
            $transfer = $sender->transfersSent()->create([
                'to_user_id' => null,
                'from_wallet_id' => $fromWallet->id,
                'to_wallet_id' => null,
                'currency_id' => $currency->id,
                'amount' => $request->amount,
                'fee' => 0,
                'type' => 'external',
                'external_address' => $request->external_address,
                'status' => 'pending',
            ]);

            $fromWallet->debit(
                $request->amount, 'transfer_out', 'transfer', $transfer->id,
                "ถอนไปยัง {$request->external_address}"
            );

            // ในระบบจริงจุดนี้จะยิงไปยัง blockchain node / custody service
            // แล้วค่อยอัปเดต tx_hash และ status เป็น completed ภายหลัง (queue job)

            return $transfer;
        });

        return response()->json($transfer, 201);
    }
}
