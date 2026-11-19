@extends('layouts.admin')

@section('title', 'Featured Products')
@section('page-title', 'Curate Featured Products on Homepage')

@section('content')
<form action="{{ route('admin.featured_products.update') }}" method="POST" class="space-y-6">
    @csrf

    <div class="bg-white rounded-2xl p-6 border border-slate-200/80 shadow-sm">
        <div class="flex items-center justify-between mb-4">
            <div>
                <h3 class="text-xs font-bold text-slate-900 uppercase tracking-wider">Select Featured Catalog Products</h3>
                <p class="text-xs text-slate-500">Check the boxes below to display items in the Homepage "Featured Products" grid section.</p>
            </div>
            <button type="submit" class="px-5 py-2.5 bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-xs rounded-xl shadow transition">
                Save Featured Selection
            </button>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4 pt-4 border-t border-slate-100">
            @foreach($allProducts as $p)
                <label class="flex items-start space-x-3 p-3 rounded-xl border border-slate-200 hover:border-emerald-500 transition cursor-pointer bg-slate-50/50">
                    <input type="checkbox" name="product_ids[]" value="{{ $p->id }}" {{ $p->is_featured ? 'checked' : '' }}
                           class="mt-1 w-4 h-4 text-emerald-600 rounded border-slate-300 focus:ring-emerald-500">
                    <div class="truncate">
                        <span class="font-bold text-slate-900 text-xs block truncate">{{ $p->name }}</span>
                        <span class="text-[10px] text-emerald-600 font-bold block">₹{{ number_format($p->price, 2) }}</span>
                        <span class="text-[10px] text-slate-400 font-mono">{{ $p->sku }}</span>
                    </div>
                </label>
            @endforeach
        </div>
    </div>
</form>
@endsection
