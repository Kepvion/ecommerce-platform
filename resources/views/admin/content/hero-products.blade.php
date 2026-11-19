@extends('layouts.admin')

@section('title', 'Hero Showcase Products')
@section('page-title', 'Hero Spotlight Products')

@section('content')
<div class="bg-white rounded-2xl p-6 border border-slate-200/80 shadow-sm space-y-4">
    <h3 class="text-xs font-bold text-slate-900 uppercase tracking-wider">Spotlight Products</h3>
    <p class="text-xs text-slate-500">Manage high-converting products directly linked to hero campaign banners.</p>
    <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-4 pt-2">
        @foreach($products as $p)
            <div class="p-3 rounded-xl border border-slate-200 bg-slate-50 flex items-center space-x-3">
                <img src="{{ $p->primaryImage ? asset('storage/' . $p->primaryImage->image_path) : 'https://placehold.co/80x80' }}" class="w-10 h-10 rounded-lg object-cover">
                <div class="truncate">
                    <span class="font-bold text-slate-900 text-xs block truncate">{{ $p->name }}</span>
                    <span class="text-[10px] text-emerald-600 font-bold">₹{{ number_format($p->price, 2) }}</span>
                </div>
            </div>
        @endforeach
    </div>
</div>
@endsection
