<?php

namespace App\Http\Controllers;

use App\Models\Currency;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;

class WalletController extends Controller
{
    /**
     * GET /api/wallets
     * แสดงกระเป๋าเงินทั้งหมดของ user ที่ login อยู่ พร้อมยอดคงเหลือแต่ละสกุล
     */
    public function index()
    {
        return response()->json(
            Auth::user()->wallets()->with('currency')->get()
        );
    }

    /**
     * GET /api/wallets/{wallet}/transactions
     * ประวัติการเข้า-ออกของ wallet (ledger)
     */
    public function transactions(\App\Models\Wallet $wallet)
    {
        abort_unless($wallet->user_id === Auth::id(), 403);

        return response()->json(
            $wallet->transactions()->latest()->paginate(20)
        );
    }

    /**
     * POST /api/wallets/deposit
     * ฝากเงิน fiat เข้าระบบ (จำลอง เช่น หลังยืนยัน payment gateway)
     */
    public function depositFiat(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'currency_code' => 'required|in:THB,USD',
            'amount' => 'required|numeric|min:1',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $currency = Currency::where('code', $request->currency_code)->fiat()->firstOrFail();
        $wallet = Auth::user()->wallets()->firstOrCreate(
            ['currency_id' => $currency->id],
            ['balance' => 0]
        );

        $wallet->credit($request->amount, 'deposit', null, null, 'ฝากเงินเข้าระบบ');

        return response()->json($wallet->fresh());
    }
}
