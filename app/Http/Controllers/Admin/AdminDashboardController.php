<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class AdminDashboardController extends Controller
{
    public function index()
    {
        $totalSales = Order::whereIn('status', ['confirmed', 'processing', 'shipped', 'delivered'])->sum('total_amount');
        $todaySales = Order::whereIn('status', ['confirmed', 'processing', 'shipped', 'delivered'])
            ->whereDate('created_at', Carbon::today())
            ->sum('total_amount');
            
        $totalOrders = Order::count();
        $pendingOrders = Order::where('status', 'pending')->count();
        $totalCustomers = User::count();
        $totalProducts = Product::count();
        
        $lowStockProducts = Product::where('stock', '>', 0)->where('stock', '<=', 5)->count();
        $outOfStockProducts = Product::where('stock', '<=', 0)->count();

        $recentOrders = Order::with('user')->latest()->take(7)->get();

        $bestSellers = Product::with('primaryImage')
            ->withCount(['orderItems as total_sold' => function($query) {
                $query->select(DB::raw('COALESCE(SUM(quantity), 0)'));
            }])
            ->orderByDesc('total_sold')
            ->take(5)
            ->get();

        $recentCustomers = User::latest()->take(5)->get();
        $lowStockItems = Product::where('stock', '<=', 5)->with('primaryImage')->take(5)->get();

        $months = [];
        $salesData = [];
        for ($i = 5; $i >= 0; $i--) {
            $month = Carbon::now()->subMonths($i);
            $monthName = $month->format('M Y');
            $months[] = $monthName;

            $monthSales = Order::whereIn('status', ['confirmed', 'processing', 'shipped', 'delivered'])
                ->whereYear('created_at', $month->year)
                ->whereMonth('created_at', $month->month)
                ->sum('total_amount');
            $salesData[] = (float) $monthSales;
        }

        return view('admin.dashboard.index', compact(
            'totalSales', 'todaySales', 'totalOrders', 'pendingOrders',
            'totalCustomers', 'totalProducts', 'lowStockProducts', 'outOfStockProducts',
            'recentOrders', 'bestSellers', 'recentCustomers', 'lowStockItems',
            'months', 'salesData'
        ));
    }
}
