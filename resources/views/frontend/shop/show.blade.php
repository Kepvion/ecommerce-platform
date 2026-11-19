@extends('layouts.app')

@section('title', $product->name . ' - Product Details')
@section('meta_description', $product->meta_description ?: $product->short_description)

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8" x-data="{
    selectedImage: '{{ $product->primary_image_url }}',
    selectedVariant: {{ $product->variants->first() ? $product->variants->first()->id : 'null' }},
    quantity: 1,
    stock: {{ $product->variants->first() ? $product->variants->first()->stock : $product->stock }},
    unitPrice: {{ $product->effective_price }}
}">

    <!-- Breadcrumb -->
    <nav class="flex text-xs font-medium text-slate-500 mb-6 space-x-2">
        <a href="{{ route('home') }}" class="hover:text-primary-600">Home</a>
        <span>/</span>
        <a href="{{ route('shop.index') }}" class="hover:text-primary-600">Shop</a>
        <span>/</span>
        <a href="{{ route('shop.index', ['category' => $product->category->slug ?? '']) }}" class="hover:text-primary-600">{{ $product->category->name ?? 'Category' }}</a>
        <span>/</span>
        <span class="text-slate-800 truncate max-w-xs">{{ $product->name }}</span>
    </nav>

    <div class="bg-white rounded-3xl border border-slate-200/80 shadow-sm p-6 sm:p-10 mb-12">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-10 lg:gap-14">
            
            <!-- Left: Gallery -->
            <div class="space-y-4">
                <!-- Main Image Preview -->
                <div class="h-96 sm:h-[460px] bg-slate-50 rounded-2xl border border-slate-100 p-6 flex items-center justify-center overflow-hidden relative group">
                    <img :src="selectedImage" alt="{{ $product->name }}" class="max-h-full max-w-full object-contain transition duration-500 group-hover:scale-105" />
                    
                    @if($product->discount_percent > 0)
                        <span class="absolute top-4 left-4 px-3 py-1 bg-rose-500 text-white text-xs font-black rounded-lg uppercase tracking-wider shadow">
                            Save {{ $product->discount_percent }}%
                        </span>
                    @endif
                </div>

                <!-- Thumbnails -->
                <div class="flex space-x-3 overflow-x-auto pb-2">
                    <button type="button" @click="selectedImage = '{{ $product->primary_image_url }}'"
                            :class="selectedImage === '{{ $product->primary_image_url }}' ? 'border-primary-600 ring-2 ring-primary-100' : 'border-slate-200 hover:border-slate-400'"
                            class="w-16 h-16 rounded-xl border bg-slate-50 p-1 flex-shrink-0 flex items-center justify-center overflow-hidden transition">
                        <img src="{{ $product->primary_image_url }}" alt="Thumb" class="max-h-full max-w-full object-contain" />
                    </button>
                    @foreach($product->images as $img)
                        <button type="button" @click="selectedImage = '{{ $img->url }}'"
                                :class="selectedImage === '{{ $img->url }}' ? 'border-primary-600 ring-2 ring-primary-100' : 'border-slate-200 hover:border-slate-400'"
                                class="w-16 h-16 rounded-xl border bg-slate-50 p-1 flex-shrink-0 flex items-center justify-center overflow-hidden transition">
                            <img src="{{ $img->url }}" alt="Thumb" class="max-h-full max-w-full object-contain" />
                        </button>
                    @endforeach
                </div>
            </div>

            <!-- Right: Product Info & Actions -->
            <div class="space-y-6 flex flex-col justify-between">
                <div>
                    <!-- Brand & Category & SKU -->
                    <div class="flex items-center space-x-3 text-xs text-slate-500 font-semibold mb-2">
                        @if($product->brand)
                            <a href="{{ route('shop.index', ['brand' => $product->brand->slug]) }}" class="text-primary-600 uppercase tracking-wider font-bold">
                                {{ $product->brand->name }}
                            </a>
                            <span>&bull;</span>
                        @endif
                        <span>Category: {{ $product->category->name ?? 'General' }}</span>
                        <span>&bull;</span>
                        <span class="text-slate-400">SKU: {{ $product->sku }}</span>
                    </div>

                    <!-- Title -->
                    <h1 class="text-2xl sm:text-3xl font-black text-slate-900 tracking-tight leading-snug">
                        {{ $product->name }}
                    </h1>

                    <!-- Rating & Reviews Count -->
                    <div class="flex items-center space-x-2 mt-3">
                        <div class="flex text-amber-400 text-sm">
                            @for($i = 1; $i <= 5; $i++)
                                <i class="fa-solid fa-star {{ $i <= $product->average_rating ? 'text-amber-400' : 'text-slate-200' }}"></i>
                            @endfor
                        </div>
                        <span class="text-xs font-bold text-slate-700">{{ number_format($product->average_rating, 1) }}</span>
                        <span class="text-xs text-slate-400">({{ $product->reviews_count }} verified reviews)</span>
                    </div>

                    <!-- Pricing -->
                    <div class="mt-4 p-4 bg-slate-50 rounded-2xl border border-slate-100 flex items-baseline space-x-3">
                        @if($product->sale_price && $product->sale_price < $product->price)
                            <span class="text-3xl font-black text-slate-900">{{ \App\Models\Setting::get('currency_symbol', '₹') }}{{ number_format($product->sale_price, 2) }}</span>
                            <span class="text-base text-slate-400 line-through">{{ \App\Models\Setting::get('currency_symbol', '₹') }}{{ number_format($product->price, 2) }}</span>
                            <span class="px-2 py-0.5 bg-emerald-100 text-emerald-800 text-xs font-black rounded-md">
                                You Save {{ \App\Models\Setting::get('currency_symbol', '₹') }}{{ number_format($product->price - $product->sale_price, 2) }}
                            </span>
                        @else
                            <span class="text-3xl font-black text-slate-900">{{ \App\Models\Setting::get('currency_symbol', '₹') }}{{ number_format($product->price, 2) }}</span>
                        @endif
                    </div>

                    <!-- Short Description -->
                    @if($product->short_description)
                        <p class="text-sm text-slate-600 mt-4 leading-relaxed">
                            {{ $product->short_description }}
                        </p>
                    @endif

                    <!-- Stock Status Indicator -->
                    <div class="mt-4 flex items-center space-x-2 text-xs font-bold">
                        @if($product->stock > 5)
                            <span class="w-2 h-2 rounded-full bg-emerald-500"></span>
                            <span class="text-emerald-700">In Stock ({{ $product->stock }} units available)</span>
                        @elseif($product->stock > 0)
                            <span class="w-2 h-2 rounded-full bg-amber-500 animate-pulse"></span>
                            <span class="text-amber-700">Low Stock - Only {{ $product->stock }} left!</span>
                        @else
                            <span class="w-2 h-2 rounded-full bg-rose-500"></span>
                            <span class="text-rose-700">Currently Out of Stock</span>
                        @endif
                    </div>

                    <!-- Variants (Size / Color) -->
                    @if($product->variants->count() > 0)
                        <div class="mt-6 space-y-3">
                            <label class="block text-xs font-bold uppercase tracking-wider text-slate-500">Available Options</label>
                            <div class="flex flex-wrap gap-2">
                                @foreach($product->variants as $variant)
                                    <button type="button" 
                                            @click="selectedVariant = {{ $variant->id }}; stock = {{ $variant->stock }}; @if($variant->price) unitPrice = {{ $variant->price }} @endif"
                                            :class="selectedVariant === {{ $variant->id }} ? 'bg-primary-600 text-white border-primary-600 shadow' : 'bg-slate-50 text-slate-800 border-slate-200 hover:border-slate-300'"
                                            class="px-4 py-2 text-xs font-bold rounded-xl border transition flex items-center space-x-2">
                                        @if($variant->size) <span>Size: {{ $variant->size }}</span> @endif
                                        @if($variant->color) <span>Color: {{ $variant->color }}</span> @endif
                                        @if($variant->price) <span>({{ \App\Models\Setting::get('currency_symbol', '₹') }}{{ number_format($variant->price) }})</span> @endif
                                    </button>
                                @endforeach
                            </div>
                        </div>
                    @endif
                </div>

                <!-- Add to Cart Form -->
                <form action="{{ route('cart.add') }}" method="POST" class="space-y-4 pt-6 border-t border-slate-100">
                    @csrf
                    <input type="hidden" name="product_id" value="{{ $product->id }}">
                    <input type="hidden" name="variant_id" :value="selectedVariant">

                    <div class="flex items-center space-x-4">
                        <!-- Quantity selector -->
                        <div class="flex items-center border border-slate-200 rounded-xl bg-slate-50 p-1">
                            <button type="button" @click="quantity = Math.max(1, quantity - 1)" class="w-8 h-8 flex items-center justify-center text-slate-600 hover:text-slate-900 rounded-lg hover:bg-white font-bold transition">
                                <i class="fa-solid fa-minus text-xs"></i>
                            </button>
                            <input type="number" name="quantity" x-model="quantity" min="1" :max="stock" class="w-12 text-center bg-transparent text-sm font-black text-slate-900 focus:outline-none" readonly />
                            <button type="button" @click="quantity = Math.min(stock, quantity + 1)" class="w-8 h-8 flex items-center justify-center text-slate-600 hover:text-slate-900 rounded-lg hover:bg-white font-bold transition">
                                <i class="fa-solid fa-plus text-xs"></i>
                            </button>
                        </div>

                        <!-- Add to Cart Button -->
                        @if($product->stock > 0)
                            <button type="submit" class="flex-1 py-3.5 bg-brand-600 hover:bg-brand-700 text-white text-sm font-black rounded-xl shadow-lg hover:shadow-brand-600/30 flex items-center justify-center space-x-2 transition">
                                <i class="fa-solid fa-cart-plus"></i>
                                <span>Add to Cart</span>
                            </button>
                        @else
                            <button type="button" disabled class="flex-1 py-3.5 bg-slate-200 text-slate-400 text-sm font-bold rounded-xl cursor-not-allowed">
                                Out of Stock
                            </button>
                        @endif

                        <!-- Wishlist Toggle -->
                        @auth('web')
                            <button type="button" onclick="document.getElementById('wishlistFormDetail').submit()" class="w-12 h-12 rounded-xl border border-slate-200 hover:bg-rose-50 hover:border-rose-200 flex items-center justify-center text-slate-500 hover:text-rose-600 transition">
                                <i class="fa-regular fa-heart text-lg"></i>
                            </button>
                        @else
                            <a href="{{ route('login') }}" class="w-12 h-12 rounded-xl border border-slate-200 hover:bg-rose-50 hover:border-rose-200 flex items-center justify-center text-slate-500 hover:text-rose-600 transition">
                                <i class="fa-regular fa-heart text-lg"></i>
                            </a>
                        @endauth
                    </div>
                </form>

                <!-- Hidden Wishlist form -->
                @auth('web')
                    <form id="wishlistFormDetail" action="{{ route('wishlist.toggle') }}" method="POST" class="hidden">
                        @csrf
                        <input type="hidden" name="product_id" value="{{ $product->id }}">
                    </form>
                @endauth

                <!-- Trust Guarantee Grid -->
                <div class="grid grid-cols-3 gap-2 pt-4 text-center text-[11px] text-slate-500 font-semibold border-t border-slate-100">
                    <div class="p-2 bg-slate-50 rounded-lg"><i class="fa-solid fa-rotate-left text-brand-600 block text-sm mb-1"></i> Easy 7-Day Returns</div>
                    <div class="p-2 bg-slate-50 rounded-lg"><i class="fa-solid fa-truck-fast text-brand-600 block text-sm mb-1"></i> Fast Delivery</div>
                    <div class="p-2 bg-slate-50 rounded-lg"><i class="fa-solid fa-lock text-brand-600 block text-sm mb-1"></i> Razorpay Protected</div>
                </div>

            </div>

        </div>
    </div>

    <!-- Product Description & Specifications Tabs -->
    <div class="bg-white rounded-3xl border border-slate-200/80 shadow-sm p-6 sm:p-10 mb-12" x-data="{ tab: 'description' }">
        <div class="flex border-b border-slate-200 space-x-8 mb-8 text-sm font-bold">
            <button @click="tab = 'description'" :class="tab === 'description' ? 'text-primary-600 border-b-2 border-primary-600' : 'text-slate-500 hover:text-slate-800'" class="pb-3 transition">
                Description
            </button>
            <button @click="tab = 'specs'" :class="tab === 'specs' ? 'text-primary-600 border-b-2 border-primary-600' : 'text-slate-500 hover:text-slate-800'" class="pb-3 transition">
                Specifications
            </button>
            <button @click="tab = 'reviews'" :class="tab === 'reviews' ? 'text-primary-600 border-b-2 border-primary-600' : 'text-slate-500 hover:text-slate-800'" class="pb-3 transition">
                Customer Reviews ({{ $product->reviews_count }})
            </button>
        </div>

        <!-- Description Tab Content -->
        <div x-show="tab === 'description'" class="prose max-w-none text-sm text-slate-600 leading-relaxed">
            {!! nl2br(e($product->description ?: 'No detailed description available.')) !!}
        </div>

        <!-- Specifications Tab Content -->
        <div x-show="tab === 'specs'" class="space-y-4">
            @if(!empty($product->specifications) && is_array($product->specifications))
                <table class="min-w-full divide-y divide-slate-200 text-sm">
                    <tbody>
                        @foreach($product->specifications as $key => $val)
                            <tr class="odd:bg-slate-50">
                                <td class="px-4 py-2.5 font-bold text-slate-700 w-1/3">{{ $key }}</td>
                                <td class="px-4 py-2.5 text-slate-600">{{ is_array($val) ? implode(', ', $val) : $val }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            @else
                <p class="text-sm text-slate-500 italic">Standard manufacturer specifications apply.</p>
            @endif
        </div>

        <!-- Reviews Tab Content -->
        <div x-show="tab === 'reviews'" class="space-y-8">
            <!-- Review submission form -->
            @auth('web')
                <div class="bg-slate-50 p-6 rounded-2xl border border-slate-200">
                    <h4 class="text-sm font-bold text-slate-900 mb-3">Write a Customer Review</h4>
                    <form action="{{ route('review.store', $product->id) }}" method="POST" class="space-y-4">
                        @csrf
                        <div>
                            <label class="block text-xs font-bold text-slate-600 mb-1">Your Rating</label>
                            <select name="rating" class="px-3 py-2 bg-white border border-slate-200 rounded-lg text-xs font-semibold text-slate-800">
                                <option value="5">★★★★★ (5/5) - Excellent</option>
                                <option value="4">★★★★☆ (4/5) - Good</option>
                                <option value="3">★★★☆☆ (3/5) - Average</option>
                                <option value="2">★★☆☆☆ (2/5) - Poor</option>
                                <option value="1">★☆☆☆☆ (1/5) - Terrible</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-600 mb-1">Your Review Feedback</label>
                            <textarea name="comment" rows="3" required placeholder="Describe what you liked or disliked about this product..." class="w-full px-3 py-2 bg-white border border-slate-200 rounded-xl text-xs text-slate-800 focus:ring-2 focus:ring-primary-500"></textarea>
                        </div>
                        <button type="submit" class="px-5 py-2 bg-primary-600 hover:bg-primary-700 text-white text-xs font-bold rounded-lg shadow-sm">
                            Submit Review
                        </button>
                    </form>
                </div>
            @else
                <p class="text-xs text-slate-500">Please <a href="{{ route('login') }}" class="text-primary-600 font-bold underline">log in</a> to leave a product review.</p>
            @endauth

            <!-- Existing reviews list -->
            <div class="space-y-4">
                @forelse($product->reviews as $review)
                    <div class="p-4 rounded-xl border border-slate-100 bg-white space-y-2">
                        <div class="flex items-center justify-between">
                            <span class="text-xs font-bold text-slate-800">{{ $review->user->name ?? 'Shopper' }}</span>
                            <div class="flex text-amber-400 text-xs">
                                @for($i = 1; $i <= 5; $i++)
                                    <i class="fa-solid fa-star {{ $i <= $review->rating ? 'text-amber-400' : 'text-slate-200' }}"></i>
                                @endfor
                            </div>
                        </div>
                        <p class="text-xs text-slate-600">{{ $review->comment }}</p>
                        <span class="text-[10px] text-slate-400">{{ $review->created_at->format('M d, Y') }}</span>
                    </div>
                @empty
                    <p class="text-xs text-slate-400 italic">No reviews yet. Be the first to review this product!</p>
                @endforelse
            </div>
        </div>
    </div>

    <!-- Related Products -->
    @if($relatedProducts->count() > 0)
        <div class="space-y-6">
            <h2 class="text-xl font-black text-slate-900 tracking-tight">You Might Also Like</h2>
            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-6">
                @foreach($relatedProducts as $rel)
                    @include('frontend.shop._product_card', ['product' => $rel])
                @endforeach
            </div>
        </div>
    @endif

</div>
@endsection
