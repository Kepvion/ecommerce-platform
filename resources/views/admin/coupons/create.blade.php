@extends('layouts.admin')

@section('title', 'Create Coupon')
@section('page-title', 'Add New Coupon Code')

@section('actions')
    <a href="{{ route('admin.coupons.index') }}" class="inline-flex items-center px-3 py-1.5 text-xs font-semibold rounded-lg bg-white border border-slate-300 text-slate-700 hover:bg-slate-50 transition">
        &larr; Cancel
    </a>
@endsection

@section('content')
<div class="max-w-2xl bg-white rounded-2xl p-6 border border-slate-200/80 shadow-sm">
    <form action="{{ route('admin.coupons.store') }}" method="POST" class="space-y-4">
        @csrf

        <div class="grid grid-cols-2 gap-4">
            <div>
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Coupon Code *</label>
                <input type="text" name="code" value="{{ old('code') }}" required placeholder="e.g. FESTIVE20"
                       class="w-full px-3 py-2 text-xs font-mono uppercase rounded-xl border border-slate-300 focus:ring-2 focus:ring-emerald-500 focus:outline-none">
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Discount Type *</label>
                <select name="type" required class="w-full px-3 py-2 text-xs rounded-xl border border-slate-300 focus:ring-2 focus:ring-emerald-500 focus:outline-none">
                    <option value="percentage">Percentage (%)</option>
                    <option value="fixed">Fixed Amount (₹)</option>
                </select>
            </div>
        </div>

        <div class="grid grid-cols-2 gap-4">
            <div>
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Discount Value *</label>
                <input type="number" step="0.01" name="value" value="{{ old('value', 10) }}" required
                       class="w-full px-3 py-2 text-xs rounded-xl border border-slate-300 focus:ring-2 focus:ring-emerald-500 focus:outline-none">
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Min Order Subtotal (₹)</label>
                <input type="number" step="0.01" name="min_order_amount" value="{{ old('min_order_amount', 0) }}"
                       class="w-full px-3 py-2 text-xs rounded-xl border border-slate-300 focus:ring-2 focus:ring-emerald-500 focus:outline-none">
            </div>
        </div>

        <div class="grid grid-cols-2 gap-4">
            <div>
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Total Usage Limit</label>
                <input type="number" name="usage_limit" value="{{ old('usage_limit') }}" placeholder="Leave blank for unlimited"
                       class="w-full px-3 py-2 text-xs rounded-xl border border-slate-300 focus:ring-2 focus:ring-emerald-500 focus:outline-none">
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Expiration Date</label>
                <input type="date" name="expires_at" value="{{ old('expires_at') }}"
                       class="w-full px-3 py-2 text-xs rounded-xl border border-slate-300 focus:ring-2 focus:ring-emerald-500 focus:outline-none">
            </div>
        </div>

        <label class="flex items-center space-x-2 text-xs text-slate-700 font-semibold cursor-pointer pt-2">
            <input type="checkbox" name="is_active" value="1" checked class="w-4 h-4 text-emerald-600 rounded border-slate-300 focus:ring-emerald-500">
            <span>Coupon is Active</span>
        </label>

        <div class="pt-4 border-t border-slate-100">
            <button type="submit" class="px-5 py-2.5 bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-xs rounded-xl shadow transition">
                Create Coupon Code
            </button>
        </div>
    </form>
</div>
@endsection
