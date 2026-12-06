<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Review;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ReviewController extends Controller
{
    public function store(Request $request, int $productId)
    {
        $product = Product::findOrFail($productId);
        $user = Auth::user();

        // Check if user purchased product
        $hasPurchased = Order::where('user_id', $user->id)
            ->whereIn('status', ['confirmed', 'processing', 'shipped', 'delivered'])
            ->whereHas('items', function ($q) use ($productId) {
                $q->where('product_id', $productId);
            })
            ->exists();

        $request->validate([
            'rating' => 'required|integer|between:1,5',
            'comment' => 'required|string|min:5|max:1000',
        ]);

        Review::updateOrCreate(
            ['user_id' => $user->id, 'product_id' => $product->id],
            [
                'rating' => (int) $request->input('rating'),
                'comment' => $request->input('comment'),
                'is_approved' => $hasPurchased,
            ]
        );

        $message = $hasPurchased
            ? 'Thank you! Your verified review has been published.'
            : 'Thank you! Your review has been submitted for moderation.';

        return back()->with('success', $message);
    }
}