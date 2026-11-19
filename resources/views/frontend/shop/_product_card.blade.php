<div class="bg-white rounded-2xl border border-slate-200/70 shadow-sm hover:shadow-xl transition-all duration-300 flex flex-col justify-between group overflow-hidden relative">
    
    <!-- Badges -->
    <div class="absolute top-3 left-3 z-10 flex flex-col gap-1">
        @if($product->discount_percent > 0)
            <span class="px-2 py-0.5 bg-rose-500 text-white text-[10px] font-black rounded-md uppercase tracking-wider shadow">
                -{{ $product->discount_percent }}%
            </span>
        @endif
        @if($product->is_bestseller)
            <span class="px-2 py-0.5 bg-amber-500 text-white text-[10px] font-black rounded-md uppercase tracking-wider shadow">
                Hot
            </span>
        @endif
        @if($product->is_new_arrival)
            <span class="px-2 py-0.5 bg-brand-500 text-white text-[10px] font-black rounded-md uppercase tracking-wider shadow">
                New
            </span>
        @endif
    </div>

    <!-- Wishlist Button -->
    <div class="absolute top-3 right-3 z-10">
        @auth('web')
            <form action="{{ route('wishlist.toggle') }}" method="POST">
                @csrf
                <input type="hidden" name="product_id" value="{{ $product->id }}">
                <button type="submit" class="w-8 h-8 rounded-full bg-white/90 backdrop-blur shadow-sm hover:bg-rose-50 flex items-center justify-center text-slate-400 hover:text-rose-600 transition">
                    <i class="fa-regular fa-heart text-sm"></i>
                </button>
            </form>
        @else
            <a href="{{ route('login') }}" class="w-8 h-8 rounded-full bg-white/90 backdrop-blur shadow-sm hover:bg-rose-50 flex items-center justify-center text-slate-400 hover:text-rose-600 transition">
                <i class="fa-regular fa-heart text-sm"></i>
            </a>
        @endauth
    </div>

    <!-- Product Image -->
    <a href="{{ route('product.show', $product->slug) }}" class="block relative h-52 bg-slate-50 p-4 flex items-center justify-center overflow-hidden">
        <img src="{{ $product->primary_image_url }}" alt="{{ $product->name }}" class="max-h-full max-w-full object-contain group-hover:scale-105 transition-transform duration-500" />
    </a>

    <!-- Product Details -->
    <div class="p-4 flex-1 flex flex-col justify-between">
        <div>
            <div class="flex items-center justify-between text-[11px] text-slate-400 font-medium mb-1">
                <span>{{ $product->category->name ?? 'Store' }}</span>
                @if($product->brand)
                    <span class="text-slate-500 font-semibold">{{ $product->brand->name }}</span>
                @endif
            </div>

            <h3 class="text-sm font-bold text-slate-800 hover:text-primary-600 transition line-clamp-2 leading-snug">
                <a href="{{ route('product.show', $product->slug) }}">{{ $product->name }}</a>
            </h3>

            <!-- Rating -->
            <div class="flex items-center space-x-1.5 mt-1.5 text-xs">
                <div class="flex text-amber-400 text-[11px]">
                    @for($i = 1; $i <= 5; $i++)
                        <i class="fa-solid fa-star {{ $i <= $product->average_rating ? 'text-amber-400' : 'text-slate-200' }}"></i>
                    @endfor
                </div>
                <span class="text-[11px] text-slate-400">({{ $product->reviews_count }})</span>
            </div>
        </div>

        <div class="pt-4 mt-3 border-t border-slate-100 flex items-center justify-between">
            <div>
                @if($product->sale_price && $product->sale_price < $product->price)
                    <span class="text-base font-black text-slate-900">{{ \App\Models\Setting::get('currency_symbol', '₹') }}{{ number_format($product->sale_price, 2) }}</span>
                    <span class="text-xs text-slate-400 line-through ml-1">{{ \App\Models\Setting::get('currency_symbol', '₹') }}{{ number_format($product->price, 2) }}</span>
                @else
                    <span class="text-base font-black text-slate-900">{{ \App\Models\Setting::get('currency_symbol', '₹') }}{{ number_format($product->price, 2) }}</span>
                @endif
            </div>

            @if($product->stock > 0)
                <form action="{{ route('cart.add') }}" method="POST">
                    @csrf
                    <input type="hidden" name="product_id" value="{{ $product->id }}">
                    <input type="hidden" name="quantity" value="1">
                    <button type="submit" class="w-8 h-8 rounded-lg bg-slate-900 hover:bg-brand-600 text-white flex items-center justify-center transition shadow-sm" title="Add to Cart">
                        <i class="fa-solid fa-plus text-xs"></i>
                    </button>
                </form>
            @else
                <span class="text-[10px] font-bold text-rose-500 uppercase">Sold Out</span>
            @endif
        </div>
    </div>
</div>
