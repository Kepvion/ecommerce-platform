@extends('layouts.app')

@section('title', 'Shopping Cart')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <h1 class="text-2xl sm:text-3xl font-black text-slate-900 tracking-tight mb-8">Shopping Cart</h1>

    @if(!empty($cart['items']))
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            
            <!-- Items Table -->
            <div class="lg:col-span-2 space-y-4">
                <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-hidden">
                    <div class="divide-y divide-slate-100">
                        @foreach($cart['items'] as $item)
                            <div class="p-4 sm:p-6 flex flex-col sm:flex-row items-center gap-4 justify-between">
                                <div class="flex items-center space-x-4 w-full sm:w-auto">
                                    <img src="{{ $item['image'] }}" alt="{{ $item['name'] }}" class="w-16 h-16 sm:w-20 sm:h-20 object-contain rounded-xl bg-slate-50 border border-slate-100 p-1 flex-shrink-0" />
                                    <div>
                                        <h3 class="text-sm font-bold text-slate-900 hover:text-primary-600 transition">
                                            <a href="{{ route('product.show', $item['slug']) }}">{{ $item['name'] }}</a>
                                        </h3>
                                        @if($item['variant_details'])
                                            <p class="text-xs text-slate-500 mt-0.5">{{ $item['variant_details'] }}</p>
                                        @endif
                                        <p class="text-xs text-slate-400 mt-0.5">Unit Price: {{ \App\Models\Setting::get('currency_symbol', '₹') }}{{ number_format($item['unit_price'], 2) }}</p>
                                    </div>
                                </div>

                                <div class="flex items-center justify-between sm:justify-end space-x-6 w-full sm:w-auto">
                                    <!-- Quantity Selector -->
                                    <form action="{{ route('cart.update') }}" method="POST" class="flex items-center border border-slate-200 rounded-lg bg-slate-50 p-1">
                                        @csrf
                                        <input type="hidden" name="key" value="{{ $item['key'] }}">
                                        <button type="submit" name="quantity" value="{{ $item['quantity'] - 1 }}" class="w-6 h-6 flex items-center justify-center text-slate-600 hover:text-slate-900 rounded font-bold">
                                            -
                                        </button>
                                        <span class="w-8 text-center text-xs font-bold text-slate-900">{{ $item['quantity'] }}</span>
                                        <button type="submit" name="quantity" value="{{ $item['quantity'] + 1 }}" class="w-6 h-6 flex items-center justify-center text-slate-600 hover:text-slate-900 rounded font-bold">
                                            +
                                        </button>
                                    </form>

                                    <!-- Subtotal -->
                                    <span class="text-sm font-black text-slate-900 w-24 text-right">
                                        {{ \App\Models\Setting::get('currency_symbol', '₹') }}{{ number_format($item['subtotal'], 2) }}
                                    </span>

                                    <!-- Remove -->
                                    <form action="{{ route('cart.remove') }}" method="POST">
                                        @csrf
                                        <input type="hidden" name="key" value="{{ $item['key'] }}">
                                        <button type="submit" class="text-slate-400 hover:text-rose-600 transition p-1" title="Remove Item">
                                            <i class="fa-regular fa-trash-can"></i>
                                        </button>
                                    </form>
                                </div>
                            </div>
                        @endforeach
                    </div>

                    <div class="p-4 bg-slate-50 border-t border-slate-100 flex items-center justify-between">
                        <a href="{{ route('shop.index') }}" class="text-xs font-bold text-primary-600 hover:text-primary-700">
                            &larr; Continue Shopping
                        </a>
                        <form action="{{ route('cart.clear') }}" method="POST">
                            @csrf
                            <button type="submit" class="text-xs text-rose-600 font-semibold hover:underline">
                                Clear Cart
                            </button>
                        </form>
                    </div>
                </div>
            </div>

            <!-- Summary Card -->
            <div class="space-y-6">
                <!-- Coupon Box -->
                <div class="bg-white p-6 rounded-2xl border border-slate-200/80 shadow-sm space-y-3">
                    <h3 class="text-xs font-bold uppercase tracking-wider text-slate-400">Apply Coupon Code</h3>
                    @if(empty($cart['coupon']))
                        <form action="{{ route('cart.coupon.apply') }}" method="POST" class="flex space-x-2">
                            @csrf
                            <input type="text" name="coupon_code" placeholder="e.g. WELCOME10" required 
                                   class="flex-1 px-3 py-2 bg-slate-50 border border-slate-200 rounded-lg text-xs uppercase font-bold text-slate-800 focus:ring-2 focus:ring-primary-500" />
                            <button type="submit" class="px-4 py-2 bg-slate-900 hover:bg-slate-800 text-white text-xs font-bold rounded-lg transition">Apply</button>
                        </form>
                    @else
                        <div class="flex items-center justify-between p-3 bg-emerald-50 border border-emerald-200 rounded-xl text-xs">
                            <div>
                                <span class="font-extrabold text-emerald-800 uppercase">{{ $cart['coupon']['code'] }}</span>
                                <span class="block text-[11px] text-emerald-600">You saved {{ \App\Models\Setting::get('currency_symbol', '₹') }}{{ number_format($cart['discount'], 2) }}</span>
                            </div>
                            <form action="{{ route('cart.coupon.remove') }}" method="POST">
                                @csrf
                                <button type="submit" class="text-rose-600 hover:text-rose-800 font-bold text-xs">Remove</button>
                            </form>
                        </div>
                    @endif
                </div>

                <!-- Order Calculation Breakdown -->
                <div class="bg-white p-6 rounded-2xl border border-slate-200/80 shadow-sm space-y-4">
                    <h3 class="text-base font-black text-slate-900 border-b border-slate-100 pb-3">Order Summary</h3>
                    
                    <div class="space-y-2.5 text-xs text-slate-600">
                        <div class="flex justify-between">
                            <span>Subtotal ({{ $cart['item_count'] }} items)</span>
                            <span class="font-semibold text-slate-900">{{ \App\Models\Setting::get('currency_symbol', '₹') }}{{ number_format($cart['subtotal'], 2) }}</span>
                        </div>
                        @if($cart['discount'] > 0)
                            <div class="flex justify-between text-emerald-700">
                                <span>Coupon Discount</span>
                                <span class="font-semibold">-{{ \App\Models\Setting::get('currency_symbol', '₹') }}{{ number_format($cart['discount'], 2) }}</span>
                            </div>
                        @endif
                        <div class="flex justify-between">
                            <span>Estimated Shipping</span>
                            @if($cart['shipping'] > 0)
                                <span class="font-semibold text-slate-900">{{ \App\Models\Setting::get('currency_symbol', '₹') }}{{ number_format($cart['shipping'], 2) }}</span>
                            @else
                                <span class="font-bold text-emerald-600 uppercase">FREE</span>
                            @endif
                        </div>
                    </div>

                    <div class="border-t border-slate-100 pt-3 flex justify-between items-baseline">
                        <span class="text-sm font-bold text-slate-900">Total Amount</span>
                        <span class="text-2xl font-black text-slate-900">{{ \App\Models\Setting::get('currency_symbol', '₹') }}{{ number_format($cart['total'], 2) }}</span>
                    </div>

                    <a href="{{ route('checkout.index') }}" class="block w-full py-3.5 bg-brand-600 hover:bg-brand-700 text-white font-black text-center text-sm rounded-xl shadow-lg hover:shadow-brand-600/30 transition">
                        Proceed to Checkout &rarr;
                    </a>
                </div>
            </div>

        </div>
    @else
        <div class="bg-white rounded-3xl border border-slate-200 p-12 text-center space-y-4 max-w-lg mx-auto">
            <div class="w-20 h-20 bg-slate-100 rounded-full flex items-center justify-center mx-auto text-slate-400 text-3xl">
                <i class="fa-solid fa-cart-shopping"></i>
            </div>
            <h2 class="text-xl font-black text-slate-900">Your cart is empty</h2>
            <p class="text-xs text-slate-500 leading-relaxed">Looks like you haven't added anything to your cart yet. Explore our top products and find great deals!</p>
            <a href="{{ route('shop.index') }}" class="inline-block px-7 py-3 bg-primary-600 hover:bg-primary-700 text-white text-xs font-bold uppercase tracking-wider rounded-xl shadow-md transition">
                Start Shopping Now
            </a>
        </div>
    @endif
</div>
@endsection
