@extends('layouts.app')

@section('title', 'Shop Products - Catalog')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    
    <!-- Breadcrumb -->
    <nav class="flex text-xs font-medium text-slate-500 mb-6 space-x-2">
        <a href="{{ route('home') }}" class="hover:text-primary-600">Home</a>
        <span>/</span>
        <span class="text-slate-800">Shop Catalog</span>
        @if(request('category'))
            <span>/</span>
            <span class="text-primary-600 font-bold uppercase">{{ request('category') }}</span>
        @endif
        @if(request('q'))
            <span>/</span>
            <span class="text-slate-800">Search: "{{ request('q') }}"</span>
        @endif
    </nav>

    <div class="flex flex-col lg:flex-row gap-8">
        
        <!-- Sidebar Filters -->
        <aside class="w-full lg:w-64 flex-shrink-0 space-y-6">
            <form action="{{ route('shop.index') }}" method="GET" id="filterForm">
                @if(request('q'))
                    <input type="hidden" name="q" value="{{ request('q') }}">
                @endif

                <div class="bg-white p-6 rounded-2xl border border-slate-200/80 shadow-sm space-y-6">
                    
                    <div class="flex items-center justify-between pb-4 border-b border-slate-100">
                        <h3 class="font-black text-base text-slate-900">Filters</h3>
                        <a href="{{ route('shop.index') }}" class="text-xs text-rose-600 hover:underline font-semibold">Reset</a>
                    </div>

                    <!-- Categories Filter -->
                    <div>
                        <h4 class="text-xs font-bold uppercase tracking-wider text-slate-400 mb-3">Categories</h4>
                        <div class="space-y-2 text-sm">
                            <label class="flex items-center space-x-2 text-slate-700 cursor-pointer">
                                <input type="radio" name="category" value="" {{ !request('category') ? 'checked' : '' }} onchange="this.form.submit()" class="text-primary-600 focus:ring-primary-500">
                                <span>All Categories</span>
                            </label>
                            @foreach($categories as $cat)
                                <label class="flex items-center justify-between text-slate-700 cursor-pointer text-sm">
                                    <div class="flex items-center space-x-2">
                                        <input type="radio" name="category" value="{{ $cat->slug }}" {{ request('category') === $cat->slug ? 'checked' : '' }} onchange="this.form.submit()" class="text-primary-600 focus:ring-primary-500">
                                        <span class="{{ request('category') === $cat->slug ? 'font-bold text-primary-600' : '' }}">{{ $cat->name }}</span>
                                    </div>
                                    <span class="text-xs text-slate-400">({{ $cat->products_count }})</span>
                                </label>
                            @endforeach
                        </div>
                    </div>

                    <!-- Brand Filter -->
                    <div>
                        <h4 class="text-xs font-bold uppercase tracking-wider text-slate-400 mb-3">Brands</h4>
                        <div class="space-y-2 max-h-48 overflow-y-auto pr-2">
                            @foreach($brands as $b)
                                <label class="flex items-center justify-between text-slate-700 cursor-pointer text-sm">
                                    <div class="flex items-center space-x-2">
                                        <input type="checkbox" name="brand[]" value="{{ $b->slug }}" 
                                               {{ in_array($b->slug, (array) request('brand', [])) ? 'checked' : '' }}
                                               onchange="this.form.submit()" class="rounded text-primary-600 focus:ring-primary-500">
                                        <span>{{ $b->name }}</span>
                                    </div>
                                    <span class="text-xs text-slate-400">({{ $b->products_count }})</span>
                                </label>
                            @endforeach
                        </div>
                    </div>

                    <!-- Price Filter -->
                    <div>
                        <h4 class="text-xs font-bold uppercase tracking-wider text-slate-400 mb-3">Price ({{ \App\Models\Setting::get('currency_symbol', '₹') }})</h4>
                        <div class="grid grid-cols-2 gap-2 mb-2">
                            <input type="number" name="min_price" value="{{ request('min_price') }}" placeholder="Min" class="px-2.5 py-1.5 bg-slate-50 border border-slate-200 rounded-lg text-xs" />
                            <input type="number" name="max_price" value="{{ request('max_price') }}" placeholder="Max" class="px-2.5 py-1.5 bg-slate-50 border border-slate-200 rounded-lg text-xs" />
                        </div>
                        <button type="submit" class="w-full py-1.5 bg-slate-900 hover:bg-slate-800 text-white text-xs font-semibold rounded-lg">Apply Price</button>
                    </div>

                    <!-- Availability -->
                    <div>
                        <h4 class="text-xs font-bold uppercase tracking-wider text-slate-400 mb-3">Availability</h4>
                        <label class="flex items-center space-x-2 text-slate-700 cursor-pointer text-sm">
                            <input type="checkbox" name="availability" value="in_stock" {{ request('availability') === 'in_stock' ? 'checked' : '' }} onchange="this.form.submit()" class="rounded text-primary-600 focus:ring-primary-500">
                            <span>In Stock Only</span>
                        </label>
                    </div>

                </div>
            </form>
        </aside>

        <!-- Product Grid Area -->
        <div class="flex-1 space-y-6">
            
            <!-- Top Controls (Count & Sorting) -->
            <div class="bg-white p-4 rounded-2xl border border-slate-200/80 shadow-sm flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                <div class="text-sm text-slate-600">
                    Showing <span class="font-bold text-slate-900">{{ $products->firstItem() ?? 0 }} - {{ $products->lastItem() ?? 0 }}</span> of <span class="font-bold text-slate-900">{{ $products->total() }}</span> products
                </div>

                <div class="flex items-center space-x-2">
                    <label for="sortSelect" class="text-xs font-semibold text-slate-500">Sort By:</label>
                    <select id="sortSelect" name="sort" onchange="location = this.value;" class="bg-slate-50 border border-slate-200 text-slate-800 text-xs font-semibold rounded-lg px-3 py-2 focus:ring-2 focus:ring-primary-500">
                        <option value="{{ request()->fullUrlWithQuery(['sort' => 'latest']) }}" {{ $sort === 'latest' ? 'selected' : '' }}>Latest Arrivals</option>
                        <option value="{{ request()->fullUrlWithQuery(['sort' => 'price_asc']) }}" {{ $sort === 'price_asc' ? 'selected' : '' }}>Price: Low to High</option>
                        <option value="{{ request()->fullUrlWithQuery(['sort' => 'price_desc']) }}" {{ $sort === 'price_desc' ? 'selected' : '' }}>Price: High to Low</option>
                        <option value="{{ request()->fullUrlWithQuery(['sort' => 'bestseller']) }}" {{ $sort === 'bestseller' ? 'selected' : '' }}>Best Selling</option>
                        <option value="{{ request()->fullUrlWithQuery(['sort' => 'name_asc']) }}" {{ $sort === 'name_asc' ? 'selected' : '' }}>Name: A to Z</option>
                    </select>
                </div>
            </div>

            <!-- Products Grid -->
            @if($products->count() > 0)
                <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-6">
                    @foreach($products as $product)
                        @include('frontend.shop._product_card', ['product' => $product])
                    @endforeach
                </div>

                <!-- Pagination -->
                <div class="pt-6">
                    {{ $products->links() }}
                </div>
            @else
                <div class="bg-white rounded-2xl border border-slate-200 p-12 text-center space-y-4">
                    <div class="w-16 h-16 bg-slate-100 rounded-full flex items-center justify-center mx-auto text-slate-400 text-2xl">
                        <i class="fa-solid fa-box-open"></i>
                    </div>
                    <h3 class="text-lg font-bold text-slate-900">No products match your criteria</h3>
                    <p class="text-sm text-slate-500 max-w-sm mx-auto">Try clearing your search query or selecting a different category or price filter.</p>
                    <a href="{{ route('shop.index') }}" class="inline-block px-5 py-2.5 bg-primary-600 text-white rounded-xl text-xs font-bold shadow-sm">
                        Clear All Filters
                    </a>
                </div>
            @endif

        </div>

    </div>

</div>
@endsection
