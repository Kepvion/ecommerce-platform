<?php

namespace App\Http\Controllers;

use App\Models\Wishlist;
use App\Models\Product;
use App\Services\CartService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class WishlistController extends Controller
{
    public function index()
    {
        $wishlists = Auth::user()->wishlists()->with('product.primaryImage')->latest()->get();
        return view('frontend.wishlist.index', compact('wishlists'));
    }

    public function toggle(Request $request)
    {
        $request->validate(['product_id' => 'required|integer|exists:products,id']);
        $userId = Auth::id();
        $productId = (int) $request->input('product_id');

        $exists = Wishlist::where('user_id', $userId)->where('product_id', $productId)->first();

        if ($exists) {
            $exists->delete();
            $added = false;
            $msg = 'Removed from wishlist.';
        } else {
            Wishlist::create(['user_id' => $userId, 'product_id' => $productId]);
            $added = true;
            $msg = 'Added to wishlist!';
        }

        if ($request->wantsJson()) {
            return response()->json([
                'success' => true,
                'added' => $added,
                'message' => $msg,
                'count' => Wishlist::where('user_id', $userId)->count(),
            ]);
        }

        return back()->with('success', $msg);
    }

    public function moveToCart(Request $request, int $productId, CartService $cartService)
    {
        $userId = Auth::id();
        Wishlist::where('user_id', $userId)->where('product_id', $productId)->delete();
        $result = $cartService->add($productId, 1);

        return back()->with('success', 'Item moved from wishlist to shopping cart!');
    }
}