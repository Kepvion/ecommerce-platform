@extends('layouts.admin')

@section('title', 'Featured Brands')
@section('page-title', 'Curate Featured Brand Partners')

@section('content')
<form action="{{ route('admin.featured_brands.update') }}" method="POST" class="space-y-6">
    @csrf

    <div class="bg-white rounded-2xl p-6 border border-slate-200/80 shadow-sm">
        <div class="flex items-center justify-between mb-4">
            <div>
                <h3 class="text-xs font-bold text-slate-900 uppercase tracking-wider">Select Featured Brands for Homepage Logo Carousel</h3>
                <p class="text-xs text-slate-500">Featured brand logos appear prominently on the customer storefront.</p>
            </div>
            <button type="submit" class="px-5 py-2.5 bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-xs rounded-xl shadow transition">
                Save Featured Brands
            </button>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-4 pt-4 border-t border-slate-100">
            @foreach($brands as $brand)
                <label class="flex items-center space-x-3 p-3 rounded-xl border border-slate-200 hover:border-emerald-500 transition cursor-pointer bg-slate-50/50">
                    <input type="checkbox" name="brand_ids[]" value="{{ $brand->id }}" {{ $brand->is_featured ? 'checked' : '' }}
                           class="w-4 h-4 text-emerald-600 rounded border-slate-300 focus:ring-emerald-500">
                    <div class="flex items-center space-x-2 truncate">
                        <div class="w-8 h-8 rounded-lg bg-white border border-slate-200 flex items-center justify-center font-bold text-xs flex-shrink-0">
                            {{ strtoupper(substr($brand->name, 0, 2)) }}
                        </div>
                        <span class="font-bold text-slate-900 text-xs truncate">{{ $brand->name }}</span>
                    </div>
                </label>
            @endforeach
        </div>
    </div>
</form>
@endsection
