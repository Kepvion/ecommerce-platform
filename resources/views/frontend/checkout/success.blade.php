@extends('layouts.app')

@section('title', 'Order Confirmed - ' . $order->order_number)

@section('content')
<div class="max-w-3xl mx-auto px-4 py-16 text-center space-y-8">
    <div class="bg-white p-8 sm:p-12 rounded-3xl border border-slate-200/80 shadow-xl space-y-6">
        
        <div class="w-20 h-20 bg-emerald-100 rounded-full flex items-center justify-center text-emerald-600 mx-auto text-3xl shadow-sm">
            <i class="fa-solid fa-circle-check"></i>
        </div>

        <div class="space-y-2">
            <span class="px-3 py-1 bg-emerald-50 text-emerald-700 text-xs font-extrabold uppercase tracking-wider rounded-full border border-emerald-200">
                Order Status: {{ ucfirst($order->status) }}
            </span>
            <h1 class="text-3xl font-black text-slate-900 tracking-tight">Thank You For Your Order!</h1>
            <p class="text-sm text-slate-500">Your order has been received and is being processed by our fulfillment team.</p>
        </div>

        <div class="p-6 bg-slate-50 rounded-2xl border border-slate-100 text-left space-y-4">
            <div class="flex flex-col sm:flex-row justify-between sm:items-center pb-4 border-b border-slate-200 gap-2">
                <div>
                    <span class="text-xs text-slate-400 block font-semibold">ORDER NUMBER</span>
                    <span class="text-base font-black text-slate-900">{{ $order->order_number }}</span>
                </div>
                <div>
                    <span class="text-xs text-slate-400 block font-semibold">DATE PLACED</span>
                    <span class="text-xs font-bold text-slate-800">{{ $order->created_at->format('M d, Y - h:i A') }}</span>
                </div>
                <div>
                    <span class="text-xs text-slate-400 block font-semibold">PAYMENT METHOD</span>
                    <span class="text-xs font-bold text-slate-800 uppercase">{{ $order->payment_method }} ({{ ucfirst($order->payment_status) }})</span>
                </div>
            </div>

            <!-- Ordered items snippet -->
            <div class="space-y-3">
                <span class="text-xs font-bold text-slate-400 uppercase tracking-wider block">Items Purchased</span>
                @foreach($order->items as $item)
                    <div class="flex items-center justify-between text-xs">
                        <span class="text-slate-700 font-medium">{{ $item->quantity }}x {{ $item->product_name }}</span>
                        <span class="font-bold text-slate-900">{{ \App\Models\Setting::get('currency_symbol', '₹') }}{{ number_format($item->subtotal, 2) }}</span>
                    </div>
                @endforeach
            </div>

            <div class="border-t border-slate-200 pt-4 flex justify-between items-baseline text-sm">
                <span class="font-bold text-slate-900">Total Paid</span>
                <span class="text-xl font-black text-slate-900">{{ \App\Models\Setting::get('currency_symbol', '₹') }}{{ number_format($order->total_amount, 2) }}</span>
            </div>
        </div>

        <div class="flex flex-col sm:flex-row items-center justify-center gap-4 pt-4">
            <a href="{{ route('customer.orders.details', $order->order_number) }}" class="w-full sm:w-auto px-6 py-3 bg-slate-900 hover:bg-slate-800 text-white text-xs font-bold uppercase tracking-wider rounded-xl transition">
                View Order Details
            </a>
            <a href="{{ route('shop.index') }}" class="w-full sm:w-auto px-6 py-3 bg-slate-100 hover:bg-slate-200 text-slate-800 text-xs font-bold uppercase tracking-wider rounded-xl transition">
                Continue Shopping
            </a>
        </div>

    </div>
</div>
@endsection
