@extends('layouts.app')

@section('title', 'Home - Online Shopping Store')

@section('content')
<div class="space-y-12 sm:space-y-16 pb-16">

    <!-- Hero Section / Slider -->
    @if($heroBanners->count() > 0)
        <div class="relative bg-slate-900 overflow-hidden" x-data="{ activeSlide: 0, total: {{ $heroBanners->count() }} }" x-init="setInterval(() => { activeSlide = (activeSlide + 1) % total }, 5000)">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16 sm:py-24 relative min-h-[480px] sm:min-h-[540px] flex items-center">
                @foreach($heroBanners as $idx => $banner)
                    <div x-show="activeSlide === {{ $idx }}" x-transition:enter="transition ease-out duration-700" x-transition:enter-start="opacity-0 translate-x-8" x-transition:enter-end="opacity-100 translate-x-0"
                         class="absolute inset-0 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col md:flex-row items-center justify-between gap-8 z-10">
                        <div class="max-w-xl text-left space-y-4 sm:space-y-6 pt-6 md:pt-0">
                            @if($banner->subtitle)
                                <span class="inline-block px-3 py-1 bg-brand-500/20 text-brand-400 border border-brand-500/30 rounded-full text-xs font-bold uppercase tracking-wider">
                                    {{ $banner->subtitle }}
                                </span>
                            @endif
                            <h1 class="text-3xl sm:text-5xl lg:text-6xl font-black text-white tracking-tight leading-tight">
                                {{ $banner->title }}
                            </h1>
                            <div class="pt-2">
                                <a href="{{ $banner->link_url ?: route('shop.index') }}" 
                                   class="inline-flex items-center px-7 py-3.5 bg-brand-500 hover:bg-brand-600 text-slate-900 font-extrabold rounded-full text-sm shadow-lg hover:shadow-brand-500/30 transition-all">
                                    <span>{{ $banner->button_text ?: 'Shop Collection' }}</span>
                                    <i class="fa-solid fa-arrow-right ml-2.5"></i>
                                </a>
                            </div>
                        </div>
                        <div class="w-full md:w-1/2 flex justify-center items-center">
                            <img src="{{ $banner->image_url }}" alt="{{ $banner->title }}" class="max-h-72 sm:max-h-96 object-contain drop-shadow-2xl rounded-2xl" />
                        </div>
                    </div>
                @endforeach

                <!-- Slider Controls -->
                @if($heroBanners->count() > 1)
                    <div class="absolute bottom-6 left-1/2 transform -translate-x-1/2 flex space-x-2 z-20">
                        @foreach($heroBanners as $idx => $b)
                            <button @click="activeSlide = {{ $idx }}" 
                                    :class="activeSlide === {{ $idx }} ? 'w-8 bg-brand-400' : 'w-2 bg-slate-600'" 
                                    class="h-2 rounded-full transition-all duration-300"></button>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>
    @endif

    <!-- Promotional Banners Grid -->
    @if($promoBanners->count() > 0)
        <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                @foreach($promoBanners as $promo)
                    <div class="group relative rounded-2xl overflow-hidden bg-slate-900 shadow-md flex items-center p-6 min-h-[160px]">
                        <img src="{{ $promo->image_url }}" alt="{{ $promo->title }}" class="absolute inset-0 w-full h-full object-cover opacity-40 group-hover:scale-105 transition duration-500" />
                        <div class="relative z-10 space-y-1">
                            <span class="text-[11px] font-bold tracking-wider text-brand-400 uppercase">{{ $promo->subtitle ?: 'Special Offer' }}</span>
                            <h3 class="text-lg font-extrabold text-white leading-snug">{{ $promo->title }}</h3>
                            <a href="{{ $promo->link_url ?: route('shop.index') }}" class="inline-flex items-center text-xs font-bold text-white group-hover:text-brand-300 pt-2 transition">
                                <span>Discover</span> <i class="fa-solid fa-arrow-right text-[10px] ml-1.5 group-hover:translate-x-1 transition-transform"></i>
                            </a>
                        </div>
                    </div>
                @endforeach
            </div>
        </section>
    @endif

    <!-- Featured Categories -->
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-center justify-between mb-8">
            <div>
                <h2 class="text-2xl font-black text-slate-900 tracking-tight">Shop By Category</h2>
                <p class="text-sm text-slate-500 mt-1">Browse our verified catalog collections</p>
            </div>
            <a href="{{ route('shop.index') }}" class="text-sm font-bold text-primary-600 hover:text-primary-700 flex items-center">
                <span>View All</span> <i class="fa-solid fa-chevron-right text-xs ml-1.5"></i>
            </a>
        </div>
        <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-8 gap-4">
            @foreach($categories as $cat)
                <a href="{{ route('shop.index', ['category' => $cat->slug]) }}" class="group flex flex-col items-center text-center p-4 bg-white rounded-2xl border border-slate-100 shadow-sm hover:shadow-md hover:border-primary-200 transition">
                    <div class="w-16 h-16 rounded-full bg-slate-100 flex items-center justify-center text-slate-600 group-hover:bg-primary-50 group-hover:text-primary-600 mb-3 transition overflow-hidden">
                        @if($cat->image)
                            <img src="{{ asset('storage/' . $cat->image) }}" alt="{{ $cat->name }}" class="w-full h-full object-cover" />
                        @else
                            <i class="{{ $cat->icon ?: 'fa-solid fa-bag-shopping' }} text-xl"></i>
                        @endif
                    </div>
                    <span class="text-xs font-bold text-slate-800 group-hover:text-primary-600 truncate w-full">{{ $cat->name }}</span>
                    <span class="text-[10px] text-slate-400 mt-0.5">{{ $cat->products_count }} Products</span>
                </a>
            @endforeach
        </div>
    </section>

    <!-- Featured Products Showcase -->
    @if($featuredProducts->count() > 0)
        <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between mb-8">
                <div>
                    <div class="inline-flex items-center space-x-1.5 text-xs font-bold uppercase tracking-wider text-brand-600 mb-1">
                        <i class="fa-solid fa-star text-[10px]"></i>
                        <span>Handpicked For You</span>
                    </div>
                    <h2 class="text-2xl sm:text-3xl font-black text-slate-900 tracking-tight">Featured Products</h2>
                </div>
                <a href="{{ route('shop.index') }}" class="text-sm font-bold text-primary-600 hover:text-primary-700">Explore Catalog &rarr;</a>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
                @foreach($featuredProducts as $product)
                    @include('frontend.shop._product_card', ['product' => $product])
                @endforeach
            </div>
        </section>
    @endif

    <!-- Best Sellers & Flash Sales Banner -->
    <section class="bg-gradient-to-r from-slate-900 via-indigo-950 to-slate-900 py-12 text-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col md:flex-row items-center justify-between gap-8">
            <div class="space-y-3 text-center md:text-left">
                <span class="px-3 py-1 bg-rose-500/30 text-rose-300 border border-rose-500/40 rounded-full text-xs font-bold uppercase tracking-wider">
                    Limited Time Deal
                </span>
                <h2 class="text-3xl sm:text-4xl font-black tracking-tight">Up to 40% Off Top Brand Electronics & Fashion</h2>
                <p class="text-sm text-slate-300 max-w-xl">
                    Get extra discounts on select bestselling gadgets, apparel, and lifestyle accessories. Apply coupon codes at checkout!
                </p>
            </div>
            <div class="flex-shrink-0">
                <a href="{{ route('shop.index', ['sort' => 'bestseller']) }}" class="px-8 py-3.5 bg-brand-500 hover:bg-brand-400 text-slate-950 font-black rounded-full text-sm shadow-xl transition">
                    Shop Deals Now
                </a>
            </div>
        </div>
    </section>

    <!-- New Arrivals -->
    @if($newArrivals->count() > 0)
        <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between mb-8">
                <div>
                    <h2 class="text-2xl sm:text-3xl font-black text-slate-900 tracking-tight">New Arrivals</h2>
                    <p class="text-sm text-slate-500 mt-1">Freshly stocked items added this week</p>
                </div>
                <a href="{{ route('shop.index', ['sort' => 'latest']) }}" class="text-sm font-bold text-primary-600 hover:text-primary-700">View All &rarr;</a>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
                @foreach($newArrivals as $product)
                    @include('frontend.shop._product_card', ['product' => $product])
                @endforeach
            </div>
        </section>
    @endif

    <!-- Featured Brands -->
    @if($featuredBrands->count() > 0)
        <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center max-w-xl mx-auto mb-8">
                <h2 class="text-2xl font-black text-slate-900 tracking-tight">Featured Brands</h2>
                <p class="text-sm text-slate-500 mt-1">Official store partners and top international labels</p>
            </div>
            <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-5 gap-4">
                @foreach($featuredBrands as $brand)
                    <a href="{{ route('shop.index', ['brand' => $brand->slug]) }}" class="flex items-center justify-center p-6 bg-white border border-slate-200/80 rounded-xl hover:shadow-md hover:border-slate-300 transition text-slate-700 font-extrabold text-base">
                        @if($brand->logo)
                            <img src="{{ asset('storage/' . $brand->logo) }}" alt="{{ $brand->name }}" class="max-h-8 max-w-full object-contain grayscale hover:grayscale-0 transition" />
                        @else
                            <span>{{ $brand->name }}</span>
                        @endif
                    </a>
                @endforeach
            </div>
        </section>
    @endif

    <!-- Customer Reviews / Testimonials -->
    @if($featuredReviews->count() > 0)
        <section class="bg-slate-100 py-16">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="text-center max-w-xl mx-auto mb-10">
                    <h2 class="text-2xl sm:text-3xl font-black text-slate-900 tracking-tight">What Our Customers Say</h2>
                    <p class="text-sm text-slate-500 mt-1">Real ratings and verified feedback from genuine shoppers</p>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    @foreach($featuredReviews as $rev)
                        <div class="bg-white p-6 rounded-2xl shadow-sm border border-slate-200/60 flex flex-col justify-between">
                            <div class="space-y-3">
                                <div class="flex text-amber-400 text-sm">
                                    @for($i = 1; $i <= 5; $i++)
                                        <i class="fa-solid fa-star {{ $i <= $rev->rating ? 'text-amber-400' : 'text-slate-200' }}"></i>
                                    @endfor
                                </div>
                                <p class="text-sm text-slate-600 italic">"{{ Str::limit($rev->comment, 150) }}"</p>
                            </div>
                            <div class="pt-4 border-t border-slate-100 flex items-center justify-between text-xs text-slate-500 mt-4">
                                <span class="font-bold text-slate-800">{{ $rev->user->name ?? 'Verified Buyer' }}</span>
                                <span class="text-[11px] bg-emerald-50 text-emerald-700 px-2 py-0.5 rounded font-semibold"><i class="fa-solid fa-circle-check mr-1"></i> Verified</span>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    <!-- Latest Blog Posts -->
    @if($latestBlogs->count() > 0)
        <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between mb-8">
                <div>
                    <h2 class="text-2xl sm:text-3xl font-black text-slate-900 tracking-tight">From Our Blog</h2>
                    <p class="text-sm text-slate-500 mt-1">Insights, buying guides, and styling tips</p>
                </div>
                <a href="{{ route('blog.index') }}" class="text-sm font-bold text-primary-600 hover:text-primary-700">Read More &rarr;</a>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                @foreach($latestBlogs as $blog)
                    <article class="bg-white rounded-2xl overflow-hidden border border-slate-200/60 shadow-sm hover:shadow-md transition group flex flex-col">
                        <div class="h-48 overflow-hidden bg-slate-100">
                            <img src="{{ $blog->image_url }}" alt="{{ $blog->title }}" class="w-full h-full object-cover group-hover:scale-105 transition duration-500" />
                        </div>
                        <div class="p-6 flex-1 flex flex-col justify-between">
                            <div>
                                <span class="text-[11px] font-bold text-primary-600 uppercase tracking-wider">{{ $blog->published_at ? $blog->published_at->format('M d, Y') : '' }}</span>
                                <h3 class="text-base font-bold text-slate-900 mt-1 group-hover:text-primary-600 transition leading-snug">
                                    <a href="{{ route('blog.show', $blog->slug) }}">{{ $blog->title }}</a>
                                </h3>
                                <p class="text-xs text-slate-500 mt-2 line-clamp-2 leading-relaxed">{{ $blog->excerpt }}</p>
                            </div>
                            <div class="pt-4 mt-4 border-t border-slate-100 flex items-center justify-between text-xs font-semibold text-primary-600">
                                <span>Read Full Article</span>
                                <i class="fa-solid fa-arrow-right text-[10px] group-hover:translate-x-1 transition-transform"></i>
                            </div>
                        </div>
                    </article>
                @endforeach
            </div>
        </section>
    @endif

</div>
@endsection
