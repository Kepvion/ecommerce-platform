@extends('layouts.admin')

@section('title', 'Customer #' . $customer->id)
@section('page-title', 'Customer Profile: ' . $customer->name)

@section('actions')
    <a href="{{ route('admin.customers.index') }}" class="inline-flex items-center px-3 py-1.5 text-xs font-semibold rounded-lg bg-white border border-slate-300 text-slate-700 hover:bg-slate-50 transition">
        &larr; Back to Directory
    </a>
@endsection

@section('content')
<div class="space-y-6">

    <!-- Customer Overview Card -->
    <div class="bg-white rounded-2xl p-6 border border-slate-200/80 shadow-sm">
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
            <div class="flex items-center space-x-4">
                <div class="w-16 h-16 rounded-2xl bg-emerald-100 text-emerald-700 font-black flex items-center justify-center text-2xl">
                    {{ strtoupper(substr($customer->name, 0, 2)) }}
                </div>
                <div>
                    <h2 class="text-lg font-black text-slate-900">{{ $customer->name }}</h2>
                    <p class="text-xs text-slate-500 font-medium">{{ $customer->email }} &bull; {{ $customer->phone ?? 'No phone' }}</p>
                    <p class="text-[11px] text-slate-400 mt-0.5">Customer since {{ $customer->created_at->format('F d, Y') }}</p>
                </div>
            </div>

            <div class="flex items-center space-x-3">
                <div class="text-right">
                    <p class="text-[11px] font-bold text-slate-400 uppercase tracking-wider">Lifetime Value</p>
                    <p class="text-xl font-black text-emerald-600">₹{{ number_format($totalSpent, 2) }}</p>
                </div>
                <form action="{{ route('admin.customers.toggle_status', $customer->id) }}" method="POST">
                    @csrf
                    @method('PATCH')
                    <button type="submit" class="px-3 py-2 text-xs font-bold rounded-xl {{ $customer->is_active ? 'bg-rose-50 text-rose-700 hover:bg-rose-100 border border-rose-200' : 'bg-emerald-50 text-emerald-700 hover:bg-emerald-100 border border-emerald-200' }}">
                        {{ $customer->is_active ? 'Deactivate Account' : 'Activate Account' }}
                    </button>
                </form>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        
        <!-- Saved Addresses (1 col) -->
        <div class="bg-white rounded-2xl p-5 border border-slate-200/80 shadow-sm">
            <h3 class="text-xs font-bold text-slate-900 uppercase tracking-wider mb-4">Saved Delivery Addresses ({{ $customer->addresses->count() }})</h3>
            <div class="space-y-3">
                @forelse($customer->addresses as $addr)
                    <div class="p-3 rounded-xl border {{ $addr->is_default ? 'border-emerald-300 bg-emerald-50/30' : 'border-slate-200 bg-slate-50' }} text-xs">
                        <div class="flex justify-between items-center mb-1">
                            <span class="font-bold text-slate-900 uppercase text-[10px]">{{ $addr->type ?? 'Address' }}</span>
                            @if($addr->is_default)
                                <span class="px-1.5 py-0.5 rounded bg-emerald-100 text-emerald-700 text-[9px] font-bold">Default</span>
                            @endif
                        </div>
                        <p class="font-semibold text-slate-800">{{ $addr->name }} ({{ $addr->phone }})</p>
                        <p class="text-slate-600 text-[11px] mt-0.5">{{ $addr->address_line1 }} {{ $addr->address_line2 }}</p>
                        <p class="text-slate-500 text-[11px]">{{ $addr->city }}, {{ $addr->state }} - {{ $addr->postal_code }}</p>
                    </div>
                @empty
                    <p class="text-xs text-slate-400 py-4 text-center">No addresses saved by customer yet.</p>
                @endforelse
            </div>
        </div>

        <!-- Orders History (2 cols) -->
        <div class="lg:col-span-2 bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-hidden">
            <div class="p-5 border-b border-slate-200 flex items-center justify-between">
                <h3 class="text-xs font-bold text-slate-900 uppercase tracking-wider">Order History ({{ $customer->orders->count() }})</h3>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs text-slate-600">
                    <thead class="bg-slate-50 text-[11px] font-bold text-slate-400 uppercase tracking-wider border-b border-slate-200">
                        <tr>
                            <th class="px-4 py-3">Order</th>
                            <th class="px-4 py-3">Date</th>
                            <th class="px-4 py-3">Items</th>
                            <th class="px-4 py-3">Total</th>
                            <th class="px-4 py-3">Status</th>
                            <th class="px-4 py-3 text-right">Inspect</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse($customer->orders as $order)
                            <tr class="hover:bg-slate-50">
                                <td class="px-4 py-3 font-mono font-bold text-slate-900">
                                    #{{ $order->order_number }}
                                </td>
                                <td class="px-4 py-3 text-slate-500">{{ $order->created_at->format('M d, Y') }}</td>
                                <td class="px-4 py-3 font-semibold">{{ $order->items->count() }} items</td>
                                <td class="px-4 py-3 font-bold text-slate-900">₹{{ number_format($order->total_amount, 2) }}</td>
                                <td class="px-4 py-3">
                                    <span class="px-2 py-0.5 rounded text-[10px] font-bold uppercase {{ $order->status === 'delivered' ? 'bg-emerald-100 text-emerald-700' : 'bg-slate-100 text-slate-700' }}">
                                        {{ $order->status }}
                                    </span>
                                </td>
                                <td class="px-4 py-3 text-right">
                                    <a href="{{ route('admin.orders.show', $order->order_number) }}" class="text-emerald-600 hover:text-emerald-800 font-bold">
                                        View &rarr;
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-4 py-8 text-center text-slate-400">No orders placed by this customer yet.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

    </div>

</div>
@endsection
