@extends('layouts.admin')

@section('title', 'Orders Management')
@section('page-title', 'Customer Orders')

@section('content')
<div class="space-y-5">

    <!-- Filters & Search -->
    <div class="bg-white rounded-2xl p-4 border border-slate-200/80 shadow-sm">
        <form action="{{ route('admin.orders.index') }}" method="GET" class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-5 gap-3 text-xs">
            <div class="relative">
                <span class="absolute inset-y-0 left-0 flex items-center pl-3 text-slate-400">
                    <i class="fa-solid fa-magnifying-glass"></i>
                </span>
                <input type="text" name="search" value="{{ request('search') }}"
                       placeholder="Order # or Customer..."
                       class="w-full pl-9 pr-3 py-2 rounded-xl border border-slate-300 focus:ring-2 focus:ring-emerald-500 focus:outline-none">
            </div>

            <div>
                <select name="status" class="w-full px-3 py-2 rounded-xl border border-slate-300 focus:ring-2 focus:ring-emerald-500 focus:outline-none">
                    <option value="">All Order Statuses</option>
                    <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Pending</option>
                    <option value="confirmed" {{ request('status') == 'confirmed' ? 'selected' : '' }}>Confirmed</option>
                    <option value="processing" {{ request('status') == 'processing' ? 'selected' : '' }}>Processing</option>
                    <option value="shipped" {{ request('status') == 'shipped' ? 'selected' : '' }}>Shipped</option>
                    <option value="delivered" {{ request('status') == 'delivered' ? 'selected' : '' }}>Delivered</option>
                    <option value="cancelled" {{ request('status') == 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                </select>
            </div>

            <div>
                <select name="payment_status" class="w-full px-3 py-2 rounded-xl border border-slate-300 focus:ring-2 focus:ring-emerald-500 focus:outline-none">
                    <option value="">All Payment Statuses</option>
                    <option value="paid" {{ request('payment_status') == 'paid' ? 'selected' : '' }}>Paid</option>
                    <option value="pending" {{ request('payment_status') == 'pending' ? 'selected' : '' }}>Pending</option>
                    <option value="failed" {{ request('payment_status') == 'failed' ? 'selected' : '' }}>Failed</option>
                </select>
            </div>

            <div>
                <input type="date" name="date_from" value="{{ request('date_from') }}"
                       class="w-full px-3 py-2 rounded-xl border border-slate-300 focus:ring-2 focus:ring-emerald-500 focus:outline-none">
            </div>

            <div class="flex items-center space-x-2">
                <button type="submit" class="flex-1 py-2 bg-slate-900 hover:bg-black text-white font-bold rounded-xl transition">
                    Filter
                </button>
                @if(request()->anyFilled(['search', 'status', 'payment_status', 'date_from']))
                    <a href="{{ route('admin.orders.index') }}" class="px-3 py-2 bg-slate-100 hover:bg-slate-200 text-slate-600 font-bold rounded-xl transition">
                        Reset
                    </a>
                @endif
            </div>
        </form>
    </div>

    <!-- Orders Table -->
    <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs text-slate-600">
                <thead class="bg-slate-50 text-[11px] font-bold text-slate-400 uppercase tracking-wider border-b border-slate-200">
                    <tr>
                        <th class="px-5 py-3.5">Order Number</th>
                        <th class="px-4 py-3.5">Date & Time</th>
                        <th class="px-4 py-3.5">Customer</th>
                        <th class="px-4 py-3.5">Total (₹)</th>
                        <th class="px-4 py-3.5">Payment</th>
                        <th class="px-4 py-3.5">Fulfillment Status</th>
                        <th class="px-5 py-3.5 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($orders as $order)
                        <tr class="hover:bg-slate-50 transition">
                            <td class="px-5 py-3.5 font-mono font-bold text-slate-900">
                                <a href="{{ route('admin.orders.show', $order->order_number) }}" class="hover:text-emerald-600 transition">
                                    #{{ $order->order_number }}
                                </a>
                            </td>
                            <td class="px-4 py-3.5 text-slate-500">
                                {{ $order->created_at->format('M d, Y') }}
                                <span class="text-[10px] block text-slate-400">{{ $order->created_at->format('h:i A') }}</span>
                            </td>
                            <td class="px-4 py-3.5">
                                <div class="font-bold text-slate-800">{{ $order->user ? $order->user->name : 'Guest Customer' }}</div>
                                <div class="text-[10px] text-slate-400">{{ $order->shipping_email ?? ($order->user ? $order->user->email : '') }}</div>
                            </td>
                            <td class="px-4 py-3.5 font-black text-slate-900">
                                ₹{{ number_format($order->total_amount, 2) }}
                            </td>
                            <td class="px-4 py-3.5">
                                <span class="px-2 py-0.5 rounded text-[10px] font-bold uppercase {{ $order->payment_status === 'paid' ? 'bg-emerald-100 text-emerald-700' : 'bg-amber-100 text-amber-700' }}">
                                    {{ $order->payment_status }}
                                </span>
                                <span class="text-[10px] text-slate-400 block uppercase font-mono">{{ $order->payment_method }}</span>
                            </td>
                            <td class="px-4 py-3.5">
                                <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold uppercase
                                    @if($order->status === 'delivered') bg-emerald-100 text-emerald-700
                                    @elseif($order->status === 'cancelled') bg-rose-100 text-rose-700
                                    @elseif($order->status === 'shipped') bg-blue-100 text-blue-700
                                    @elseif($order->status === 'processing') bg-purple-100 text-purple-700
                                    @else bg-amber-100 text-amber-700 @endif">
                                    {{ $order->status }}
                                </span>
                            </td>
                            <td class="px-5 py-3.5 text-right space-x-2">
                                <a href="{{ route('admin.orders.show', $order->order_number) }}" class="text-xs font-bold text-emerald-600 hover:text-emerald-800">
                                    Inspect
                                </a>
                                <a href="{{ route('admin.orders.invoice', $order->order_number) }}" target="_blank" class="text-xs font-semibold text-slate-500 hover:text-slate-800">
                                    <i class="fa-solid fa-print"></i>
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-5 py-8 text-center text-slate-400">No orders found matching your search.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($orders->hasPages())
            <div class="p-4 border-t border-slate-200">
                {{ $orders->links() }}
            </div>
        @endif
    </div>

</div>
@endsection
