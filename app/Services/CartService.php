<?php

namespace App\Services;

use App\Models\Product;
use App\Models\ProductVariant;
use App\Models\Coupon;
use App\Models\Setting;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Auth;

class CartService
{
    protected string $cartKey = 'shopping_cart';

    public function getCart(): array
    {
        return Session::get($this->cartKey, [
            'items' => [],
            'coupon' => null,
        ]);
    }

    public function add(int $productId, int $quantity = 1, ?int $variantId = null): array
    {
        $product = Product::with(['images', 'variants'])->findOrFail($productId);

        if (!$product->is_active) {
            return ['success' => false, 'message' => 'Product is currently unavailable.'];
        }

        $availableStock = $product->stock;
        $unitPrice = $product->effective_price;
        $variantDetails = null;
        $variant = null;

        if ($variantId) {
            $variant = ProductVariant::where('product_id', $productId)->where('id', $variantId)->first();
            if (!$variant || !$variant->is_active) {
                return ['success' => false, 'message' => 'Selected variant is unavailable.'];
            }
            $availableStock = $variant->stock;
            if ($variant->price && $variant->price > 0) {
                $unitPrice = (float) $variant->price;
            }
            $variantDetails = trim(($variant->size ? 'Size: ' . $variant->size . ' ' : '') . ($variant->color ? 'Color: ' . $variant->color : ''));
        }

        $itemKey = $variantId ? "{$productId}_{$variantId}" : "{$productId}_0";
        $cart = $this->getCart();

        $currentQty = isset($cart['items'][$itemKey]) ? $cart['items'][$itemKey]['quantity'] : 0;
        $newQty = $currentQty + $quantity;

        if ($newQty > $availableStock) {
            return [
                'success' => false,
                'message' => "Only {$availableStock} items are available in stock.",
            ];
        }

        $cart['items'][$itemKey] = [
            'key' => $itemKey,
            'product_id' => $productId,
            'variant_id' => $variantId,
            'name' => $product->name,
            'slug' => $product->slug,
            'sku' => $variant ? ($variant->sku ?: $product->sku) : $product->sku,
            'variant_details' => $variantDetails,
            'unit_price' => $unitPrice,
            'quantity' => $newQty,
            'image' => $product->primary_image_url,
            'subtotal' => round($unitPrice * $newQty, 2),
        ];

        Session::put($this->cartKey, $cart);
        $this->refreshCoupon();

        return ['success' => true, 'message' => 'Item added to cart successfully!'];
    }

    public function update(string $key, int $quantity): array
    {
        $cart = $this->getCart();

        if (!isset($cart['items'][$key])) {
            return ['success' => false, 'message' => 'Cart item not found.'];
        }

        if ($quantity <= 0) {
            return $this->remove($key);
        }

        $item = $cart['items'][$key];
        $product = Product::findOrFail($item['product_id']);
        $availableStock = $product->stock;

        if ($item['variant_id']) {
            $variant = ProductVariant::find($item['variant_id']);
            if ($variant) {
                $availableStock = $variant->stock;
            }
        }

        if ($quantity > $availableStock) {
            return [
                'success' => false,
                'message' => "Cannot exceed available stock ({$availableStock}).",
            ];
        }

        $cart['items'][$key]['quantity'] = $quantity;
        $cart['items'][$key]['subtotal'] = round($cart['items'][$key]['unit_price'] * $quantity, 2);

        Session::put($this->cartKey, $cart);
        $this->refreshCoupon();

        return ['success' => true, 'message' => 'Cart updated successfully!'];
    }

    public function remove(string $key): array
    {
        $cart = $this->getCart();
        if (isset($cart['items'][$key])) {
            unset($cart['items'][$key]);
            Session::put($this->cartKey, $cart);
            $this->refreshCoupon();
        }
        return ['success' => true, 'message' => 'Item removed from cart.'];
    }

    public function clear(): void
    {
        Session::forget($this->cartKey);
    }

    public function getSubtotal(): float
    {
        $cart = $this->getCart();
        $subtotal = 0.0;
        foreach ($cart['items'] as $item) {
            $subtotal += $item['subtotal'];
        }
        return round($subtotal, 2);
    }

    public function getDiscount(): float
    {
        $cart = $this->getCart();
        if (empty($cart['coupon'])) {
            return 0.0;
        }

        $coupon = Coupon::where('code', $cart['coupon']['code'])->first();
        if (!$coupon) {
            return 0.0;
        }

        return $coupon->calculateDiscount($this->getSubtotal());
    }

    public function getShippingFee(): float
    {
        $subtotal = $this->getSubtotal();
        if ($subtotal <= 0) {
            return 0.0;
        }

        $freeThreshold = (float) Setting::get('free_shipping_threshold', 500);
        if ($subtotal >= $freeThreshold) {
            return 0.0;
        }

        return (float) Setting::get('shipping_fee', 50);
    }

    public function getTotal(): float
    {
        $subtotal = $this->getSubtotal();
        if ($subtotal <= 0) {
            return 0.0;
        }
        $discount = $this->getDiscount();
        $shipping = $this->getShippingFee();
        return max(0, round($subtotal - $discount + $shipping, 2));
    }

    public function applyCoupon(string $code): array
    {
        $coupon = Coupon::where('code', strtoupper(trim($code)))->first();
        if (!$coupon) {
            return ['success' => false, 'message' => 'Invalid coupon code.'];
        }

        $userId = Auth::id();
        $validation = $coupon->isValidFor($this->getSubtotal(), $userId);

        if (!$validation['valid']) {
            return ['success' => false, 'message' => $validation['message']];
        }

        $discount = $coupon->calculateDiscount($this->getSubtotal());

        $cart = $this->getCart();
        $cart['coupon'] = [
            'id' => $coupon->id,
            'code' => $coupon->code,
            'discount' => $discount,
            'type' => $coupon->type,
            'value' => $coupon->value,
        ];
        Session::put($this->cartKey, $cart);

        return ['success' => true, 'message' => 'Coupon applied! You saved ₹' . number_format($discount, 2)];
    }

    public function removeCoupon(): array
    {
        $cart = $this->getCart();
        $cart['coupon'] = null;
        Session::put($this->cartKey, $cart);
        return ['success' => true, 'message' => 'Coupon removed.'];
    }

    public function refreshCoupon(): void
    {
        $cart = $this->getCart();
        if (!empty($cart['coupon'])) {
            $coupon = Coupon::where('code', $cart['coupon']['code'])->first();
            $userId = Auth::id();
            if ($coupon && $coupon->isValidFor($this->getSubtotal(), $userId)['valid']) {
                $cart['coupon']['discount'] = $coupon->calculateDiscount($this->getSubtotal());
                Session::put($this->cartKey, $cart);
            } else {
                $cart['coupon'] = null;
                Session::put($this->cartKey, $cart);
            }
        }
    }

    public function getSummary(): array
    {
        $cart = $this->getCart();
        $subtotal = $this->getSubtotal();
        $discount = $this->getDiscount();
        $shipping = $this->getShippingFee();
        $total = $this->getTotal();
        $count = array_sum(array_column($cart['items'], 'quantity'));

        return [
            'items' => $cart['items'],
            'item_count' => $count,
            'subtotal' => $subtotal,
            'discount' => $discount,
            'shipping' => $shipping,
            'total' => $total,
            'coupon' => $cart['coupon'],
        ];
    }
}
