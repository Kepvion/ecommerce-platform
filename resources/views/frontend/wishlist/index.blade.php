@extends('layouts.app')

@section('title', 'My Wishlist')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <h1 class="text-2xl sm:text-3xl font-black text-slate-900 tracking-tight mb-8">My Wishlist</h1>

    @if($wishlists->count() > 0)
        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-6">
            @foreach($wishlists as $item)
                @if($item->product)
                    <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm p-4 flex flex-col justify-between space-y-4">
                        <div class="h-48 bg-slate-50 rounded-xl p-3 flex items-center justify-center overflow-hidden">
                            <img src="{{ $item->product->primary_image_url }}" alt="{{ $item->product->name }}" class="max-h-full max-w-full object-contain" />
                        </div>
                        <div>
                            <h3 class="text-sm font-bold text-slate-900 truncate">
                                <a href="{{ route('product.show', $item->product->slug) }}">{{ $item->product->name }}</a>
                            </h3>
                            <span class="text-base font-black text-slate-900 mt-1 block">
                                {{ \App\Models\Setting::get('currency_symbol', '₹') }}{{ number_format($item->product->effective_price, 2) }}
                            </span>
                        </div>
                        <div class="flex items-center space-x-2 pt-2 border-t border-slate-100">
                            <form action="{{ route('wishlist.move_to_cart', $item->product->id) }}" method="POST" class="flex-1">
                                @csrf
                                <button type="submit" class="w-full py-2 bg-brand-600 hover:bg-brand-700 text-white text-xs font-bold rounded-lg shadow-sm">
                                    Move to Cart
                                </button>
                            </form>
                            <form action="{{ route('wishlist.toggle') }}" method="POST">
                                @csrf
                                <input type="hidden" name="product_id" value="{{ $item->product->id }}">
                                <button type="submit" class="p-2 text-slate-400 hover:text-rose-600" title="Remove">
                                    <i class="fa-regular fa-trash-can text-sm"></i>
                                </button>
                            </form>
                        </div>
                    </div>
                @endif
            @endforeach
        </div>
    @else
        <div class="bg-white rounded-3xl border border-slate-200 p-12 text-center space-y-4 max-w-md mx-auto">
            <div class="w-16 h-16 bg-rose-50 text-rose-400 rounded-full flex items-center justify-center mx-auto text-2xl">
                <i class="fa-regular fa-heart"></i>
            </div>
            <h3 class="text-lg font-bold text-slate-900">Your wishlist is empty</h3>
            <p class="text-xs text-slate-500">Save your favorite products to buy them later or share them with friends.</p>
            <a href="{{ route('shop.index') }}" class="inline-block px-6 py-2.5 bg-primary-600 text-white text-xs font-bold rounded-xl shadow">Explore Store</a>
        </div>
    @endif
</div>
@endsection
