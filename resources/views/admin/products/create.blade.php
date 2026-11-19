@extends('layouts.admin')

@section('title', 'Create Product')
@section('page-title', 'Add New Catalog Product')

@section('actions')
    <a href="{{ route('admin.products.index') }}" class="inline-flex items-center px-3 py-1.5 text-xs font-semibold rounded-lg bg-white border border-slate-300 text-slate-700 hover:bg-slate-50 transition">
        &larr; Cancel & Back
    </a>
@endsection

@section('content')
<form action="{{ route('admin.products.store') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
    @csrf

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        
        <!-- Left Column: Main Details (2 cols) -->
        <div class="lg:col-span-2 space-y-6">
            
            <!-- Basic Information -->
            <div class="bg-white rounded-2xl p-6 border border-slate-200/80 shadow-sm space-y-4">
                <h3 class="text-xs font-bold text-slate-900 uppercase tracking-wider mb-2">Basic Information</h3>
                
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Product Title *</label>
                    <input type="text" name="name" value="{{ old('name') }}" required placeholder="e.g. Sony WH-1000XM5 Wireless Headphones"
                           class="w-full px-3 py-2 text-xs rounded-xl border border-slate-300 focus:ring-2 focus:ring-emerald-500 focus:outline-none">
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Short Highlights / Summary</label>
                    <textarea name="short_description" rows="2" placeholder="Brief 1-2 sentence overview for product card"
                              class="w-full px-3 py-2 text-xs rounded-xl border border-slate-300 focus:ring-2 focus:ring-emerald-500 focus:outline-none">{{ old('short_description') }}</textarea>
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Full Description & Specifications</label>
                    <textarea name="description" rows="6" placeholder="Detailed product details, features, specifications, box contents..."
                              class="w-full px-3 py-2 text-xs rounded-xl border border-slate-300 focus:ring-2 focus:ring-emerald-500 focus:outline-none">{{ old('description') }}</textarea>
                </div>
            </div>

            <!-- Pricing & Inventory -->
            <div class="bg-white rounded-2xl p-6 border border-slate-200/80 shadow-sm space-y-4">
                <h3 class="text-xs font-bold text-slate-900 uppercase tracking-wider mb-2">Pricing & Stock Inventory</h3>

                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Selling Price (₹) *</label>
                        <input type="number" step="0.01" name="price" value="{{ old('price', '999.00') }}" required
                               class="w-full px-3 py-2 text-xs rounded-xl border border-slate-300 focus:ring-2 focus:ring-emerald-500 focus:outline-none">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Compare At / MRP (₹)</label>
                        <input type="number" step="0.01" name="compare_at_price" value="{{ old('compare_at_price') }}"
                               class="w-full px-3 py-2 text-xs rounded-xl border border-slate-300 focus:ring-2 focus:ring-emerald-500 focus:outline-none">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Cost Price (₹)</label>
                        <input type="number" step="0.01" name="cost_price" value="{{ old('cost_price') }}"
                               class="w-full px-3 py-2 text-xs rounded-xl border border-slate-300 focus:ring-2 focus:ring-emerald-500 focus:outline-none">
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 pt-2">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">SKU (Barcode/Item code) *</label>
                        <input type="text" name="sku" value="{{ old('sku', 'PROD-' . strtoupper(Str::random(6))) }}" required
                               class="w-full px-3 py-2 text-xs font-mono rounded-xl border border-slate-300 focus:ring-2 focus:ring-emerald-500 focus:outline-none">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Initial Stock Units *</label>
                        <input type="number" name="stock" value="{{ old('stock', 25) }}" required
                               class="w-full px-3 py-2 text-xs rounded-xl border border-slate-300 focus:ring-2 focus:ring-emerald-500 focus:outline-none">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Low Stock Warning Threshold</label>
                        <input type="number" name="low_stock_threshold" value="{{ old('low_stock_threshold', 5) }}"
                               class="w-full px-3 py-2 text-xs rounded-xl border border-slate-300 focus:ring-2 focus:ring-emerald-500 focus:outline-none">
                    </div>
                </div>
            </div>

            <!-- Product Media Images -->
            <div class="bg-white rounded-2xl p-6 border border-slate-200/80 shadow-sm space-y-4">
                <h3 class="text-xs font-bold text-slate-900 uppercase tracking-wider mb-2">Product Images</h3>
                <p class="text-xs text-slate-500">Upload high-resolution product photos. The first image uploaded will automatically become the primary card thumbnail.</p>
                <input type="file" name="images[]" multiple accept="image/*"
                       class="w-full text-xs text-slate-500 file:mr-4 file:py-2.5 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-semibold file:bg-emerald-50 file:text-emerald-700 hover:file:bg-emerald-100 border border-dashed border-slate-300 rounded-xl p-4 cursor-pointer">
            </div>

        </div>

        <!-- Right Column: Taxonomy & Publishing Controls (1 col) -->
        <div class="space-y-6">
            
            <!-- Category & Brand -->
            <div class="bg-white rounded-2xl p-6 border border-slate-200/80 shadow-sm space-y-4">
                <h3 class="text-xs font-bold text-slate-900 uppercase tracking-wider mb-2">Organization</h3>

                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Primary Category</label>
                    <select name="category_id" class="w-full px-3 py-2 text-xs rounded-xl border border-slate-300 focus:ring-2 focus:ring-emerald-500 focus:outline-none">
                        <option value="">Select Category</option>
                        @foreach($categories as $cat)
                            <option value="{{ $cat->id }}" {{ old('category_id') == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Brand / Manufacturer</label>
                    <select name="brand_id" class="w-full px-3 py-2 text-xs rounded-xl border border-slate-300 focus:ring-2 focus:ring-emerald-500 focus:outline-none">
                        <option value="">Select Brand</option>
                        @foreach($brands as $b)
                            <option value="{{ $b->id }}" {{ old('brand_id') == $b->id ? 'selected' : '' }}>{{ $b->name }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <!-- Promotion & Status Flags -->
            <div class="bg-white rounded-2xl p-6 border border-slate-200/80 shadow-sm space-y-3">
                <h3 class="text-xs font-bold text-slate-900 uppercase tracking-wider mb-3">Visibility & Badges</h3>

                <label class="flex items-center space-x-3 text-xs text-slate-700 font-semibold cursor-pointer">
                    <input type="checkbox" name="is_active" value="1" checked class="w-4 h-4 text-emerald-600 rounded border-slate-300 focus:ring-emerald-500">
                    <span>Active & Visible in Storefront</span>
                </label>

                <label class="flex items-center space-x-3 text-xs text-slate-700 font-semibold cursor-pointer">
                    <input type="checkbox" name="is_featured" value="1" class="w-4 h-4 text-emerald-600 rounded border-slate-300 focus:ring-emerald-500">
                    <span>Featured on Home Grid</span>
                </label>

                <label class="flex items-center space-x-3 text-xs text-slate-700 font-semibold cursor-pointer">
                    <input type="checkbox" name="is_bestseller" value="1" class="w-4 h-4 text-emerald-600 rounded border-slate-300 focus:ring-emerald-500">
                    <span>Flag as Best Seller</span>
                </label>

                <label class="flex items-center space-x-3 text-xs text-slate-700 font-semibold cursor-pointer">
                    <input type="checkbox" name="is_new_arrival" value="1" checked class="w-4 h-4 text-emerald-600 rounded border-slate-300 focus:ring-emerald-500">
                    <span>Flag as New Arrival</span>
                </label>
            </div>

            <!-- Publish Action -->
            <div class="bg-slate-900 text-white rounded-2xl p-6 shadow-xl space-y-3">
                <button type="submit" class="w-full py-3 bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-xs rounded-xl shadow-lg shadow-emerald-600/30 transition flex items-center justify-center space-x-2">
                    <i class="fa-solid fa-cloud-arrow-up"></i>
                    <span>Publish Product to Store</span>
                </button>
            </div>

        </div>

    </div>
</form>
@endsection
