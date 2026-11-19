@extends('layouts.admin')

@section('title', 'Store General Settings')
@section('page-title', 'Store Identity & Contact Details')

@section('content')
<div class="max-w-3xl bg-white rounded-2xl p-6 border border-slate-200/80 shadow-sm">
    <form action="{{ route('admin.settings.site.update') }}" method="POST" class="space-y-4 text-xs">
        @csrf
        @method('PUT')

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label class="block font-bold text-slate-700 uppercase tracking-wider text-[11px] mb-1">Store Name *</label>
                <input type="text" name="store_name" value="{{ old('store_name', \App\Models\Setting::get('store_name', 'ApexStore')) }}" required
                       class="w-full px-3 py-2 rounded-xl border border-slate-300 focus:ring-2 focus:ring-emerald-500 focus:outline-none">
            </div>

            <div>
                <label class="block font-bold text-slate-700 uppercase tracking-wider text-[11px] mb-1">Tagline</label>
                <input type="text" name="store_tagline" value="{{ old('store_tagline', \App\Models\Setting::get('store_tagline', 'Premium E-Commerce Platform')) }}"
                       class="w-full px-3 py-2 rounded-xl border border-slate-300 focus:ring-2 focus:ring-emerald-500 focus:outline-none">
            </div>

            <div>
                <label class="block font-bold text-slate-700 uppercase tracking-wider text-[11px] mb-1">Support Email Address *</label>
                <input type="email" name="store_email" value="{{ old('store_email', \App\Models\Setting::get('store_email', 'support@ecommerce.test')) }}" required
                       class="w-full px-3 py-2 rounded-xl border border-slate-300 focus:ring-2 focus:ring-emerald-500 focus:outline-none">
            </div>

            <div>
                <label class="block font-bold text-slate-700 uppercase tracking-wider text-[11px] mb-1">Contact Phone</label>
                <input type="text" name="store_phone" value="{{ old('store_phone', \App\Models\Setting::get('store_phone', '+91 98765 43210')) }}"
                       class="w-full px-3 py-2 rounded-xl border border-slate-300 focus:ring-2 focus:ring-emerald-500 focus:outline-none">
            </div>

            <div class="sm:col-span-2">
                <label class="block font-bold text-slate-700 uppercase tracking-wider text-[11px] mb-1">Physical Store / Warehouse Address</label>
                <textarea name="store_address" rows="2" class="w-full px-3 py-2 rounded-xl border border-slate-300 focus:ring-2 focus:ring-emerald-500 focus:outline-none">{{ old('store_address', \App\Models\Setting::get('store_address', '101 Tech Boulevard, Mumbai, Maharashtra 400001, India')) }}</textarea>
            </div>

            <div>
                <label class="block font-bold text-slate-700 uppercase tracking-wider text-[11px] mb-1">Currency Symbol *</label>
                <input type="text" name="currency_symbol" value="{{ old('currency_symbol', \App\Models\Setting::get('currency_symbol', '₹')) }}" required
                       class="w-full px-3 py-2 rounded-xl border border-slate-300 focus:ring-2 focus:ring-emerald-500 focus:outline-none font-bold">
            </div>

            <div>
                <label class="block font-bold text-slate-700 uppercase tracking-wider text-[11px] mb-1">Currency Code (ISO) *</label>
                <input type="text" name="currency_code" value="{{ old('currency_code', \App\Models\Setting::get('currency_code', 'INR')) }}" required
                       class="w-full px-3 py-2 rounded-xl border border-slate-300 focus:ring-2 focus:ring-emerald-500 focus:outline-none font-mono">
            </div>
        </div>

        <div class="pt-4 border-t border-slate-100">
            <button type="submit" class="px-5 py-2.5 bg-emerald-600 hover:bg-emerald-700 text-white font-bold rounded-xl shadow transition">
                Save Store Settings
            </button>
        </div>
    </form>
</div>
@endsection
