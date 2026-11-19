@extends('layouts.admin')

@section('title', 'Discount Coupons')
@section('page-title', 'Promotional Coupons & Vouchers')

@section('actions')
    <a href="{{ route('admin.coupons.create') }}" class="inline-flex items-center px-3 py-1.5 text-xs font-semibold rounded-lg bg-emerald-600 text-white hover:bg-emerald-700 transition shadow-sm">
        <i class="fa-solid fa-plus mr-1.5"></i> Create Coupon
    </a>
@endsection

@section('content')
<div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-left text-xs text-slate-600">
            <thead class="bg-slate-50 text-[11px] font-bold text-slate-400 uppercase tracking-wider border-b border-slate-200">
                <tr>
                    <th class="px-5 py-3.5">Promo Code</th>
                    <th class="px-4 py-3.5">Discount Type</th>
                    <th class="px-4 py-3.5">Value</th>
                    <th class="px-4 py-3.5">Min Order</th>
                    <th class="px-4 py-3.5">Redemptions</th>
                    <th class="px-4 py-3.5">Expiry Date</th>
                    <th class="px-4 py-3.5">Status</th>
                    <th class="px-5 py-3.5 text-right">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse($coupons as $coupon)
                    <tr class="hover:bg-slate-50 transition">
                        <td class="px-5 py-3.5 font-mono font-black text-slate-900">
                            <span class="px-2.5 py-1 bg-slate-100 rounded-lg border border-slate-200">
                                {{ $coupon->code }}
                            </span>
                        </td>
                        <td class="px-4 py-3.5 font-medium uppercase text-[10px] text-slate-500">
                            {{ $coupon->type }}
                        </td>
                        <td class="px-4 py-3.5 font-black text-emerald-600 text-sm">
                            {{ $coupon->type === 'percentage' ? $coupon->value . '%' : '₹' . number_format($coupon->value, 2) }}
                        </td>
                        <td class="px-4 py-3.5 text-slate-500">
                            {{ $coupon->min_order_amount ? '₹' . number_format($coupon->min_order_amount, 2) : 'None' }}
                        </td>
                        <td class="px-4 py-3.5 font-semibold">
                            {{ $coupon->usages_count }} / {{ $coupon->usage_limit ?: '∞' }}
                        </td>
                        <td class="px-4 py-3.5 text-slate-500">
                            {{ $coupon->expires_at ? $coupon->expires_at->format('M d, Y') : 'Never expires' }}
                        </td>
                        <td class="px-4 py-3.5">
                            <span class="px-2 py-0.5 rounded-full text-[10px] font-bold uppercase {{ $coupon->is_active ? 'bg-emerald-100 text-emerald-700' : 'bg-slate-100 text-slate-400' }}">
                                {{ $coupon->is_active ? 'Active' : 'Disabled' }}
                            </span>
                        </td>
                        <td class="px-5 py-3.5 text-right space-x-2">
                            <a href="{{ route('admin.coupons.edit', $coupon->id) }}" class="p-1.5 text-slate-500 hover:text-emerald-600 font-bold">
                                <i class="fa-solid fa-pen-to-square"></i>
                            </a>
                            <form action="{{ route('admin.coupons.destroy', $coupon->id) }}" method="POST" class="inline" onsubmit="return confirm('Delete coupon?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="p-1.5 text-slate-400 hover:text-rose-600">
                                    <i class="fa-solid fa-trash-can"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="px-5 py-8 text-center text-slate-400">No discount coupons configured yet.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
