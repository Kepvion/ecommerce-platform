@extends('layouts.admin')

@section('title', 'Stock Audit History')
@section('page-title', 'Stock Ledger & Audit Logs')

@section('actions')
    <a href="{{ route('admin.inventory.index') }}" class="inline-flex items-center px-3 py-1.5 text-xs font-semibold rounded-lg bg-white border border-slate-300 text-slate-700 hover:bg-slate-50 transition shadow-sm">
        &larr; Back to Inventory
    </a>
@endsection

@section('content')
<div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-left text-xs text-slate-600">
            <thead class="bg-slate-50 text-[11px] font-bold text-slate-400 uppercase tracking-wider border-b border-slate-200">
                <tr>
                    <th class="px-5 py-3.5">Timestamp</th>
                    <th class="px-4 py-3.5">Product</th>
                    <th class="px-4 py-3.5">Quantity Change</th>
                    <th class="px-4 py-3.5">Final In-Stock</th>
                    <th class="px-4 py-3.5">Type & Note</th>
                    <th class="px-5 py-3.5 text-right">Performed By</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse($logs as $log)
                    <tr class="hover:bg-slate-50 transition">
                        <td class="px-5 py-3.5 font-mono text-slate-500">
                            {{ $log->created_at->format('Y-m-d H:i') }}
                        </td>
                        <td class="px-4 py-3.5">
                            <span class="font-bold text-slate-800 block">{{ $log->product ? $log->product->name : 'Unknown Product' }}</span>
                            <span class="text-[10px] text-slate-400 font-mono">{{ $log->product ? $log->product->sku : '' }}</span>
                        </td>
                        <td class="px-4 py-3.5">
                            <span class="font-black text-xs {{ $log->quantity_change > 0 ? 'text-emerald-600' : 'text-rose-600' }}">
                                {{ $log->quantity_change > 0 ? '+' . $log->quantity_change : $log->quantity_change }}
                            </span>
                        </td>
                        <td class="px-4 py-3.5 font-bold text-slate-900">
                            {{ $log->final_stock }}
                        </td>
                        <td class="px-4 py-3.5">
                            <span class="px-2 py-0.5 rounded text-[10px] font-bold uppercase bg-slate-100 text-slate-700">
                                {{ $log->type }}
                            </span>
                            <span class="text-slate-500 text-[11px] ml-1">{{ $log->note }}</span>
                        </td>
                        <td class="px-5 py-3.5 text-right font-medium text-slate-800">
                            {{ $log->admin ? $log->admin->name : 'System Automation' }}
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="px-5 py-8 text-center text-slate-400">No stock change audit logs recorded yet.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($logs->hasPages())
        <div class="p-4 border-t border-slate-200">
            {{ $logs->links() }}
        </div>
    @endif
</div>
@endsection
