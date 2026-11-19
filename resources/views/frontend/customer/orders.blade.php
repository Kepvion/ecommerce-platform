@extends('layouts.app')

@section('title', 'My Orders')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <div class="flex flex-col md:flex-row gap-8">
        @include('frontend.customer._sidebar')

        <div class="flex-1 space-y-6">
            <div class="bg-white p-6 sm:p-8 rounded-3xl border border-slate-200/80 shadow-sm space-y-6">
                <h1 class="text-base font-black text-slate-900 border-b border-slate-100 pb-4">My Orders</h1>

                @if($orders->count() > 0)
                    <div class="divide-y divide-slate-100">
                        @foreach($orders as $order)
                            <div class="py-5 space-y-4">
                                <div class="flex flex-col sm:flex-row justify-between sm:items-center gap-2">
                                    <div>
                                        <span class="text-sm font-black text-slate-900">{{ $order->order_number }}</span>
                                        <span class="text-xs text-slate-400 ml-2">{{ $order->created_at->format('M d, Y - h:i A') }}</span>
                                    </div>
                                    <div class="flex items-center space-x-2">
                                        <span class="px-3 py-1 rounded-full text-xs font-bold border {{ $order->status_badge }}">
                                            {{ ucfirst($order->status) }}
                                        </span>
                                        <a href="{{ route('customer.orders.track', $order->order_number) }}" class="px-3 py-1 bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-semibold rounded-lg transition">
                                            Track
                                        </a>
                                        <a href="{{ route('customer.orders.details', $order->order_number) }}" class="px-3 py-1 bg-primary-600 hover:bg-primary-700 text-white text-xs font-semibold rounded-lg transition">
                                            View
                                        </a>
                                    </div>
                                </div>

                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-2 text-xs text-slate-600 bg-slate-50 p-3 rounded-xl">
                                    <div><span class="font-bold">Total:</span> {{ \App\Models\Setting::get('currency_symbol', '₹') }}{{ number_format($order->total_amount, 2) }}</div>
                                    <div><span class="font-bold">Payment:</span> {{ strtoupper($order->payment_method) }} ({{ ucfirst($order->payment_status) }})</div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                    <div class="pt-4">
                        {{ $orders->links() }}
                    </div>
                @else
                    <div class="text-center py-12 space-y-3">
                        <div class="w-16 h-16 bg-slate-100 rounded-full flex items-center justify-center mx-auto text-slate-400 text-2xl">
                            <i class="fa-solid fa-clipboard-list"></i>
                        </div>
                        <h3 class="font-bold text-slate-900">No orders placed yet</h3>
                        <a href="{{ route('shop.index') }}" class="inline-block text-xs font-bold text-primary-600 hover:underline">Start shopping &rarr;</a>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
