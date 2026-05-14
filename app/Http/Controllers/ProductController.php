<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use Illuminate\Http\Request;

class ProductController
{
    public function index(Request $request)
    {
        $query = Product::where('is_active', true)
            ->with('seller', 'category', 'reviews');

        // Filter by category
        if ($request->category) {
            $query->whereHas('category', function ($q) {
                $q->where('slug', request('category'));
            });
        }

        // Search
        if ($request->search) {
            $query->where('name', 'like', '%' . $request->search . '%')
                ->orWhere('description', 'like', '%' . $request->search . '%');
        }

        // Sort
        $sort = $request->sort ?? 'newest';
        match ($sort) {
            'popular' => $query->orderBy('total_sold', 'desc'),
            'rating' => $query->orderBy('rating', 'desc'),
            'price_low' => $query->orderBy('price', 'asc'),
            'price_high' => $query->orderBy('price', 'desc'),
            default => $query->orderBy('created_at', 'desc'),
        };

        return response()->json([
            'data' => $query->paginate(20),
        ]);
    }

    public function show($slug)
    {
        $product = Product::where('slug', $slug)
            ->with('seller', 'category', 'reviews.reviewer')
            ->firstOrFail();

        return response()->json(['data' => $product]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'category_id' => 'required|exists:categories,id',
            'name' => 'required|string|max:255',
            'description' => 'required|string',
            'price' => 'required|numeric|min:0',
            'original_price' => 'nullable|numeric|min:0',
            'quantity_in_stock' => 'required|integer|min:0',
            'product_type' => 'required|in:physical,digital,service',
            'shipping_days' => 'nullable|integer',
        ]);

        $seller = $request->user()->seller;

        if (!$seller) {
            return response()->json(['message' => 'Not a seller'], 403);
        }

        $product = Product::create([
            ...$validated,
            'seller_id' => $seller->id,
            'slug' => str()->slug($validated['name'] . '-' . time()),
            'is_active' => true,
        ]);

        return response()->json(['data' => $product], 201);
    }

    public function update(Request $request, Product $product)
    {
        if ($product->seller_id !== $request->user()->seller->id) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        $validated = $request->validate([
            'name' => 'string|max:255',
            'description' => 'string',
            'price' => 'numeric|min:0',
            'quantity_in_stock' => 'integer|min:0',
        ]);

        $product->update($validated);

        return response()->json(['data' => $product]);
    }

    public function delete(Request $request, Product $product)
    {
        if ($product->seller_id !== $request->user()->seller->id) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        $product->delete();

        return response()->json(['message' => 'Product deleted']);
    }

    public function sellerProducts(Request $request)
    {
        $seller = $request->user()->seller;

        return response()->json([
            'data' => Product::where('seller_id', $seller->id)
                ->paginate(20),
        ]);
    }
}
