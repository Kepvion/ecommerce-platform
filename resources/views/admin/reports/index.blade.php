@extends('layouts.admin')

@section('title', 'Sales & Inventory Reports')
@section('page-title', 'Financial Analytics & Performance Reports')

@section('actions')
    <a href="{{ route('admin.reports.export_csv', ['date_from' => $from, 'date_to' => $to]) }}" class="inline-flex items-center px-3 py-1.5 text-xs font-semibold rounded-lg bg-emerald-600 text-white hover:bg-emerald-700 shadow-sm transition">
        <i class="fa-solid fa-file-csv mr-1.5"></i> Export CSV Report
    </a>
@endsection

@section('content')
<div class="space-y-6">

    <!-- Date Range Picker Form -->
    <div class="bg-white rounded-2xl p-4 border border-slate-200/80 shadow-sm">
        <form action="{{ route('admin.reports') }}" method="GET" class="flex flex-wrap items-center gap-4 text-xs">
            <div>
                <label class="block text-[11px] font-bold text-slate-500 uppercase tracking-wider mb-1">Date From</label>
                <input type="date" name="date_from" value="{{ $from }}"
                       class="px-3 py-2 rounded-xl border border-slate-300 focus:ring-2 focus:ring-emerald-500 focus:outline-none">
            </div>
            <div>
                <label class="block text-[11px] font-bold text-slate-500 uppercase tracking-wider mb-1">Date To</label>
                <input type="date" name="date_to" value="{{ $to }}"
                       class="px-3 py-2 rounded-xl border border-slate-300 focus:ring-2 focus:ring-emerald-500 focus:outline-none">
            </div>
            <div class="self-end pt-1">
                <button type="submit" class="px-4 py-2 bg-slate-800 hover:bg-slate-900 text-white font-bold rounded-xl transition">
                    Filter Period
                </button>
            </div>
        </form>
    </div>

    <!-- Summary Metrics -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="bg-white rounded-2xl p-5 border border-slate-200/80 shadow-sm">
            <p class="text-xs font-bold text-slate-500 uppercase tracking-wider">Revenue (Period)</p>
            <h3 class="text-2xl font-black text-slate-900 mt-1">₹{{ number_format($totalRevenue, 2) }}</h3>
            <p class="text-[11px] text-slate-400 mt-1">{{ $orderCount }} Total Orders</p>
        </div>

        <div class="bg-white rounded-2xl p-5 border border-slate-200/80 shadow-sm">
            <p class="text-xs font-bold text-slate-500 uppercase tracking-wider">Payment Breakdown</p>
            <h3 class="text-xl font-black text-slate-900 mt-1">Razorpay: {{ $onlineOrders }}</h3>
            <p class="text-[11px] text-slate-500 mt-1">COD: {{ $codOrders }} orders</p>
        </div>

        <div class="bg-white rounded-2xl p-5 border border-slate-200/80 shadow-sm">
            <p class="text-xs font-bold text-slate-500 uppercase tracking-wider">Inventory Valuation</p>
            <h3 class="text-2xl font-black text-emerald-600 mt-1">₹{{ number_format($totalInventoryValuation, 2) }}</h3>
            <p class="text-[11px] text-slate-400 mt-1">{{ number_format($totalInventoryStock) }} Total Units in Stock</p>
        </div>

        <div class="bg-white rounded-2xl p-5 border border-slate-200/80 shadow-sm">
            <p class="text-xs font-bold text-slate-500 uppercase tracking-wider">Stock Deficits</p>
            <h3 class="text-2xl font-black text-rose-600 mt-1">{{ $lowStockCount }}</h3>
            <p class="text-[11px] text-rose-500 mt-1">Items at or below 5 units</p>
        </div>
    </div>

    <!-- Top Performing Products in Period -->
    <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-hidden">
        <div class="p-5 border-b border-slate-200 flex items-center justify-between">
            <div>
                <h3 class="text-sm font-bold text-slate-900 uppercase tracking-wider">Top Selling Products in Selected Range</h3>
                <p class="text-xs text-slate-500">Sorted by gross unit volume sold</p>
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs text-slate-600">
                <thead class="bg-slate-50 text-[11px] font-bold text-slate-400 uppercase tracking-wider border-b border-slate-200">
                    <tr>
                        <th class="px-5 py-3">Product Name</th>
                        <th class="px-5 py-3">SKU</th>
                        <th class="px-5 py-3">Units Sold</th>
                        <th class="px-5 py-3 text-right">Gross Sales (₹)</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($topProducts as $tp)
                        <tr class="hover:bg-slate-50">
                            <td class="px-5 py-3 font-bold text-slate-800">{{ $tp->name }}</td>
                            <td class="px-5 py-3 font-mono text-slate-500">{{ $tp->sku }}</td>
                            <td class="px-5 py-3">
                                <span class="px-2.5 py-0.5 rounded-full bg-emerald-100 text-emerald-800 font-bold text-[11px]">
                                    {{ $tp->units_sold }}
                                </span>
                            </td>
                            <td class="px-5 py-3 text-right font-black text-slate-900">
                                ₹{{ number_format($tp->gross_sales, 2) }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="px-5 py-8 text-center text-slate-400">No product sales found in the selected date range.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>
@endsection
