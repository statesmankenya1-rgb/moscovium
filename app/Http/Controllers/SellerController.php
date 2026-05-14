<?php

namespace App\Http\Controllers;

use App\Models\Seller;
use Illuminate\Http\Request;

class SellerController
{
    public function showShop($slug)
    {
        $seller = Seller::where('shop_slug', $slug)
            ->with('user')
            ->firstOrFail();

        return response()->json([
            'data' => $seller->load('user'),
        ]);
    }

    public function getShopProducts($slug)
    {
        $seller = Seller::where('shop_slug', $slug)->firstOrFail();

        $products = $seller->products()
            ->where('is_active', true)
            ->paginate(20);

        return response()->json(['data' => $products]);
    }

    public function myShop(Request $request)
    {
        $seller = $request->user()->seller;

        if (!$seller) {
            return response()->json(['message' => 'Not a seller'], 403);
        }

        return response()->json(['data' => $seller->load('user')]);
    }

    public function updateShop(Request $request)
    {
        $seller = $request->user()->seller;

        if (!$seller) {
            return response()->json(['message' => 'Not a seller'], 403);
        }

        $validated = $request->validate([
            'shop_name' => 'string|max:255',
            'shop_description' => 'nullable|string',
            'shop_logo' => 'nullable|image|max:2048',
            'shop_banner' => 'nullable|image|max:5120',
        ]);

        if ($request->hasFile('shop_logo')) {
            $logo = $request->file('shop_logo')->store('shops/logos', 'public');
            $validated['shop_logo'] = $logo;
        }

        if ($request->hasFile('shop_banner')) {
            $banner = $request->file('shop_banner')->store('shops/banners', 'public');
            $validated['shop_banner'] = $banner;
        }

        $seller->update($validated);

        return response()->json(['data' => $seller]);
    }

    public function analytics(Request $request)
    {
        $seller = $request->user()->seller;

        $totalSales = $seller->orders()
            ->where('status', 'delivered')
            ->sum('total_amount');

        $totalOrders = $seller->orders()->count();
        $rating = $seller->rating ?? 0;

        return response()->json([
            'data' => [
                'total_sales' => $totalSales,
                'total_orders' => $totalOrders,
                'rating' => $rating,
                'products_count' => $seller->products()->count(),
            ],
        ]);
    }
}
