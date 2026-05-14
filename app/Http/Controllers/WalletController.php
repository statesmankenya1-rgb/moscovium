<?php

namespace App\Http\Controllers;

use App\Models\Wallet;
use App\Models\Transaction;
use Illuminate\Http\Request;

class WalletController
{
    public function show(Request $request)
    {
        $wallet = $request->user()->wallet;

        if (!$wallet) {
            return response()->json(['message' => 'Wallet not found'], 404);
        }

        return response()->json(['data' => $wallet]);
    }

    public function transactions(Request $request)
    {
        $wallet = $request->user()->wallet;

        if (!$wallet) {
            return response()->json(['message' => 'Wallet not found'], 404);
        }

        $transactions = $wallet->transactions()
            ->orderBy('created_at', 'desc')
            ->paginate(20);

        return response()->json(['data' => $transactions]);
    }

    public function withdraw(Request $request)
    {
        $validated = $request->validate([
            'amount' => 'required|numeric|min:10',
            'bank_account' => 'required|string',
            'bank_code' => 'required|string',
            'withdrawal_method' => 'required|in:bank_transfer,paypal,wise',
        ]);

        $wallet = $request->user()->wallet;

        if ($wallet->balance < $validated['amount']) {
            return response()->json(['message' => 'Insufficient funds'], 400);
        }

        $transaction = Transaction::create([
            'wallet_id' => $wallet->id,
            'type' => 'withdrawal',
            'amount' => $validated['amount'],
            'status' => 'pending',
            'payment_method' => $validated['withdrawal_method'],
            'description' => "Withdrawal to {$validated['withdrawal_method']}",
            'metadata' => [
                'bank_account' => $validated['bank_account'],
                'bank_code' => $validated['bank_code'],
            ],
        ]);

        $wallet->decrement('balance', $validated['amount']);

        return response()->json([
            'message' => 'Withdrawal request submitted',
            'data' => $transaction,
        ], 201);
    }
}
