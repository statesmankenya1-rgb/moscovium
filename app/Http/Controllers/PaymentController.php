<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Transaction;
use App\Models\Wallet;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class PaymentController
{
    private $paystackSecretKey;

    public function __construct()
    {
        $this->paystackSecretKey = config('services.paystack.secret_key');
    }

    public function initializePaystack(Request $request)
    {
        $validated = $request->validate([
            'order_id' => 'required|exists:orders,id',
            'email' => 'required|email',
        ]);

        $order = Order::findOrFail($validated['order_id']);

        if ($order->buyer_id !== $request->user()->id) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        try {
            $response = Http::withToken($this->paystackSecretKey)
                ->post('https://api.paystack.co/transaction/initialize', [
                    'email' => $validated['email'],
                    'amount' => $order->total_amount * 100, // Paystack uses kobo (cents)
                    'metadata' => [
                        'order_id' => $order->id,
                        'order_number' => $order->order_number,
                    ],
                ]);

            if ($response->successful()) {
                return response()->json($response->json());
            }

            return response()->json(['message' => 'Payment initialization failed'], 400);
        } catch (\Exception $e) {
            return response()->json(['message' => $e->getMessage()], 500);
        }
    }

    public function verifyPaystack(Request $request)
    {
        $validated = $request->validate([
            'reference' => 'required|string',
            'order_id' => 'required|exists:orders,id',
        ]);

        $order = Order::findOrFail($validated['order_id']);

        try {
            $response = Http::withToken($this->paystackSecretKey)
                ->get("https://api.paystack.co/transaction/verify/{$validated['reference']}");

            if (!$response->successful()) {
                return response()->json(['message' => 'Payment verification failed'], 400);
            }

            $data = $response->json();

            if ($data['status'] && $data['data']['status'] === 'success') {
                // Update order status
                $order->update([
                    'status' => 'paid',
                    'payment_method' => 'paystack',
                    'payment_reference' => $validated['reference'],
                ]);

                // Credit seller wallet
                $wallet = Wallet::where('user_id', $order->seller->user_id)->first();

                if ($wallet) {
                    $wallet->increment('balance', $order->total_amount);
                    $wallet->increment('total_earned', $order->total_amount);

                    Transaction::create([
                        'wallet_id' => $wallet->id,
                        'order_id' => $order->id,
                        'type' => 'deposit',
                        'amount' => $order->total_amount,
                        'status' => 'completed',
                        'payment_method' => 'paystack',
                        'reference_id' => $validated['reference'],
                        'description' => "Payment for order {$order->order_number}",
                    ]);
                }

                return response()->json([
                    'message' => 'Payment verified successfully',
                    'data' => $order,
                ]);
            }

            return response()->json(['message' => 'Payment not successful'], 400);
        } catch (\Exception $e) {
            return response()->json(['message' => $e->getMessage()], 500);
        }
    }
}
