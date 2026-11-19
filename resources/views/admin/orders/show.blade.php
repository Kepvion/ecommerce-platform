@extends('layouts.admin')

@section('title', 'Order #' . $order->order_number)
@section('page-title', 'Order Details: #' . $order->order_number)

@section('actions')
    <div class="flex items-center space-x-2">
        <a href="{{ route('admin.orders.invoice', $order->order_number) }}" target="_blank" class="inline-flex items-center px-3 py-1.5 text-xs font-semibold rounded-lg bg-white border border-slate-300 text-slate-700 hover:bg-slate-50 transition shadow-sm">
            <i class="fa-solid fa-print mr-1.5 text-slate-400"></i> Print Invoice
        </a>
        <a href="{{ route('admin.orders.index') }}" class="inline-flex items-center px-3 py-1.5 text-xs font-semibold rounded-lg bg-slate-100 text-slate-700 hover:bg-slate-200 transition">
            &larr; Back to Orders
        </a>
    </div>
@endsection

@section('content')
<div class="space-y-6">

    <!-- Top Status Banner -->
    <div class="bg-white rounded-2xl p-6 border border-slate-200/80 shadow-sm flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <div class="flex items-center space-x-3">
                <h2 class="text-xl font-black text-slate-900">Order #{{ $order->order_number }}</h2>
                <span class="px-3 py-1 rounded-full text-xs font-bold uppercase
                    @if($order->status === 'delivered') bg-emerald-100 text-emerald-800
                    @elseif($order->status === 'cancelled') bg-rose-100 text-rose-800
                    @elseif($order->status === 'shipped') bg-blue-100 text-blue-800
                    @elseif($order->status === 'processing') bg-purple-100 text-purple-800
                    @else bg-amber-100 text-amber-800 @endif">
                    {{ $order->status }}
                </span>
            </div>
            <p class="text-xs text-slate-400 mt-1">Placed on {{ $order->created_at->format('F d, Y \a\t h:i A') }}</p>
        </div>

        <!-- Quick Status Update Forms -->
        <div class="flex flex-wrap items-center gap-3">
            <form action="{{ route('admin.orders.status', $order->id) }}" method="POST" class="flex items-center space-x-2">
                @csrf
                @method('PATCH')
                <select name="status" class="px-3 py-1.5 text-xs rounded-xl border border-slate-300 font-semibold focus:ring-2 focus:ring-emerald-500 focus:outline-none">
                    @foreach(['pending', 'confirmed', 'processing', 'shipped', 'delivered', 'cancelled'] as $st)
                        <option value="{{ $st }}" {{ $order->status === $st ? 'selected' : '' }}>Mark as {{ ucfirst($st) }}</option>
                    @endforeach
                </select>
                <button type="submit" class="px-3 py-1.5 bg-slate-900 hover:bg-black text-white font-bold text-xs rounded-xl transition">
                    Update
                </button>
            </form>

            <form action="{{ route('admin.orders.payment_status', $order->id) }}" method="POST" class="flex items-center space-x-2">
                @csrf
                @method('PATCH')
                <select name="payment_status" class="px-3 py-1.5 text-xs rounded-xl border border-slate-300 font-semibold focus:ring-2 focus:ring-emerald-500 focus:outline-none">
                    @foreach(['pending', 'paid', 'failed', 'refunded'] as $pst)
                        <option value="{{ $pst }}" {{ $order->payment_status === $pst ? 'selected' : '' }}>Payment: {{ ucfirst($pst) }}</option>
                    @endforeach
                </select>
                <button type="submit" class="px-3 py-1.5 bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-xs rounded-xl transition">
                    Save
                </button>
            </form>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        
        <!-- Left: Order Items & Breakdown (2 cols) -->
        <div class="lg:col-span-2 space-y-6">
            
            <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-hidden">
                <div class="p-5 border-b border-slate-200">
                    <h3 class="text-xs font-bold text-slate-900 uppercase tracking-wider">Ordered Items ({{ $order->items->count() }})</h3>
                </div>

                <div class="divide-y divide-slate-100">
                    @foreach($order->items as $item)
                        <div class="p-4 flex items-center justify-between">
                            <div class="flex items-center space-x-4">
                                <img src="{{ $item->product && $item->product->primaryImage ? asset('storage/' . $item->product->primaryImage->image_path) : 'https://placehold.co/80x80?text=Item' }}"
                                     class="w-12 h-12 rounded-xl object-cover border border-slate-200 flex-shrink-0">
                                <div>
                                    <h4 class="font-bold text-slate-900 text-xs">{{ $item->product_name }}</h4>
                                    <div class="text-[10px] text-slate-400 font-mono">SKU: {{ $item->sku }}</div>
                                    @if($item->variant_info)
                                        <div class="text-[10px] text-slate-500 mt-0.5">
                                            @foreach($item->variant_info as $k => $v)
                                                <span class="mr-2">{{ ucfirst($k) }}: {{ $v }}</span>
                                            @endforeach
                                        </div>
                                    @endif
                                </div>
                            </div>
                            <div class="text-right">
                                <div class="text-xs font-black text-slate-900">₹{{ number_format($item->subtotal, 2) }}</div>
                                <div class="text-[10px] text-slate-400">{{ $item->quantity }} &times; ₹{{ number_format($item->unit_price, 2) }}</div>
                            </div>
                        </div>
                    @endforeach
                </div>

                <!-- Financial Calculation Summary -->
                <div class="bg-slate-50 p-5 border-t border-slate-200 text-xs space-y-2">
                    <div class="flex justify-between text-slate-600">
                        <span>Items Subtotal:</span>
                        <span class="font-semibold text-slate-900">₹{{ number_format($order->subtotal, 2) }}</span>
                    </div>
                    <div class="flex justify-between text-slate-600">
                        <span>Shipping Delivery Charge:</span>
                        <span class="font-semibold text-slate-900">₹{{ number_format($order->shipping_fee, 2) }}</span>
                    </div>
                    @if($order->discount_amount > 0)
                        <div class="flex justify-between text-emerald-600 font-semibold">
                            <span>Discount / Coupon ({{ $order->coupon_code }}):</span>
                            <span>-₹{{ number_format($order->discount_amount, 2) }}</span>
                        </div>
                    @endif
                    @if($order->tax_amount > 0)
                        <div class="flex justify-between text-slate-600">
                            <span>GST / Tax:</span>
                            <span class="font-semibold text-slate-900">₹{{ number_format($order->tax_amount, 2) }}</span>
                        </div>
                    @endif
                    <div class="flex justify-between text-slate-900 font-black text-base pt-2 border-t border-slate-200">
                        <span>Total Paid Amount:</span>
                        <span class="text-emerald-600">₹{{ number_format($order->total_amount, 2) }}</span>
                    </div>
                </div>
            </div>

            <!-- Tracking & Notes Form -->
            <div class="bg-white rounded-2xl p-6 border border-slate-200/80 shadow-sm">
                <h3 class="text-xs font-bold text-slate-900 uppercase tracking-wider mb-4">Logistics Tracking & Courier Note</h3>
                <form action="{{ route('admin.orders.status', $order->id) }}" method="POST" class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-xs">
                    @csrf
                    @method('PATCH')
                    <input type="hidden" name="status" value="{{ $order->status }}">

                    <div>
                        <label class="block text-[11px] font-bold text-slate-700 uppercase tracking-wider mb-1">Courier Service Name</label>
                        <input type="text" name="courier_name" value="{{ old('courier_name', $order->courier_name) }}" placeholder="e.g. BlueDart, Delhivery, DTDC"
                               class="w-full px-3 py-2 rounded-xl border border-slate-300 focus:ring-2 focus:ring-emerald-500 focus:outline-none">
                    </div>

                    <div>
                        <label class="block text-[11px] font-bold text-slate-700 uppercase tracking-wider mb-1">AWB Tracking Number</label>
                        <input type="text" name="tracking_number" value="{{ old('tracking_number', $order->tracking_number) }}" placeholder="e.g. BLU982103492"
                               class="w-full px-3 py-2 rounded-xl border border-slate-300 focus:ring-2 focus:ring-emerald-500 focus:outline-none font-mono">
                    </div>

                    <div class="sm:col-span-2">
                        <label class="block text-[11px] font-bold text-slate-700 uppercase tracking-wider mb-1">Internal Note / Dispatch Remarks</label>
                        <input type="text" name="notes" value="{{ old('notes', $order->notes) }}" placeholder="Internal instructions for warehouse team"
                               class="w-full px-3 py-2 rounded-xl border border-slate-300 focus:ring-2 focus:ring-emerald-500 focus:outline-none">
                    </div>

                    <div class="sm:col-span-2 pt-2">
                        <button type="submit" class="px-4 py-2 bg-slate-900 hover:bg-black text-white font-bold text-xs rounded-xl shadow transition">
                            Save Tracking Updates
                        </button>
                    </div>
                </form>
            </div>

        </div>

        <!-- Right: Customer & Shipping (1 col) -->
        <div class="space-y-6">
            
            <!-- Customer Card -->
            <div class="bg-white rounded-2xl p-5 border border-slate-200/80 shadow-sm">
                <h3 class="text-xs font-bold text-slate-900 uppercase tracking-wider mb-3">Customer Account</h3>
                <div class="flex items-center space-x-3 mb-3">
                    <div class="w-10 h-10 rounded-full bg-emerald-100 text-emerald-700 font-black flex items-center justify-center text-xs">
                        {{ $order->user ? strtoupper(substr($order->user->name, 0, 2)) : 'GC' }}
                    </div>
                    <div>
                        <h4 class="font-bold text-slate-900 text-xs">{{ $order->shipping_name ?? ($order->user ? $order->user->name : 'Guest') }}</h4>
                        <p class="text-[11px] text-slate-500">{{ $order->shipping_email ?? ($order->user ? $order->user->email : '') }}</p>
                    </div>
                </div>
                <div class="text-[11px] text-slate-500 space-y-1 pt-2 border-t border-slate-100">
                    <div>Phone: <span class="font-semibold text-slate-800">{{ $order->shipping_phone }}</span></div>
                    @if($order->user)
                        <div><a href="{{ route('admin.customers.show', $order->user->id) }}" class="text-emerald-600 hover:underline font-bold">View Customer Profile &rarr;</a></div>
                    @endif
                </div>
            </div>

            <!-- Delivery Address Card -->
            <div class="bg-white rounded-2xl p-5 border border-slate-200/80 shadow-sm">
                <h3 class="text-xs font-bold text-slate-900 uppercase tracking-wider mb-3">Shipping Destination</h3>
                <p class="text-xs font-bold text-slate-800">{{ $order->shipping_name }}</p>
                <p class="text-xs text-slate-600 mt-1 leading-relaxed">
                    {{ $order->shipping_address_line1 }}<br>
                    @if($order->shipping_address_line2) {{ $order->shipping_address_line2 }}<br> @endif
                    {{ $order->shipping_city }}, {{ $order->shipping_state }} - {{ $order->shipping_postal_code }}<br>
                    {{ $order->shipping_country ?? 'India' }}
                </p>
            </div>

            <!-- Payment Ledger Details -->
            <div class="bg-white rounded-2xl p-5 border border-slate-200/80 shadow-sm text-xs space-y-2">
                <h3 class="text-xs font-bold text-slate-900 uppercase tracking-wider mb-3">Payment Record</h3>
                <div class="flex justify-between text-slate-500">
                    <span>Gateway Method:</span>
                    <span class="font-bold text-slate-800 uppercase">{{ $order->payment_method }}</span>
                </div>
                <div class="flex justify-between text-slate-500">
                    <span>Ledger Status:</span>
                    <span class="font-bold uppercase text-emerald-600">{{ $order->payment_status }}</span>
                </div>
                @if($order->payment)
                    <div class="flex justify-between text-slate-500">
                        <span>Razorpay Order ID:</span>
                        <span class="font-mono text-[10px] text-slate-700">{{ $order->payment->razorpay_order_id }}</span>
                    </div>
                    <div class="flex justify-between text-slate-500">
                        <span>Payment ID:</span>
                        <span class="font-mono text-[10px] text-slate-700">{{ $order->payment->razorpay_payment_id ?? 'N/A' }}</span>
                    </div>
                @endif
            </div>

        </div>

    </div>

</div>
@endsection
