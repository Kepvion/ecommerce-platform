<?php

namespace App\Services;

use App\Models\Order;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Models\InventoryLog;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class InventoryService
{
    public function deductStockForOrder(Order $order): void
    {
        DB::transaction(function () use ($order) {
            foreach ($order->items as $item) {
                $product = Product::lockForUpdate()->find($item->product_id);
                if (!$product) continue;

                $newProductStock = max(0, $product->stock - $item->quantity);
                $product->stock = $newProductStock;
                $product->save();

                $variantStockAfter = null;
                if ($item->variant_id) {
                    $variant = ProductVariant::lockForUpdate()->find($item->variant_id);
                    if ($variant) {
                        $variant->stock = max(0, $variant->stock - $item->quantity);
                        $variant->save();
                        $variantStockAfter = $variant->stock;
                    }
                }

                InventoryLog::create([
                    'product_id' => $product->id,
                    'variant_id' => $item->variant_id,
                    'type' => 'order_placed',
                    'quantity' => -$item->quantity,
                    'balance_after' => $variantStockAfter !== null ? $variantStockAfter : $newProductStock,
                    'note' => "Stock deducted for Order #{$order->order_number}",
                ]);
            }
        });
    }

    public function restoreStockForOrder(Order $order): void
    {
        DB::transaction(function () use ($order) {
            foreach ($order->items as $item) {
                $product = Product::lockForUpdate()->find($item->product_id);
                if (!$product) continue;

                $product->stock += $item->quantity;
                $product->save();

                $variantStockAfter = null;
                if ($item->variant_id) {
                    $variant = ProductVariant::lockForUpdate()->find($item->variant_id);
                    if ($variant) {
                        $variant->stock += $item->quantity;
                        $variant->save();
                        $variantStockAfter = $variant->stock;
                    }
                }

                InventoryLog::create([
                    'product_id' => $product->id,
                    'variant_id' => $item->variant_id,
                    'type' => 'order_cancelled',
                    'quantity' => $item->quantity,
                    'balance_after' => $variantStockAfter !== null ? $variantStockAfter : $product->stock,
                    'note' => "Stock restored due to cancellation of Order #{$order->order_number}",
                    'admin_id' => Auth::guard('admin')->id(),
                ]);
            }
        });
    }

    public function adjustStock(int $productId, int $newStock, ?string $note = null, ?int $variantId = null): void
    {
        DB::transaction(function () use ($productId, $newStock, $note, $variantId) {
            $product = Product::lockForUpdate()->findOrFail($productId);
            $adminId = Auth::guard('admin')->id();

            if ($variantId) {
                $variant = ProductVariant::lockForUpdate()->where('product_id', $productId)->findOrFail($variantId);
                $diff = $newStock - $variant->stock;
                $variant->stock = $newStock;
                $variant->save();

                // Recalculate total product stock from variants
                $totalStock = ProductVariant::where('product_id', $productId)->sum('stock');
                $product->stock = $totalStock;
                $product->save();

                InventoryLog::create([
                    'product_id' => $productId,
                    'variant_id' => $variantId,
                    'type' => 'manual_adjustment',
                    'quantity' => $diff,
                    'balance_after' => $newStock,
                    'note' => $note ?: 'Manual variant inventory adjustment by admin',
                    'admin_id' => $adminId,
                ]);
            } else {
                $diff = $newStock - $product->stock;
                $product->stock = $newStock;
                $product->save();

                InventoryLog::create([
                    'product_id' => $productId,
                    'variant_id' => null,
                    'type' => 'manual_adjustment',
                    'quantity' => $diff,
                    'balance_after' => $newStock,
                    'note' => $note ?: 'Manual inventory adjustment by admin',
                    'admin_id' => $adminId,
                ]);
            }
        });
    }
}
