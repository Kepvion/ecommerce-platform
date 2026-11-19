@extends('layouts.admin')

@section('title', 'Inventory Stock Ledger')
@section('page-title', 'Catalog Stock & Inventory Management')

@section('actions')
    <div class="flex items-center space-x-2">
        <a href="{{ route('admin.inventory.history') }}" class="inline-flex items-center px-3 py-1.5 text-xs font-semibold rounded-lg bg-white border border-slate-300 text-slate-700 hover:bg-slate-50 transition shadow-sm">
            <i class="fa-solid fa-clock-rotate-left mr-1.5 text-slate-400"></i> Stock Audit Log
        </a>
    </div>
@endsection

@section('content')
<div class="space-y-5">

    <!-- Search & Stock Status Filters -->
    <div class="bg-white rounded-2xl p-4 border border-slate-200/80 shadow-sm">
        <form action="{{ route('admin.inventory.index') }}" method="GET" class="flex flex-col sm:flex-row gap-3 text-xs">
            <div class="flex-1 relative">
                <span class="absolute inset-y-0 left-0 flex items-center pl-3 text-slate-400">
                    <i class="fa-solid fa-magnifying-glass"></i>
                </span>
                <input type="text" name="search" value="{{ request('search') }}"
                       placeholder="Search products by title or SKU..."
                       class="w-full pl-9 pr-3 py-2 rounded-xl border border-slate-300 focus:ring-2 focus:ring-emerald-500 focus:outline-none">
            </div>

            <div class="w-48">
                <select name="stock_status" class="w-full px-3 py-2 rounded-xl border border-slate-300 focus:ring-2 focus:ring-emerald-500 focus:outline-none">
                    <option value="">All Inventory States</option>
                    <option value="in" {{ request('stock_status') == 'in' ? 'selected' : '' }}>In Stock (> 5)</option>
                    <option value="low" {{ request('stock_status') == 'low' ? 'selected' : '' }}>Low Stock (1 - 5)</option>
                    <option value="out" {{ request('stock_status') == 'out' ? 'selected' : '' }}>Out of Stock (0)</option>
                </select>
            </div>

            <button type="submit" class="px-4 py-2 bg-slate-900 hover:bg-black text-white font-bold rounded-xl transition">
                Filter
            </button>
            @if(request()->anyFilled(['search', 'stock_status']))
                <a href="{{ route('admin.inventory.index') }}" class="px-3 py-2 bg-slate-100 hover:bg-slate-200 text-slate-600 font-bold rounded-xl transition flex items-center">
                    Reset
                </a>
            @endif
        </form>
    </div>

    <!-- Stock Matrix Table -->
    <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs text-slate-600">
                <thead class="bg-slate-50 text-[11px] font-bold text-slate-400 uppercase tracking-wider border-b border-slate-200">
                    <tr>
                        <th class="px-5 py-3.5">Product & SKU</th>
                        <th class="px-4 py-3.5">Category</th>
                        <th class="px-4 py-3.5">Current Stock</th>
                        <th class="px-4 py-3.5">Status</th>
                        <th class="px-5 py-3.5 text-right">Quick Stock Adjustment</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($products as $product)
                        <tr class="hover:bg-slate-50 transition">
                            <td class="px-5 py-3.5">
                                <div class="flex items-center space-x-3">
                                    <img src="{{ $product->primaryImage ? asset('storage/' . $product->primaryImage->image_path) : 'https://placehold.co/80x80?text=Item' }}"
                                         class="w-10 h-10 rounded-xl object-cover border border-slate-200 flex-shrink-0">
                                    <div>
                                        <span class="font-bold text-slate-900 block line-clamp-1">{{ $product->name }}</span>
                                        <span class="text-[10px] text-slate-400 font-mono">{{ $product->sku }}</span>
                                    </div>
                                </div>
                            </td>
                            <td class="px-4 py-3.5 font-medium text-slate-600">
                                {{ $product->category ? $product->category->name : 'Uncategorized' }}
                            </td>
                            <td class="px-4 py-3.5 font-black text-sm text-slate-900">
                                {{ $product->stock }} units
                            </td>
                            <td class="px-4 py-3.5">
                                <span class="px-2.5 py-1 rounded-lg text-[10px] font-black uppercase {{ $product->stock <= 0 ? 'bg-rose-100 text-rose-700' : ($product->stock <= 5 ? 'bg-amber-100 text-amber-700' : 'bg-emerald-100 text-emerald-800') }}">
                                    {{ $product->stock <= 0 ? 'Out of Stock' : ($product->stock <= 5 ? 'Low Stock' : 'Optimal') }}
                                </span>
                            </td>
                            <td class="px-5 py-3.5 text-right">
                                <form action="{{ route('admin.inventory.update', $product->id) }}" method="POST" class="inline-flex items-center space-x-2">
                                    @csrf
                                    @method('PATCH')
                                    <input type="number" name="stock" value="{{ $product->stock }}" min="0" required
                                           class="w-20 px-2 py-1 text-xs text-center font-bold rounded-lg border border-slate-300 focus:ring-2 focus:ring-emerald-500 focus:outline-none">
                                    <input type="text" name="note" placeholder="Note (opt)"
                                           class="w-28 px-2 py-1 text-[11px] rounded-lg border border-slate-300 focus:ring-2 focus:ring-emerald-500 focus:outline-none">
                                    <button type="submit" class="px-3 py-1 bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-xs rounded-lg transition">
                                        Update
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-5 py-8 text-center text-slate-400">No products match the selected criteria.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($products->hasPages())
            <div class="p-4 border-t border-slate-200">
                {{ $products->links() }}
            </div>
        @endif
    </div>

</div>
@endsection
