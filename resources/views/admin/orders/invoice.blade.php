<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Tax Invoice #{{ $order->order_number }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        @media print {
            body { print-color-adjust: exact; -webkit-print-color-adjust: exact; }
            .no-print { display: none !important; }
        }
    </style>
</head>
<body class="bg-slate-50 p-6 md:p-12 font-sans text-slate-800">

    <div class="max-w-4xl mx-auto bg-white rounded-2xl shadow-xl p-8 md:p-12 border border-slate-200">
        
        <!-- Print Trigger Header (Hidden on print) -->
        <div class="no-print mb-6 flex justify-between items-center bg-slate-900 text-white p-4 rounded-xl">
            <span class="text-xs font-bold">Standard GST Compliant Invoice</span>
            <button onclick="window.print()" class="px-4 py-2 bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold rounded-lg transition">
                Print / Save PDF
            </button>
        </div>

        <!-- Invoice Header -->
        <div class="flex justify-between items-start border-b border-slate-200 pb-8">
            <div>
                <h1 class="text-2xl font-black text-slate-900 uppercase tracking-tight">{{ \App\Models\Setting::get('store_name', 'ApexStore') }}</h1>
                <p class="text-xs text-slate-500 mt-1">{{ \App\Models\Setting::get('store_tagline', 'Premium E-Commerce Experience') }}</p>
                <p class="text-xs text-slate-500">{{ \App\Models\Setting::get('store_address', 'Mumbai, Maharashtra, India') }}</p>
                <p class="text-xs text-slate-500">Email: {{ \App\Models\Setting::get('store_email', 'support@ecommerce.test') }}</p>
            </div>
            <div class="text-right">
                <span class="inline-block px-3 py-1 bg-slate-100 text-slate-800 font-mono font-bold text-xs rounded-lg uppercase">TAX INVOICE</span>
                <h2 class="text-lg font-black text-slate-900 mt-2">#{{ $order->order_number }}</h2>
                <p class="text-xs text-slate-500">Date: {{ $order->created_at->format('d M Y') }}</p>
                <p class="text-xs text-slate-500">Payment: {{ strtoupper($order->payment_method) }} ({{ strtoupper($order->payment_status) }})</p>
            </div>
        </div>

        <!-- Billing & Shipping Details -->
        <div class="grid grid-cols-2 gap-8 py-6 border-b border-slate-200 text-xs">
            <div>
                <h3 class="font-bold text-slate-400 uppercase tracking-wider text-[10px] mb-2">Billed To</h3>
                <p class="font-bold text-slate-900">{{ $order->shipping_name }}</p>
                <p class="text-slate-600 mt-1 leading-relaxed">
                    {{ $order->shipping_address_line1 }}<br>
                    @if($order->shipping_address_line2) {{ $order->shipping_address_line2 }}<br> @endif
                    {{ $order->shipping_city }}, {{ $order->shipping_state }} - {{ $order->shipping_postal_code }}<br>
                    Phone: {{ $order->shipping_phone }}
                </p>
            </div>
            <div>
                <h3 class="font-bold text-slate-400 uppercase tracking-wider text-[10px] mb-2">Shipping Details</h3>
                <p class="font-bold text-slate-900">Standard Delivery</p>
                <p class="text-slate-600 mt-1">Courier: {{ $order->courier_name ?: 'Standard Tracked Courier' }}</p>
                <p class="text-slate-600">AWB Tracking: {{ $order->tracking_number ?: 'Assigned upon pickup' }}</p>
                <p class="text-slate-600">Status: <span class="uppercase font-bold text-emerald-600">{{ $order->status }}</span></p>
            </div>
        </div>

        <!-- Items Table -->
        <table class="w-full text-left text-xs my-6">
            <thead>
                <tr class="border-b-2 border-slate-200 text-slate-400 uppercase text-[10px] font-bold">
                    <th class="py-3">Item Description</th>
                    <th class="py-3 text-center">Qty</th>
                    <th class="py-3 text-right">Unit Price</th>
                    <th class="py-3 text-right">Amount (₹)</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @foreach($order->items as $item)
                    <tr>
                        <td class="py-3">
                            <span class="font-bold text-slate-900 block">{{ $item->product_name }}</span>
                            <span class="text-[10px] text-slate-400 font-mono">SKU: {{ $item->sku }}</span>
                        </td>
                        <td class="py-3 text-center font-bold">{{ $item->quantity }}</td>
                        <td class="py-3 text-right">₹{{ number_format($item->unit_price, 2) }}</td>
                        <td class="py-3 text-right font-bold text-slate-900">₹{{ number_format($item->subtotal, 2) }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <!-- Totals Breakdown -->
        <div class="flex justify-end pt-4 border-t border-slate-200">
            <div class="w-72 text-xs space-y-2">
                <div class="flex justify-between text-slate-600">
                    <span>Subtotal:</span>
                    <span class="font-semibold">₹{{ number_format($order->subtotal, 2) }}</span>
                </div>
                <div class="flex justify-between text-slate-600">
                    <span>Shipping Charges:</span>
                    <span class="font-semibold">₹{{ number_format($order->shipping_fee, 2) }}</span>
                </div>
                @if($order->discount_amount > 0)
                    <div class="flex justify-between text-emerald-600 font-semibold">
                        <span>Discount Coupon:</span>
                        <span>-₹{{ number_format($order->discount_amount, 2) }}</span>
                    </div>
                @endif
                <div class="flex justify-between text-slate-900 font-black text-sm pt-2 border-t border-slate-200">
                    <span>Grand Total:</span>
                    <span class="text-emerald-600">₹{{ number_format($order->total_amount, 2) }}</span>
                </div>
            </div>
        </div>

        <!-- Footer -->
        <div class="mt-12 pt-6 border-t border-slate-100 text-center text-[11px] text-slate-400">
            <p>This is a computer-generated tax invoice and requires no physical signature.</p>
            <p class="mt-1">Thank you for shopping with {{ \App\Models\Setting::get('store_name', 'ApexStore') }}!</p>
        </div>

    </div>

</body>
</html>
