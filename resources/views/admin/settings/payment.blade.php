@extends('layouts.admin')

@section('title', 'Razorpay & Payments')
@section('page-title', 'Payment Gateways Configuration')

@section('content')
<div class="max-w-3xl space-y-6">

    <div class="bg-white rounded-2xl p-6 border border-slate-200/80 shadow-sm">
        <div class="flex items-center space-x-3 mb-4">
            <img src="https://razorpay.com/assets/razorpay-glyph.svg" class="w-8 h-8">
            <div>
                <h3 class="text-sm font-bold text-slate-900 uppercase tracking-wider">Razorpay Payment Gateway</h3>
                <p class="text-xs text-slate-500">Supports UPI (GPay, PhonePe, Paytm), Credit/Debit Cards, Net Banking, and Wallets.</p>
            </div>
        </div>

        <form action="{{ route('admin.settings.payment.update') }}" method="POST" class="space-y-4 text-xs">
            @csrf
            @method('PUT')

            <div>
                <label class="block font-bold text-slate-700 uppercase tracking-wider text-[11px] mb-1">Razorpay Key ID *</label>
                <input type="text" name="razorpay_key_id" value="{{ old('razorpay_key_id', \App\Models\Setting::get('razorpay_key_id', config('services.razorpay.key_id', 'rzp_test_placeholder_key'))) }}" required
                       class="w-full px-3 py-2 rounded-xl border border-slate-300 focus:ring-2 focus:ring-emerald-500 focus:outline-none font-mono">
            </div>

            <div>
                <label class="block font-bold text-slate-700 uppercase tracking-wider text-[11px] mb-1">Razorpay Key Secret *</label>
                <input type="password" name="razorpay_key_secret" value="{{ old('razorpay_key_secret', \App\Models\Setting::get('razorpay_key_secret', config('services.razorpay.key_secret', 'rzp_test_placeholder_secret'))) }}" required
                       class="w-full px-3 py-2 rounded-xl border border-slate-300 focus:ring-2 focus:ring-emerald-500 focus:outline-none font-mono">
            </div>

            <div>
                <label class="block font-bold text-slate-700 uppercase tracking-wider text-[11px] mb-1">Gateway Environment Mode *</label>
                <select name="razorpay_mode" class="w-full px-3 py-2 rounded-xl border border-slate-300 focus:ring-2 focus:ring-emerald-500 focus:outline-none">
                    <option value="test" {{ \App\Models\Setting::get('razorpay_mode', 'test') === 'test' ? 'selected' : '' }}>Test Sandbox (rzp_test_...)</option>
                    <option value="live" {{ \App\Models\Setting::get('razorpay_mode') === 'live' ? 'selected' : '' }}>Production Live (rzp_live_...)</option>
                </select>
            </div>

            <div class="pt-3 border-t border-slate-100">
                <label class="flex items-center space-x-2 text-xs text-slate-700 font-bold cursor-pointer">
                    <input type="checkbox" name="enable_cod" value="1" {{ \App\Models\Setting::get('enable_cod', '1') == '1' ? 'checked' : '' }} class="w-4 h-4 text-emerald-600 rounded border-slate-300 focus:ring-emerald-500">
                    <span>Enable Cash on Delivery (COD) Option</span>
                </label>
            </div>

            <div class="pt-4 border-t border-slate-100">
                <button type="submit" class="px-5 py-2.5 bg-emerald-600 hover:bg-emerald-700 text-white font-bold rounded-xl shadow transition">
                    Save Payment Configuration
                </button>
            </div>
        </form>
    </div>

</div>
@endsection
