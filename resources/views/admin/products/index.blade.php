@extends('layouts.admin')

@section('title', 'Products Management')
@section('page-title', 'Product Catalog')

@section('actions')
    <div class="flex items-center space-x-2">
        <a href="{{ route('admin.product_migration') }}" class="inline-flex items-center px-3 py-1.5 text-xs font-semibold rounded-lg bg-white border border-slate-300 text-slate-700 hover:bg-slate-50 transition shadow-sm">
            <i class="fa-solid fa-cloud-arrow-down mr-1.5 text-emerald-600"></i> Migration Tool
        </a>
        <a href="{{ route('admin.products.create') }}" class="inline-flex items-center px-3 py-1.5 text-xs font-semibold rounded-lg bg-emerald-600 text-white hover:bg-emerald-700 transition shadow-sm">
            <i class="fa-solid fa-plus mr-1.5"></i> Add New Product
        </a>
    </div>
@endsection

@section('content')
<div class="space-y-5">

    <!-- Filters & Search Bar -->
    <div class="bg-white rounded-2xl p-4 border border-slate-200/80 shadow-sm">
        <form action="{{ route('admin.products.index') }}" method="GET" class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-5 gap-3 text-xs">
            <div class="md:col-span-2 relative">
                <span class="absolute inset-y-0 left-0 flex items-center pl-3 text-slate-400">
                    <i class="fa-solid fa-magnifying-glass"></i>
                </span>
                <input type="text" name="search" value="{{ request('search') }}"
                       placeholder="Search products by title or SKU..."
                       class="w-full pl-9 pr-3 py-2 rounded-xl border border-slate-300 focus:ring-2 focus:ring-emerald-500 focus:outline-none">
            </div>

            <div>
                <select name="category_id" class="w-full px-3 py-2 rounded-xl border border-slate-300 focus:ring-2 focus:ring-emerald-500 focus:outline-none">
                    <option value="">All Categories</option>
                    @foreach($categories as $cat)
                        <option value="{{ $cat->id }}" {{ request('category_id') == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                    @endforeach
                </select>
            </div>

            <div>
                <select name="status" class="w-full px-3 py-2 rounded-xl border border-slate-300 focus:ring-2 focus:ring-emerald-500 focus:outline-none">
                    <option value="">All Stock & Status</option>
                    <option value="active" {{ request('status') == 'active' ? 'selected' : '' }}>Active Only</option>
                    <option value="inactive" {{ request('status') == 'inactive' ? 'selected' : '' }}>Inactive Only</option>
                    <option value="low_stock" {{ request('status') == 'low_stock' ? 'selected' : '' }}>Low Stock (≤ 5)</option>
                    <option value="out_of_stock" {{ request('status') == 'out_of_stock' ? 'selected' : '' }}>Out of Stock</option>
                </select>
            </div>

            <div class="flex items-center space-x-2">
                <button type="submit" class="flex-1 py-2 bg-slate-900 hover:bg-black text-white font-bold rounded-xl transition">
                    Filter
                </button>
                @if(request()->anyFilled(['search', 'category_id', 'brand_id', 'status']))
                    <a href="{{ route('admin.products.index') }}" class="px-3 py-2 bg-slate-100 hover:bg-slate-200 text-slate-600 font-bold rounded-xl transition">
                        Reset
                    </a>
                @endif
            </div>
        </form>
    </div>

    <!-- Products Table -->
    <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs text-slate-600">
                <thead class="bg-slate-50 text-[11px] font-bold text-slate-400 uppercase tracking-wider border-b border-slate-200">
                    <tr>
                        <th class="px-5 py-3.5">Product Details</th>
                        <th class="px-4 py-3.5">Category & Brand</th>
                        <th class="px-4 py-3.5">Price (₹)</th>
                        <th class="px-4 py-3.5">Stock Level</th>
                        <th class="px-4 py-3.5">Badges</th>
                        <th class="px-4 py-3.5">Status</th>
                        <th class="px-5 py-3.5 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($products as $product)
                        <tr class="hover:bg-slate-50 transition">
                            <td class="px-5 py-3.5">
                                <div class="flex items-center space-x-3">
                                    <img src="{{ $product->primaryImage ? asset('storage/' . $product->primaryImage->image_path) : 'https://placehold.co/80x80?text=Item' }}"
                                         class="w-12 h-12 rounded-xl object-cover border border-slate-200 flex-shrink-0">
                                    <div>
                                        <a href="{{ route('shop.show', $product->slug) }}" target="_blank" class="font-bold text-slate-900 hover:text-emerald-600 transition block line-clamp-1">
                                            {{ $product->name }}
                                        </a>
                                        <span class="text-[10px] text-slate-400 font-mono">SKU: {{ $product->sku }}</span>
                                    </div>
                                </div>
                            </td>
                            <td class="px-4 py-3.5">
                                <div class="font-semibold text-slate-800">{{ $product->category ? $product->category->name : 'Uncategorized' }}</div>
                                <div class="text-[10px] text-slate-400">{{ $product->brand ? $product->brand->name : 'No Brand' }}</div>
                            </td>
                            <td class="px-4 py-3.5">
                                <div class="font-black text-slate-900">₹{{ number_format($product->price, 2) }}</div>
                                @if($product->compare_at_price > $product->price)
                                    <div class="text-[10px] text-slate-400 line-through">₹{{ number_format($product->compare_at_price, 2) }}</div>
                                @endif
                            </td>
                            <td class="px-4 py-3.5">
                                <span class="px-2.5 py-1 rounded-lg font-black text-xs {{ $product->stock <= 0 ? 'bg-rose-100 text-rose-700' : ($product->stock <= 5 ? 'bg-amber-100 text-amber-700' : 'bg-emerald-100 text-emerald-800') }}">
                                    {{ $product->stock }} in stock
                                </span>
                            </td>
                            <td class="px-4 py-3.5 space-x-1">
                                @if($product->is_featured)
                                    <span class="px-1.5 py-0.5 rounded text-[9px] font-extrabold bg-amber-50 text-amber-700 border border-amber-200">Featured</span>
                                @endif
                                @if($product->is_bestseller)
                                    <span class="px-1.5 py-0.5 rounded text-[9px] font-extrabold bg-indigo-50 text-indigo-700 border border-indigo-200">Bestseller</span>
                                @endif
                                @if($product->is_new_arrival)
                                    <span class="px-1.5 py-0.5 rounded text-[9px] font-extrabold bg-teal-50 text-teal-700 border border-teal-200">New</span>
                                @endif
                            </td>
                            <td class="px-4 py-3.5">
                                <form action="{{ route('admin.products.toggle_status', $product->id) }}" method="POST">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="px-2 py-0.5 rounded-full text-[10px] font-bold uppercase transition {{ $product->is_active ? 'bg-emerald-100 text-emerald-700 hover:bg-emerald-200' : 'bg-slate-100 text-slate-500 hover:bg-slate-200' }}">
                                        {{ $product->is_active ? 'Active' : 'Draft' }}
                                    </button>
                                </form>
                            </td>
                            <td class="px-5 py-3.5 text-right space-x-2">
                                <a href="{{ route('admin.products.edit', $product->id) }}" class="p-1.5 text-slate-500 hover:text-emerald-600 font-bold transition">
                                    <i class="fa-solid fa-pen-to-square"></i>
                                </a>
                                <form action="{{ route('admin.products.destroy', $product->id) }}" method="POST" class="inline" onsubmit="return confirm('Are you sure you want to delete this product?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="p-1.5 text-slate-400 hover:text-rose-600 transition">
                                        <i class="fa-solid fa-trash-can"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-5 py-10 text-center text-slate-400">
                                <i class="fa-solid fa-box-open text-3xl mb-2 text-slate-300 block"></i>
                                No products found. Click "Add New Product" to populate catalog.
                            </td>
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
