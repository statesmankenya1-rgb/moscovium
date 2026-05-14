<?php

namespace App\Http\Controllers;

use App\Models\Review;
use Illuminate\Http\Request;

class ReviewController
{
    public function create(Request $request)
    {
        $validated = $request->validate([
            'product_id' => 'required|exists:products,id',
            'order_id' => 'required|exists:orders,id',
            'rating' => 'required|integer|between:1,5',
            'title' => 'nullable|string|max:255',
            'comment' => 'nullable|string',
        ]);

        $order = \App\Models\Order::findOrFail($validated['order_id']);

        if ($order->buyer_id !== $request->user()->id) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        $review = Review::create([
            ...$validated,
            'reviewer_id' => $request->user()->id,
            'seller_id' => $order->seller_id,
            'is_verified_purchase' => true,
        ]);

        // Update product and seller ratings
        $this->updateRatings($validated['product_id'], $order->seller_id);

        return response()->json(['data' => $review], 201);
    }

    public function update(Request $request, Review $review)
    {
        if ($review->reviewer_id !== $request->user()->id) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        $validated = $request->validate([
            'rating' => 'integer|between:1,5',
            'title' => 'nullable|string|max:255',
            'comment' => 'nullable|string',
        ]);

        $review->update($validated);

        $this->updateRatings($review->product_id, $review->seller_id);

        return response()->json(['data' => $review]);
    }

    public function delete(Request $request, Review $review)
    {
        if ($review->reviewer_id !== $request->user()->id) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        $review->delete();

        return response()->json(['message' => 'Review deleted']);
    }

    private function updateRatings($product_id, $seller_id)
    {
        $product = \App\Models\Product::findOrFail($product_id);
        $reviews = Review::where('product_id', $product_id)->get();

        if ($reviews->count() > 0) {
            $product->update([
                'rating' => $reviews->avg('rating'),
                'total_reviews' => $reviews->count(),
            ]);
        }

        $seller = \App\Models\Seller::findOrFail($seller_id);
        $sellerReviews = Review::where('seller_id', $seller_id)->get();

        if ($sellerReviews->count() > 0) {
            $seller->update([
                'rating' => $sellerReviews->avg('rating'),
                'total_reviews' => $sellerReviews->count(),
            ]);
        }
    }
}
