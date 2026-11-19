<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\AuditLog;
use App\Services\InventoryService;
use Illuminate\Http\Request;

class AdminOrderController extends Controller
{
    public function __construct(protected InventoryService $inventoryService) {}

    public function index(Request $request)
    {
        $query = Order::with(['user', 'items.product', 'payment']);

        if ($search = $request->input('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('order_number', 'like', "%{$search}%")
                  ->orWhereHas('user', fn($uq) => $uq->where('name', 'like', "%{$search}%")->orWhere('email', 'like', "%{$search}%"));
            });
        }

        if ($status = $request->input('status')) {
            $query->where('status', $status);
        }

        if ($paymentStatus = $request->input('payment_status')) {
            $query->where('payment_status', $paymentStatus);
        }

        if ($dateFrom = $request->input('date_from')) {
            $query->whereDate('created_at', '>=', $dateFrom);
        }
        if ($dateTo = $request->input('date_to')) {
            $query->whereDate('created_at', '<=', $dateTo);
        }

        $orders = $query->latest()->paginate(15)->withQueryString();

        return view('admin.orders.index', compact('orders'));
    }

    public function show(string $orderNumber)
    {
        $order = Order::where('order_number', $orderNumber)
            ->with(['user', 'items.product.primaryImage', 'payment', 'couponUsage.coupon'])
            ->firstOrFail();

        return view('admin.orders.show', compact('order'));
    }

    public function updateStatus(Request $request, int $id)
    {
        $order = Order::findOrFail($id);
        $oldStatus = $order->status;

        $request->validate([
            'status' => 'required|in:pending,confirmed,processing,shipped,delivered,cancelled',
        ]);

        $newStatus = $request->input('status');
        $order->status = $newStatus;

        if ($newStatus === 'cancelled' && $oldStatus !== 'cancelled') {
            $this->inventoryService->restoreStockForOrder($order);
        }

        $order->save();

        AuditLog::record('update_status', 'order', $order->id, [
            'from' => $oldStatus,
            'to' => $newStatus,
        ]);

        return back()->with('success', "Order #{$order->order_number} status changed to " . ucfirst($newStatus));
    }

    public function updatePaymentStatus(Request $request, int $id)
    {
        $order = Order::findOrFail($id);
        $request->validate([
            'payment_status' => 'required|in:pending,paid,failed,refunded',
        ]);

        $order->payment_status = $request->input('payment_status');
        $order->save();

        if ($order->payment) {
            $order->payment->status = $order->payment_status;
            $order->payment->save();
        }

        AuditLog::record('update_payment_status', 'order', $order->id, [
            'payment_status' => $order->payment_status,
        ]);

        return back()->with('success', "Payment status updated to " . ucfirst($order->payment_status));
    }

    public function printInvoice(string $orderNumber)
    {
        $order = Order::where('order_number', $orderNumber)
            ->with(['user', 'items.product', 'payment'])
            ->firstOrFail();

        return view('admin.orders.invoice', compact('order'));
    }
}
