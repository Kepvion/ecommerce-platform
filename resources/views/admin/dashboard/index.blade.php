@extends('layouts.admin')

@section('title', 'Admin Dashboard')
@section('page-title', 'Store Overview & Analytics')

@section('actions')
    <div class="flex items-center space-x-2">
        <a href="{{ route('admin.orders.index') }}" class="inline-flex items-center px-3 py-1.5 text-xs font-semibold rounded-lg bg-white border border-slate-300 text-slate-700 hover:bg-slate-50 shadow-sm transition">
            <i class="fa-solid fa-receipt mr-1.5 text-slate-400"></i> Manage Orders
        </a>
        <a href="{{ route('admin.products.create') }}" class="inline-flex items-center px-3 py-1.5 text-xs font-semibold rounded-lg bg-emerald-600 text-white hover:bg-emerald-700 shadow-sm transition">
            <i class="fa-solid fa-plus mr-1.5"></i> Add Product
        </a>
    </div>
@endsection

@section('content')
<div class="space-y-6">

    <!-- Top KPI Metrics Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        <!-- Revenue Card -->
        <div class="bg-white rounded-2xl p-5 border border-slate-200/80 shadow-sm flex items-center justify-between">
            <div>
                <p class="text-xs font-bold text-slate-500 uppercase tracking-wider">Total Revenue</p>
                <h3 class="text-2xl font-black text-slate-900 mt-1">₹{{ number_format($totalSales, 2) }}</h3>
                <p class="text-xs text-emerald-600 font-semibold mt-1 flex items-center">
                    <i class="fa-solid fa-arrow-trend-up mr-1 text-[11px]"></i> Today: ₹{{ number_format($todaySales, 2) }}
                </p>
            </div>
            <div class="w-12 h-12 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center text-xl font-bold">
                <i class="fa-solid fa-indian-rupee-sign"></i>
            </div>
        </div>

        <!-- Total Orders Card -->
        <div class="bg-white rounded-2xl p-5 border border-slate-200/80 shadow-sm flex items-center justify-between">
            <div>
                <p class="text-xs font-bold text-slate-500 uppercase tracking-wider">Total Orders</p>
                <h3 class="text-2xl font-black text-slate-900 mt-1">{{ number_format($totalOrders) }}</h3>
                <p class="text-xs text-amber-600 font-semibold mt-1 flex items-center">
                    <i class="fa-solid fa-clock mr-1 text-[11px]"></i> {{ $pendingOrders }} Pending Actions
                </p>
            </div>
            <div class="w-12 h-12 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center text-xl font-bold">
                <i class="fa-solid fa-bag-shopping"></i>
            </div>
        </div>

        <!-- Active Customers Card -->
        <div class="bg-white rounded-2xl p-5 border border-slate-200/80 shadow-sm flex items-center justify-between">
            <div>
                <p class="text-xs font-bold text-slate-500 uppercase tracking-wider">Registered Customers</p>
                <h3 class="text-2xl font-black text-slate-900 mt-1">{{ number_format($totalCustomers) }}</h3>
                <p class="text-xs text-indigo-600 font-semibold mt-1 flex items-center">
                    <i class="fa-solid fa-users mr-1 text-[11px]"></i> User Accounts
                </p>
            </div>
            <div class="w-12 h-12 rounded-xl bg-indigo-50 text-indigo-600 flex items-center justify-center text-xl font-bold">
                <i class="fa-solid fa-user-group"></i>
            </div>
        </div>

        <!-- Catalog Products & Stock Card -->
        <div class="bg-white rounded-2xl p-5 border border-slate-200/80 shadow-sm flex items-center justify-between">
            <div>
                <p class="text-xs font-bold text-slate-500 uppercase tracking-wider">Catalog Items</p>
                <h3 class="text-2xl font-black text-slate-900 mt-1">{{ number_format($totalProducts) }}</h3>
                <p class="text-xs text-rose-600 font-semibold mt-1 flex items-center">
                    <i class="fa-solid fa-triangle-exclamation mr-1 text-[11px]"></i> {{ $lowStockProducts + $outOfStockProducts }} Low / Out of Stock
                </p>
            </div>
            <div class="w-12 h-12 rounded-xl bg-purple-50 text-purple-600 flex items-center justify-center text-xl font-bold">
                <i class="fa-solid fa-boxes-stacked"></i>
            </div>
        </div>
    </div>

    <!-- Revenue Analytics Chart & Quick Health Check -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Monthly Revenue Chart -->
        <div class="lg:col-span-2 bg-white rounded-2xl p-6 border border-slate-200/80 shadow-sm">
            <div class="flex items-center justify-between mb-4">
                <div>
                    <h2 class="text-sm font-bold text-slate-900 uppercase tracking-wider">Revenue Trend (Last 6 Months)</h2>
                    <p class="text-xs text-slate-500">Gross sales across confirmed and fulfilled orders</p>
                </div>
                <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold bg-emerald-100 text-emerald-800">
                    <i class="fa-solid fa-circle text-[8px] mr-1.5 text-emerald-500"></i> Live Data
                </span>
            </div>
            <div class="h-64">
                <canvas id="salesChart"></canvas>
            </div>
        </div>

        <!-- Inventory Alert & Quick Stock Health -->
        <div class="bg-white rounded-2xl p-6 border border-slate-200/80 shadow-sm flex flex-col justify-between">
            <div>
                <div class="flex items-center justify-between mb-3">
                    <h2 class="text-sm font-bold text-slate-900 uppercase tracking-wider">Stock Attention</h2>
                    <a href="{{ route('admin.inventory.index', ['stock_status' => 'low']) }}" class="text-xs font-semibold text-emerald-600 hover:text-emerald-700">View All</a>
                </div>
                <p class="text-xs text-slate-500 mb-4">Products requiring immediate reordering or replenishment.</p>

                <div class="space-y-3">
                    @forelse($lowStockItems as $item)
                        <div class="flex items-center justify-between p-2.5 rounded-xl bg-slate-50 border border-slate-100">
                            <div class="flex items-center space-x-3 truncate">
                                <img src="{{ $item->primaryImage ? asset('storage/' . $item->primaryImage->image_path) : 'https://placehold.co/60x60?text=Item' }}"
                                     class="w-9 h-9 rounded-lg object-cover border border-slate-200 flex-shrink-0">
                                <div class="truncate">
                                    <h4 class="text-xs font-bold text-slate-800 truncate">{{ $item->name }}</h4>
                                    <p class="text-[10px] text-slate-400 font-mono">{{ $item->sku }}</p>
                                </div>
                            </div>
                            <div class="text-right flex-shrink-0 ml-2">
                                <span class="px-2 py-0.5 rounded-full text-[10px] font-black {{ $item->stock <= 0 ? 'bg-rose-100 text-rose-700' : 'bg-amber-100 text-amber-700' }}">
                                    {{ $item->stock }} Left
                                </span>
                            </div>
                        </div>
                    @empty
                        <div class="text-center py-8 text-slate-400 text-xs">
                            <i class="fa-solid fa-circle-check text-2xl text-emerald-400 mb-2 block"></i>
                            All catalog stock levels healthy!
                        </div>
                    @endforelse
                </div>
            </div>

            <div class="pt-4 mt-4 border-t border-slate-100">
                <a href="{{ route('admin.inventory.index') }}" class="w-full py-2 bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold rounded-xl flex items-center justify-center transition">
                    <i class="fa-solid fa-arrow-right mr-1.5"></i> Open Inventory Ledger
                </a>
            </div>
        </div>
    </div>

    <!-- Recent Orders & Top Selling Products Tables -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Recent Orders (2 cols) -->
        <div class="lg:col-span-2 bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-hidden">
            <div class="p-5 border-b border-slate-200/80 flex items-center justify-between">
                <div>
                    <h2 class="text-sm font-bold text-slate-900 uppercase tracking-wider">Recent Orders</h2>
                    <p class="text-xs text-slate-500">Live order queue with real-time status</p>
                </div>
                <a href="{{ route('admin.orders.index') }}" class="text-xs font-semibold text-emerald-600 hover:underline">View All Orders &rarr;</a>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs text-slate-600">
                    <thead class="bg-slate-50 text-[11px] font-bold text-slate-400 uppercase tracking-wider border-b border-slate-200">
                        <tr>
                            <th class="px-4 py-3">Order #</th>
                            <th class="px-4 py-3">Customer</th>
                            <th class="px-4 py-3">Total</th>
                            <th class="px-4 py-3">Payment</th>
                            <th class="px-4 py-3">Status</th>
                            <th class="px-4 py-3 text-right">Action</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse($recentOrders as $order)
                            <tr class="hover:bg-slate-50 transition">
                                <td class="px-4 py-3 font-mono font-bold text-slate-900">
                                    <a href="{{ route('admin.orders.show', $order->order_number) }}" class="hover:text-emerald-600">
                                        #{{ $order->order_number }}
                                    </a>
                                </td>
                                <td class="px-4 py-3">
                                    <div class="font-bold text-slate-800">{{ $order->user ? $order->user->name : 'Guest' }}</div>
                                    <div class="text-[10px] text-slate-400">{{ $order->created_at->diffForHumans() }}</div>
                                </td>
                                <td class="px-4 py-3 font-bold text-slate-900">
                                    ₹{{ number_format($order->total_amount, 2) }}
                                </td>
                                <td class="px-4 py-3">
                                    <span class="px-2 py-0.5 rounded text-[10px] font-bold uppercase {{ $order->payment_status === 'paid' ? 'bg-emerald-100 text-emerald-700' : 'bg-amber-100 text-amber-700' }}">
                                        {{ $order->payment_status }} ({{ strtoupper($order->payment_method) }})
                                    </span>
                                </td>
                                <td class="px-4 py-3">
                                    <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold uppercase
                                        @if($order->status === 'delivered') bg-emerald-100 text-emerald-700
                                        @elseif($order->status === 'cancelled') bg-rose-100 text-rose-700
                                        @elseif($order->status === 'shipped') bg-blue-100 text-blue-700
                                        @elseif($order->status === 'processing') bg-purple-100 text-purple-700
                                        @else bg-amber-100 text-amber-700 @endif">
                                        {{ $order->status }}
                                    </span>
                                </td>
                                <td class="px-4 py-3 text-right font-medium">
                                    <a href="{{ route('admin.orders.show', $order->order_number) }}" class="text-emerald-600 hover:text-emerald-800 font-bold">
                                        Inspect
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-4 py-8 text-center text-slate-400">No orders placed yet.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Bestsellers & Top Performing (1 col) -->
        <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm p-5 flex flex-col justify-between">
            <div>
                <div class="flex items-center justify-between mb-4">
                    <h2 class="text-sm font-bold text-slate-900 uppercase tracking-wider">Best Sellers</h2>
                    <span class="text-[11px] font-semibold text-slate-400">By Quantity Sold</span>
                </div>

                <div class="space-y-3">
                    @forelse($bestSellers as $bs)
                        <div class="flex items-center justify-between p-2.5 rounded-xl hover:bg-slate-50 transition border border-transparent hover:border-slate-100">
                            <div class="flex items-center space-x-3 truncate">
                                <img src="{{ $bs->primaryImage ? asset('storage/' . $bs->primaryImage->image_path) : 'https://placehold.co/60x60?text=Product' }}"
                                     class="w-10 h-10 rounded-lg object-cover border border-slate-200 flex-shrink-0">
                                <div class="truncate">
                                    <h4 class="text-xs font-bold text-slate-800 truncate">{{ $bs->name }}</h4>
                                    <p class="text-[10px] text-emerald-600 font-bold">₹{{ number_format($bs->price, 2) }}</p>
                                </div>
                            </div>
                            <div class="text-right flex-shrink-0 ml-2">
                                <span class="px-2.5 py-1 rounded-lg bg-emerald-50 text-emerald-700 font-black text-xs">
                                    {{ $bs->total_sold ?? 0 }} Sold
                                </span>
                            </div>
                        </div>
                    @empty
                        <div class="text-center py-10 text-slate-400 text-xs">
                            <i class="fa-solid fa-chart-line text-2xl mb-2 block"></i>
                            Sales data will populate once orders are completed.
                        </div>
                    @endforelse
                </div>
            </div>

            <div class="pt-4 mt-4 border-t border-slate-100">
                <a href="{{ route('admin.reports') }}" class="w-full py-2 bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold rounded-xl flex items-center justify-center transition">
                    <i class="fa-solid fa-chart-pie mr-1.5"></i> Comprehensive Sales Reports
                </a>
            </div>
        </div>
    </div>

</div>

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const ctx = document.getElementById('salesChart').getContext('2d');
        const months = @json($months);
        const salesData = @json($salesData);

        new Chart(ctx, {
            type: 'line',
            data: {
                labels: months,
                datasets: [{
                    label: 'Monthly Revenue (₹)',
                    data: salesData,
                    borderColor: '#10b981',
                    backgroundColor: 'rgba(16, 185, 129, 0.08)',
                    borderWidth: 2.5,
                    fill: true,
                    tension: 0.35,
                    pointBackgroundColor: '#10b981',
                    pointBorderColor: '#ffffff',
                    pointBorderWidth: 2,
                    pointRadius: 4,
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { display: false },
                    tooltip: {
                        callbacks: {
                            label: function(context) {
                                return ' ₹' + Number(context.parsed.y).toLocaleString('en-IN', {minimumFractionDigits: 2});
                            }
                        }
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        grid: { color: '#f1f5f9' },
                        ticks: {
                            callback: function(value) {
                                return '₹' + value.toLocaleString('en-IN');
                            },
                            font: { size: 10 }
                        }
                    },
                    x: {
                        grid: { display: false },
                        ticks: { font: { size: 10 } }
                    }
                }
            }
        });
    });
</script>
@endpush
@endsection
