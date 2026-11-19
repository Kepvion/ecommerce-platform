<?php

namespace App\Http\Controllers;

use App\Services\CartService;
use Illuminate\Http\Request;

class CartController extends Controller
{
    public function __construct(protected CartService $cartService) {}

    public function index()
    {
        $cart = $this->cartService->getSummary();
        return view('frontend.cart.index', compact('cart'));
    }

    public function add(Request $request)
    {
        $request->validate([
            'product_id' => 'required|integer|exists:products,id',
            'quantity' => 'nullable|integer|min:1',
            'variant_id' => 'nullable|integer|exists:product_variants,id',
        ]);

        $result = $this->cartService->add(
            (int) $request->input('product_id'),
            (int) $request->input('quantity', 1),
            $request->filled('variant_id') ? (int) $request->input('variant_id') : null
        );

        if ($request->wantsJson()) {
            return response()->json($result);
        }

        if (!$result['success']) {
            return back()->with('error', $result['message']);
        }

        return back()->with('success', $result['message']);
    }

    public function update(Request $request)
    {
        $request->validate([
            'key' => 'required|string',
            'quantity' => 'required|integer|min:0',
        ]);

        $result = $this->cartService->update($request->input('key'), (int) $request->input('quantity'));

        if ($request->wantsJson()) {
            return response()->json(array_merge($result, [
                'summary' => $this->cartService->getSummary(),
            ]));
        }

        return back()->with($result['success'] ? 'success' : 'error', $result['message']);
    }

    public function remove(Request $request)
    {
        $request->validate(['key' => 'required|string']);
        $result = $this->cartService->remove($request->input('key'));

        if ($request->wantsJson()) {
            return response()->json(array_merge($result, [
                'summary' => $this->cartService->getSummary(),
            ]));
        }

        return back()->with('success', $result['message']);
    }

    public function clear()
    {
        $this->cartService->clear();
        return back()->with('success', 'Cart cleared.');
    }

    public function applyCoupon(Request $request)
    {
        $request->validate(['coupon_code' => 'required|string']);
        $result = $this->cartService->applyCoupon($request->input('coupon_code'));
        return back()->with($result['success'] ? 'success' : 'error', $result['message']);
    }

    public function removeCoupon()
    {
        $result = $this->cartService->removeCoupon();
        return back()->with('success', $result['message']);
    }
}