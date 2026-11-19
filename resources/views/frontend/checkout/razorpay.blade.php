@extends('layouts.app')

@section('title', 'Processing Razorpay Payment')

@section('content')
<div class="max-w-xl mx-auto px-4 py-16 text-center space-y-6">
    <div class="bg-white p-8 rounded-3xl border border-slate-200 shadow-xl space-y-6">
        
        <div class="w-16 h-16 rounded-2xl bg-indigo-50 border border-indigo-100 flex items-center justify-center text-indigo-600 mx-auto text-2xl animate-pulse">
            <i class="fa-solid fa-credit-card"></i>
        </div>

        <div>
            <h1 class="text-2xl font-black text-slate-900">Complete Your Payment</h1>
            <p class="text-xs text-slate-500 mt-1">Order #{{ $order->order_number }} &bull; Total: {{ \App\Models\Setting::get('currency_symbol', '₹') }}{{ number_format($order->total_amount, 2) }}</p>
        </div>

        <div class="p-4 bg-slate-50 rounded-2xl border border-slate-100 text-xs text-slate-600 text-left space-y-1">
            <p><span class="font-bold">Customer:</span> {{ $order->user->name }}</p>
            <p><span class="font-bold">Email:</span> {{ $order->user->email }}</p>
            <p><span class="font-bold">Payment Gateway:</span> Razorpay Secure Checkout</p>
        </div>

        <div class="space-y-3">
            <button id="rzp-button" class="w-full py-3.5 bg-brand-600 hover:bg-brand-700 text-white font-black text-sm rounded-xl shadow-lg transition flex items-center justify-center space-x-2">
                <i class="fa-solid fa-lock"></i>
                <span>Pay {{ \App\Models\Setting::get('currency_symbol', '₹') }}{{ number_format($order->total_amount, 2) }} with Razorpay</span>
            </button>

            <a href="{{ route('checkout.index') }}" class="inline-block text-xs font-bold text-slate-500 hover:text-slate-800">
                Cancel and return to checkout
            </a>
        </div>

    </div>
</div>

<!-- Razorpay Script -->
<script src="https://checkout.razorpay.com/v1/checkout.js"></script>
<script>
    var options = {
        "key": "{{ $razorpayData['key_id'] }}",
        "amount": "{{ $razorpayData['amount'] }}",
        "currency": "{{ $razorpayData['currency'] }}",
        "name": "{{ \App\Models\Setting::get('store_name', 'ApexStore') }}",
        "description": "Order Payment #{{ $order->order_number }}",
        "order_id": "{{ $razorpayData['razorpay_order_id'] }}",
        "handler": function (response){
            // Verify signature on backend
            fetch("{{ route('checkout.razorpay.verify') }}", {
                method: "POST",
                headers: {
                    "Content-Type": "application/json",
                    "X-CSRF-TOKEN": "{{ csrf_token() }}"
                },
                body: JSON.stringify({
                    order_number: "{{ $order->order_number }}",
                    razorpay_order_id: response.razorpay_order_id,
                    razorpay_payment_id: response.razorpay_payment_id,
                    razorpay_signature: response.razorpay_signature
                })
            })
            .then(res => res.json())
            .then(data => {
                if(data.success && data.redirect_url) {
                    window.location.href = data.redirect_url;
                } else {
                    alert(data.message || "Payment verification failed.");
                }
            })
            .catch(err => {
                console.error(err);
                alert("Payment verification request failed.");
            });
        },
        "prefill": {
            "name": "{{ $order->user->name }}",
            "email": "{{ $order->user->email }}",
            "contact": "{{ $order->user->phone ?? '' }}"
        },
        "theme": {
            "color": "#16a34a"
        }
    };

    var rzp1 = new Razorpay(options);

    document.getElementById('rzp-button').onclick = function(e){
        rzp1.open();
        e.preventDefault();
    }

    // Automatically trigger on page load
    window.onload = function() {
        rzp1.open();
    }
</script>
@endsection
