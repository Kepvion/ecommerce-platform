<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Models\InventoryLog;
use App\Services\InventoryService;
use App\Models\AuditLog;
use Illuminate\Http\Request;

class AdminInventoryController extends Controller
{
    public function __construct(protected InventoryService $inventoryService) {}

    public function index(Request $request)
    {
        $query = Product::with(['category', 'primaryImage', 'variants']);

        if ($search = $request->input('search')) {
            $query->where('name', 'like', "%{$search}%")->orWhere('sku', 'like', "%{$search}%");
        }

        if ($stockStatus = $request->input('stock_status')) {
            if ($stockStatus === 'low') {
                $query->where('stock', '>', 0)->where('stock', '<=', 5);
            } elseif ($stockStatus === 'out') {
                $query->where('stock', '<=', 0);
            } elseif ($stockStatus === 'in') {
                $query->where('stock', '>', 5);
            }
        }

        $products = $query->paginate(20)->withQueryString();
        $recentLogs = InventoryLog::with(['product', 'admin'])->latest()->take(10)->get();

        return view('admin.inventory.index', compact('products', 'recentLogs'));
    }

    public function updateStock(Request $request, int $productId)
    {
        $request->validate([
            'stock' => 'required|integer|min:0',
            'note' => 'nullable|string|max:255',
            'variant_id' => 'nullable|integer|exists:product_variants,id',
        ]);

        $this->inventoryService->adjustStock(
            $productId,
            (int) $request->input('stock'),
            $request->input('note', 'Stock updated from admin panel'),
            $request->filled('variant_id') ? (int) $request->input('variant_id') : null
        );

        return back()->with('success', 'Stock level updated successfully.');
    }

    public function bulkStockUpdate(Request $request)
    {
        $request->validate([
            'stocks' => 'required|array',
            'stocks.*' => 'required|integer|min:0',
        ]);

        foreach ($request->stocks as $productId => $stock) {
            $this->inventoryService->adjustStock((int) $productId, (int) $stock, 'Bulk stock update tool');
        }

        return back()->with('success', 'Bulk stock adjustments applied.');
    }

    public function bulkOutOfStockUpdate(Request $request)
    {
        $request->validate([
            'product_ids' => 'required|array',
            'product_ids.*' => 'exists:products,id',
        ]);

        foreach ($request->product_ids as $pId) {
            $this->inventoryService->adjustStock((int) $pId, 0, 'Bulk marked out of stock');
        }

        return back()->with('success', 'Selected products marked as Out of Stock.');
    }

    public function history()
    {
        $logs = InventoryLog::with(['product', 'variant', 'admin'])->latest()->paginate(25);
        return view('admin.inventory.history', compact('logs'));
    }
}
