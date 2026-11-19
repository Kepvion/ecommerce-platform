<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AdminReportController extends Controller
{
    public function index(Request $request)
    {
        $from = $request->input('date_from', Carbon::now()->subDays(30)->toDateString());
        $to = $request->input('date_to', Carbon::now()->toDateString());

        $orders = Order::whereBetween('created_at', [$from . ' 00:00:00', $to . ' 23:59:59']);
        $totalRevenue = (clone $orders)->whereIn('status', ['confirmed', 'processing', 'shipped', 'delivered'])->sum('total_amount');
        $orderCount = (clone $orders)->count();
        $codOrders = (clone $orders)->where('payment_method', 'cod')->count();
        $onlineOrders = (clone $orders)->where('payment_method', 'razorpay')->count();

        $topProducts = DB::table('order_items')
            ->join('orders', 'orders.id', '=', 'order_items.order_id')
            ->join('products', 'products.id', '=', 'order_items.product_id')
            ->whereBetween('orders.created_at', [$from . ' 00:00:00', $to . ' 23:59:59'])
            ->whereIn('orders.status', ['confirmed', 'processing', 'shipped', 'delivered'])
            ->select('products.name', 'products.sku', DB::raw('SUM(order_items.quantity) as units_sold'), DB::raw('SUM(order_items.subtotal) as gross_sales'))
            ->groupBy('products.id', 'products.name', 'products.sku')
            ->orderByDesc('units_sold')
            ->take(10)
            ->get();

        $totalInventoryStock = Product::sum('stock');
        $totalInventoryValuation = Product::select(DB::raw('SUM(price * stock) as total_val'))->value('total_val');
        $lowStockCount = Product::where('stock', '<=', 5)->count();

        return view('admin.reports.index', compact(
            'from', 'to', 'totalRevenue', 'orderCount', 'codOrders', 'onlineOrders',
            'topProducts', 'totalInventoryStock', 'totalInventoryValuation', 'lowStockCount'
        ));
    }

    public function exportSalesCsv(Request $request)
    {
        $from = $request->input('date_from', Carbon::now()->subDays(30)->toDateString());
        $to = $request->input('date_to', Carbon::now()->toDateString());

        $orders = Order::with('user')
            ->whereBetween('created_at', [$from . ' 00:00:00', $to . ' 23:59:59'])
            ->get();

        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => "attachment; filename=\"sales_report_{$from}_to_{$to}.csv\"",
        ];

        $callback = function() use ($orders) {
            $handle = fopen('php://output', 'w');
            fputcsv($handle, ['Order Number', 'Date', 'Customer Name', 'Customer Email', 'Status', 'Payment Method', 'Payment Status', 'Subtotal', 'Discount', 'Shipping', 'Total Amount']);

            foreach ($orders as $o) {
                fputcsv($handle, [
                    $o->order_number,
                    $o->created_at->format('Y-m-d H:i'),
                    $o->user ? $o->user->name : 'N/A',
                    $o->user ? $o->user->email : 'N/A',
                    $o->status,
                    $o->payment_method,
                    $o->payment_status,
                    $o->subtotal,
                    $o->discount_amount,
                    $o->shipping_fee,
                    $o->total_amount,
                ]);
            }
            fclose($handle);
        };

        return response()->stream($callback, 200, $headers);
    }
}
