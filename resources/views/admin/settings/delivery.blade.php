@extends('layouts.admin')

@section('title', 'Shipping & Delivery')
@section('page-title', 'Delivery Charges & Shipping Rules')

@section('content')
<div class="max-w-2xl bg-white rounded-2xl p-6 border border-slate-200/80 shadow-sm">
    <form action="{{ route('admin.settings.delivery.update') }}" method="POST" class="space-y-4 text-xs">
        @csrf
        @method('PUT')

        <div>
            <label class="block font-bold text-slate-700 uppercase tracking-wider text-[11px] mb-1">Standard Flat Delivery Fee (₹) *</label>
            <input type="number" step="0.01" name="shipping_fee" value="{{ old('shipping_fee', \App\Models\Setting::get('shipping_fee', '99.00')) }}" required
                   class="w-full px-3 py-2 rounded-xl border border-slate-300 focus:ring-2 focus:ring-emerald-500 focus:outline-none font-bold">
        </div>

        <div>
            <label class="block font-bold text-slate-700 uppercase tracking-wider text-[11px] mb-1">Free Shipping Threshold Subtotal (₹) *</label>
            <input type="number" step="0.01" name="free_shipping_threshold" value="{{ old('free_shipping_threshold', \App\Models\Setting::get('free_shipping_threshold', '999.00')) }}" required
                   class="w-full px-3 py-2 rounded-xl border border-slate-300 focus:ring-2 focus:ring-emerald-500 focus:outline-none font-bold">
            <p class="text-[10px] text-slate-400 mt-1">Orders with subtotal at or above this value qualify for free doorstep delivery.</p>
        </div>

        <div>
            <label class="block font-bold text-slate-700 uppercase tracking-wider text-[11px] mb-1">Estimated Delivery Lead Time Display</label>
            <input type="text" name="estimated_delivery_days" value="{{ old('estimated_delivery_days', \App\Models\Setting::get('estimated_delivery_days', '3-5 Business Days')) }}"
                   class="w-full px-3 py-2 rounded-xl border border-slate-300 focus:ring-2 focus:ring-emerald-500 focus:outline-none">
        </div>

        <div class="pt-4 border-t border-slate-100">
            <button type="submit" class="px-5 py-2.5 bg-emerald-600 hover:bg-emerald-700 text-white font-bold rounded-xl shadow transition">
                Update Shipping Rules
            </button>
        </div>
    </form>
</div>
@endsection
