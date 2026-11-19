@extends('layouts.app')

@section('title', 'Checkout')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8" x-data="{
    useNewAddress: {{ $addresses->count() === 0 ? 'true' : 'false' }},
    paymentMethod: 'razorpay'
}">
    <h1 class="text-2xl sm:text-3xl font-black text-slate-900 tracking-tight mb-8">Checkout</h1>

    <form action="{{ route('checkout.process') }}" method="POST">
        @csrf

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            
            <!-- Left 2 Cols: Addresses & Payment Selection -->
            <div class="lg:col-span-2 space-y-6">
                
                <!-- Shipping Address Section -->
                <div class="bg-white p-6 sm:p-8 rounded-3xl border border-slate-200/80 shadow-sm space-y-6">
                    <div class="flex items-center justify-between pb-4 border-b border-slate-100">
                        <div class="flex items-center space-x-2">
                            <span class="w-7 h-7 rounded-full bg-slate-900 text-white flex items-center justify-center text-xs font-bold">1</span>
                            <h2 class="text-base font-black text-slate-900">Shipping Address</h2>
                        </div>
                        @if($addresses->count() > 0)
                            <button type="button" @click="useNewAddress = !useNewAddress" class="text-xs font-bold text-primary-600 hover:underline">
                                <span x-show="!useNewAddress">+ Add New Address</span>
                                <span x-show="useNewAddress">Select Saved Address</span>
                            </button>
                        @endif
                    </div>

                    <!-- Saved Addresses Selection -->
                    @if($addresses->count() > 0)
                        <div x-show="!useNewAddress" class="space-y-3">
                            @foreach($addresses as $addr)
                                <label class="flex items-start p-4 rounded-2xl border cursor-pointer transition {{ $addr->is_default ? 'border-primary-500 bg-primary-50/20' : 'border-slate-200 hover:border-slate-300' }}">
                                    <input type="radio" name="address_id" value="{{ $addr->id }}" {{ $addr->is_default ? 'checked' : '' }} class="mt-1 text-primary-600 focus:ring-primary-500">
                                    <div class="ml-3 text-xs text-slate-700 leading-relaxed">
                                        <span class="font-bold text-slate-900 text-sm block">{{ $addr->full_name }} ({{ $addr->phone }})</span>
                                        <span>{{ $addr->formatted_address }}</span>
                                    </div>
                                </label>
                            @endforeach
                        </div>
                    @endif

                    <!-- New Address Form -->
                    <div x-show="useNewAddress" class="space-y-4">
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-xs font-bold text-slate-600 mb-1">Full Name *</label>
                                <input type="text" name="full_name" value="{{ old('full_name', $user->name ?? '') }}" class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs text-slate-800" />
                            </div>
                            <div>
                                <label class="block text-xs font-bold text-slate-600 mb-1">Phone Number *</label>
                                <input type="text" name="phone" value="{{ old('phone', $user->phone ?? '') }}" class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs text-slate-800" />
                            </div>
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-slate-600 mb-1">Street Address Line 1 *</label>
                            <input type="text" name="address_line1" value="{{ old('address_line1') }}" placeholder="Flat / House / Street" class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs text-slate-800" />
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-slate-600 mb-1">Address Line 2 (Optional)</label>
                            <input type="text" name="address_line2" value="{{ old('address_line2') }}" placeholder="Apartment, suite, landmark" class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs text-slate-800" />
                        </div>

                        <div class="grid grid-cols-3 gap-3">
                            <div>
                                <label class="block text-xs font-bold text-slate-600 mb-1">City *</label>
                                <input type="text" name="city" value="{{ old('city') }}" class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs text-slate-800" />
                            </div>
                            <div>
                                <label class="block text-xs font-bold text-slate-600 mb-1">State *</label>
                                <input type="text" name="state" value="{{ old('state') }}" class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs text-slate-800" />
                            </div>
                            <div>
                                <label class="block text-xs font-bold text-slate-600 mb-1">Postal Code *</label>
                                <input type="text" name="postal_code" value="{{ old('postal_code') }}" class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs text-slate-800" />
                            </div>
                        </div>

                        <div class="flex items-center space-x-2 pt-2">
                            <input type="checkbox" name="save_address" value="1" checked id="saveAddr" class="rounded text-primary-600 focus:ring-primary-500">
                            <label for="saveAddr" class="text-xs text-slate-600 font-medium">Save this address to my profile address book</label>
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-600 mb-1">Delivery Instructions / Notes (Optional)</label>
                        <textarea name="notes" rows="2" placeholder="e.g. Leave at front door or call before arriving" class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs text-slate-800"></textarea>
                    </div>

                </div>

                <!-- Payment Method Section -->
                <div class="bg-white p-6 sm:p-8 rounded-3xl border border-slate-200/80 shadow-sm space-y-6">
                    <div class="flex items-center space-x-2 pb-4 border-b border-slate-100">
                        <span class="w-7 h-7 rounded-full bg-slate-900 text-white flex items-center justify-center text-xs font-bold">2</span>
                        <h2 class="text-base font-black text-slate-900">Payment Method</h2>
                    </div>

                    <div class="space-y-3">
                        <!-- Razorpay Online -->
                        <label class="flex items-start p-4 rounded-2xl border cursor-pointer transition"
                               :class="paymentMethod === 'razorpay' ? 'border-primary-600 bg-primary-50/20' : 'border-slate-200 hover:border-slate-300'">
                            <input type="radio" name="payment_method" value="razorpay" x-model="paymentMethod" class="mt-1 text-primary-600 focus:ring-primary-500">
                            <div class="ml-3 flex-1">
                                <div class="flex items-center justify-between">
                                    <span class="font-extrabold text-slate-900 text-sm">Online Payment (Razorpay)</span>
                                    <span class="px-2 py-0.5 bg-emerald-100 text-emerald-800 text-[10px] font-bold rounded">Instant & Secure</span>
                                </div>
                                <p class="text-xs text-slate-500 mt-1">UPI (GPay, PhonePe, Paytm), Credit/Debit Cards, NetBanking, and Wallets.</p>
                            </div>
                        </label>

                        <!-- Cash on Delivery -->
                        @if(\App\Models\Setting::get('enable_cod', '1') === '1')
                            <label class="flex items-start p-4 rounded-2xl border cursor-pointer transition"
                                   :class="paymentMethod === 'cod' ? 'border-primary-600 bg-primary-50/20' : 'border-slate-200 hover:border-slate-300'">
                                <input type="radio" name="payment_method" value="cod" x-model="paymentMethod" class="mt-1 text-primary-600 focus:ring-primary-500">
                                <div class="ml-3 flex-1">
                                    <div class="flex items-center justify-between">
                                        <span class="font-extrabold text-slate-900 text-sm">Cash on Delivery (COD)</span>
                                        <span class="px-2 py-0.5 bg-slate-100 text-slate-700 text-[10px] font-bold rounded">Pay at Doorstep</span>
                                    </div>
                                    <p class="text-xs text-slate-500 mt-1">Pay with cash or digital scanner upon delivery of your package.</p>
                                </div>
                            </label>
                        @endif
                    </div>
                </div>

            </div>

            <!-- Right 1 Col: Summary & Confirmation -->
            <div class="space-y-6">
                <div class="bg-white p-6 rounded-3xl border border-slate-200/80 shadow-sm space-y-4">
                    <h3 class="text-base font-black text-slate-900 border-b border-slate-100 pb-3">Your Order</h3>

                    <!-- Mini items list -->
                    <div class="divide-y divide-slate-100 max-h-60 overflow-y-auto pr-1">
                        @foreach($cart['items'] as $item)
                            <div class="py-2.5 flex items-center justify-between text-xs">
                                <div class="flex items-center space-x-2">
                                    <span class="font-bold text-slate-900">{{ $item['quantity'] }}x</span>
                                    <span class="text-slate-700 truncate max-w-[130px]">{{ $item['name'] }}</span>
                                </div>
                                <span class="font-bold text-slate-900">{{ \App\Models\Setting::get('currency_symbol', '₹') }}{{ number_format($item['subtotal'], 2) }}</span>
                            </div>
                        @endforeach
                    </div>

                    <!-- Breakdown -->
                    <div class="border-t border-slate-100 pt-3 space-y-2 text-xs text-slate-600">
                        <div class="flex justify-between">
                            <span>Subtotal</span>
                            <span class="font-semibold text-slate-900">{{ \App\Models\Setting::get('currency_symbol', '₹') }}{{ number_format($cart['subtotal'], 2) }}</span>
                        </div>
                        @if($cart['discount'] > 0)
                            <div class="flex justify-between text-emerald-700">
                                <span>Discount</span>
                                <span class="font-semibold">-{{ \App\Models\Setting::get('currency_symbol', '₹') }}{{ number_format($cart['discount'], 2) }}</span>
                            </div>
                        @endif
                        <div class="flex justify-between">
                            <span>Shipping</span>
                            @if($cart['shipping'] > 0)
                                <span class="font-semibold text-slate-900">{{ \App\Models\Setting::get('currency_symbol', '₹') }}{{ number_format($cart['shipping'], 2) }}</span>
                            @else
                                <span class="font-bold text-emerald-600">FREE</span>
                            @endif
                        </div>
                    </div>

                    <div class="border-t border-slate-100 pt-3 flex justify-between items-baseline">
                        <span class="text-sm font-bold text-slate-900">Total Payable</span>
                        <span class="text-2xl font-black text-slate-900">{{ \App\Models\Setting::get('currency_symbol', '₹') }}{{ number_format($cart['total'], 2) }}</span>
                    </div>

                    <button type="submit" class="w-full py-4 bg-brand-600 hover:bg-brand-700 text-white font-black text-sm rounded-xl shadow-xl hover:shadow-brand-600/30 transition flex items-center justify-center space-x-2">
                        <i class="fa-solid fa-lock text-xs"></i>
                        <span>Place Order Now</span>
                    </button>
                    
                    <p class="text-[11px] text-center text-slate-400">By placing your order, you agree to our Terms and Conditions.</p>
                </div>
            </div>

        </div>
    </form>
</div>
@endsection
