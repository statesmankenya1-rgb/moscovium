<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class OrderController
{
    public function create(Request $request)
    {
        $validated = $request->validate([
            'items' => 'required|array',
            'items.*.product_id' => 'required|exists:products,id',
            'items.*.quantity' => 'required|integer|min:1',
            'shipping_address' => 'required|array',
            'billing_address' => 'nullable|array',
        ]);

        $buyer = $request->user();
        $items = $validated['items'];
        
        // Group items by seller
        $itemsByS eller = [];
        foreach ($items as $item) {
            $product = \App\Models\Product::findOrFail($item['product_id']);
            $seller_id = $product->seller_id;
            
            if (!isset($itemsBySeller[$seller_id])) {
                $itemsBySeller[$seller_id] = [];
            }
            
            $itemsBySeller[$seller_id][] = $item;
        }

        $orders = [];
        foreach ($itemsBySeller as $seller_id => $sellerItems) {
            $total = 0;
            foreach ($sellerItems as $item) {
                $product = \App\Models\Product::findOrFail($item['product_id']);
                $total += $product->price * $item['quantity'];
            }

            $order = Order::create([
                'order_number' => 'ORD-' . time() . '-' . Str::random(6),
                'buyer_id' => $buyer->id,
                'seller_id' => $seller_id,
                'total_amount' => $total,
                'shipping_address' => $validated['shipping_address'],
                'billing_address' => $validated['billing_address'] ?? $validated['shipping_address'],
                'status' => 'pending',
            ]);

            foreach ($sellerItems as $item) {
                $product = \App\Models\Product::findOrFail($item['product_id']);
                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $product->id,
                    'quantity' => $item['quantity'],
                    'unit_price' => $product->price,
                    'total_price' => $product->price * $item['quantity'],
                ]);

                // Reduce stock
                $product->decrement('quantity_in_stock', $item['quantity']);
            }

            $orders[] = $order;
        }

        return response()->json(['data' => $orders], 201);
    }

    public function myOrders(Request $request)
    {
        $orders = Order::where('buyer_id', $request->user()->id)
            ->with('seller', 'items.product')
            ->orderBy('created_at', 'desc')
            ->paginate(20);

        return response()->json(['data' => $orders]);
    }

    public function sellerOrders(Request $request)
    {
        $seller = $request->user()->seller;

        $orders = Order::where('seller_id', $seller->id)
            ->with('buyer', 'items.product')
            ->orderBy('created_at', 'desc')
            ->paginate(20);

        return response()->json(['data' => $orders]);
    }

    public function show(Order $order, Request $request)
    {
        if ($order->buyer_id !== $request->user()->id && $order->seller_id !== $request->user()->seller->id) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        return response()->json(['data' => $order->load('buyer', 'seller', 'items.product')]);
    }

    public function updateStatus(Request $request, Order $order)
    {
        if ($order->seller_id !== $request->user()->seller->id) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        $validated = $request->validate([
            'status' => 'required|in:processing,shipped,delivered,cancelled',
            'tracking_number' => 'nullable|string',
        ]);

        $order->update($validated);

        return response()->json(['data' => $order]);
    }

    public function cancel(Request $request, Order $order)
    {
        if ($order->buyer_id !== $request->user()->id) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        if (!in_array($order->status, ['pending', 'processing'])) {
            return response()->json(['message' => 'Cannot cancel this order'], 400);
        }

        $order->update(['status' => 'cancelled']);

        return response()->json(['data' => $order]);
    }

    public function track(Request $request, Order $order)
    {
        return response()->json([
            'order_number' => $order->order_number,
            'status' => $order->status,
            'tracking_number' => $order->tracking_number,
            'estimated_delivery' => $order->estimated_delivery,
        ]);
    }

    public function allOrders()
    {
        return response()->json([
            'data' => Order::with('buyer', 'seller')->paginate(50),
        ]);
    }
}
