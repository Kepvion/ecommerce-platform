@extends('layouts.app')

@section('title', 'Order Details - ' . $order->order_number)

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <div class="flex flex-col md:flex-row gap-8">
        @include('frontend.customer._sidebar')

        <div class="flex-1 space-y-6">
            <div class="bg-white p-6 sm:p-8 rounded-3xl border border-slate-200/80 shadow-sm space-y-6">
                
                <div class="flex flex-col sm:flex-row justify-between sm:items-center pb-4 border-b border-slate-100 gap-2">
                    <div>
                        <a href="{{ route('customer.orders') }}" class="text-xs text-slate-400 hover:text-slate-600 font-semibold">&larr; Back to all orders</a>
                        <h1 class="text-xl font-black text-slate-900 mt-1">Order #{{ $order->order_number }}</h1>
                    </div>
                    <div class="flex items-center space-x-2">
                        <span class="px-3 py-1 rounded-full text-xs font-bold border {{ $order->status_badge }}">
                            {{ ucfirst($order->status) }}
                        </span>
                        <a href="{{ route('customer.orders.track', $order->order_number) }}" class="px-3 py-1.5 bg-slate-900 text-white text-xs font-bold rounded-lg transition">
                            Track Shipment
                        </a>
                    </div>
                </div>

                <!-- Line Items Table -->
                <div class="space-y-4">
                    <h3 class="text-xs font-bold uppercase tracking-wider text-slate-400">Items Ordered</h3>
                    <div class="divide-y divide-slate-100 border border-slate-100 rounded-2xl overflow-hidden">
                        @foreach($order->items as $item)
                            <div class="p-4 flex items-center justify-between gap-4">
                                <div class="flex items-center space-x-3">
                                    <img src="{{ $item->product->primary_image_url ?? '' }}" alt="{{ $item->product_name }}" class="w-14 h-14 object-contain rounded-xl bg-slate-50 p-1 flex-shrink-0" />
                                    <div>
                                        <h4 class="text-xs font-bold text-slate-900">{{ $item->product_name }}</h4>
                                        @if($item->variant_details)
                                            <p class="text-[11px] text-slate-400">{{ $item->variant_details }}</p>
                                        @endif
                                        <p class="text-[11px] text-slate-500">{{ $item->quantity }} x {{ \App\Models\Setting::get('currency_symbol', '₹') }}{{ number_format($item->unit_price, 2) }}</p>
                                    </div>
                                </div>
                                <span class="text-sm font-black text-slate-900">{{ \App\Models\Setting::get('currency_symbol', '₹') }}{{ number_format($item->subtotal, 2) }}</span>
                            </div>
                        @endforeach
                    </div>
                </div>

                <!-- Address & Totals Grid -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-6 pt-4">
                    <div class="p-4 bg-slate-50 rounded-2xl border border-slate-100 text-xs text-slate-700 space-y-2">
                        <h4 class="font-bold text-slate-900 uppercase tracking-wider text-[11px]">Delivery Address</h4>
                        <p class="font-semibold">{{ $order->shipping_address['full_name'] ?? '' }} ({{ $order->shipping_address['phone'] ?? '' }})</p>
                        <p>{{ $order->shipping_address['address_line1'] ?? '' }}, {{ $order->shipping_address['address_line2'] ?? '' }}</p>
                        <p>{{ $order->shipping_address['city'] ?? '' }}, {{ $order->shipping_address['state'] ?? '' }} - {{ $order->shipping_address['postal_code'] ?? '' }}</p>
                    </div>

                    <div class="p-4 bg-slate-50 rounded-2xl border border-slate-100 text-xs text-slate-700 space-y-2">
                        <h4 class="font-bold text-slate-900 uppercase tracking-wider text-[11px]">Payment Summary</h4>
                        <div class="flex justify-between"><span>Subtotal:</span> <span class="font-bold">{{ \App\Models\Setting::get('currency_symbol', '₹') }}{{ number_format($order->subtotal, 2) }}</span></div>
                        @if($order->discount_amount > 0)
                            <div class="flex justify-between text-emerald-700"><span>Coupon Discount:</span> <span class="font-bold">-{{ \App\Models\Setting::get('currency_symbol', '₹') }}{{ number_format($order->discount_amount, 2) }}</span></div>
                        @endif
                        <div class="flex justify-between"><span>Shipping:</span> <span class="font-bold">{{ \App\Models\Setting::get('currency_symbol', '₹') }}{{ number_format($order->shipping_fee, 2) }}</span></div>
                        <div class="border-t border-slate-200 pt-2 flex justify-between text-sm font-black text-slate-900">
                            <span>Total Amount:</span>
                            <span>{{ \App\Models\Setting::get('currency_symbol', '₹') }}{{ number_format($order->total_amount, 2) }}</span>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>
</div>
@endsection
