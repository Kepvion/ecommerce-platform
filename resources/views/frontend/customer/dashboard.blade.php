@extends('layouts.app')

@section('title', 'Customer Dashboard')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <div class="flex flex-col md:flex-row gap-8">
        
        <!-- Account Sidebar Navigation -->
        @include('frontend.customer._sidebar')

        <!-- Main Account Content Area -->
        <div class="flex-1 space-y-8">
            <!-- Welcome Header -->
            <div class="bg-gradient-to-r from-slate-900 to-indigo-950 p-8 rounded-3xl text-white flex items-center justify-between shadow-lg">
                <div>
                    <h1 class="text-2xl font-black">Hello, {{ $user->name }}!</h1>
                    <p class="text-xs text-slate-300 mt-1">Manage your orders, profile details, and delivery addresses.</p>
                </div>
                <div class="hidden sm:block">
                    <span class="px-3 py-1 bg-white/10 rounded-full text-xs font-semibold text-emerald-400 border border-white/20">
                        Active Customer
                    </span>
                </div>
            </div>

            <!-- Stats Grid -->
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-6">
                <div class="bg-white p-6 rounded-2xl border border-slate-200/80 shadow-sm flex items-center space-x-4">
                    <div class="w-12 h-12 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center text-xl">
                        <i class="fa-solid fa-box"></i>
                    </div>
                    <div>
                        <span class="text-xs font-semibold text-slate-400 block">Total Orders</span>
                        <span class="text-xl font-black text-slate-900">{{ $orderCount }}</span>
                    </div>
                </div>

                <div class="bg-white p-6 rounded-2xl border border-slate-200/80 shadow-sm flex items-center space-x-4">
                    <div class="w-12 h-12 rounded-xl bg-rose-50 text-rose-600 flex items-center justify-center text-xl">
                        <i class="fa-solid fa-heart"></i>
                    </div>
                    <div>
                        <span class="text-xs font-semibold text-slate-400 block">Wishlist Items</span>
                        <span class="text-xl font-black text-slate-900">{{ $wishlistCount }}</span>
                    </div>
                </div>

                <div class="bg-white p-6 rounded-2xl border border-slate-200/80 shadow-sm flex items-center space-x-4">
                    <div class="w-12 h-12 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center text-xl">
                        <i class="fa-solid fa-map-location-dot"></i>
                    </div>
                    <div>
                        <span class="text-xs font-semibold text-slate-400 block">Saved Addresses</span>
                        <span class="text-xl font-black text-slate-900">{{ $user->addresses()->count() }}</span>
                    </div>
                </div>
            </div>

            <!-- Recent Orders -->
            <div class="bg-white p-6 rounded-3xl border border-slate-200/80 shadow-sm space-y-4">
                <div class="flex items-center justify-between pb-3 border-b border-slate-100">
                    <h2 class="text-base font-black text-slate-900">Recent Orders</h2>
                    <a href="{{ route('customer.orders') }}" class="text-xs font-bold text-primary-600 hover:underline">View All &rarr;</a>
                </div>

                @if($recentOrders->count() > 0)
                    <div class="divide-y divide-slate-100">
                        @foreach($recentOrders as $order)
                            <div class="py-4 flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
                                <div>
                                    <span class="font-extrabold text-sm text-slate-900">{{ $order->order_number }}</span>
                                    <span class="text-xs text-slate-400 ml-2">{{ $order->created_at->format('M d, Y') }}</span>
                                    <div class="text-xs text-slate-600 mt-1">
                                        {{ $order->items->count() }} item(s) &bull; Total: {{ \App\Models\Setting::get('currency_symbol', '₹') }}{{ number_format($order->total_amount, 2) }}
                                    </div>
                                </div>
                                <div class="flex items-center space-x-3 w-full sm:w-auto justify-between sm:justify-end">
                                    <span class="px-3 py-1 rounded-full text-xs font-bold border {{ $order->status_badge }}">
                                        {{ ucfirst($order->status) }}
                                    </span>
                                    <a href="{{ route('customer.orders.details', $order->order_number) }}" class="px-4 py-1.5 bg-slate-100 hover:bg-slate-200 text-slate-800 text-xs font-semibold rounded-lg transition">
                                        Details
                                    </a>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <p class="text-xs text-slate-400 py-4 text-center">You haven't placed any orders yet.</p>
                @endif
            </div>

        </div>
    </div>
</div>
@endsection
