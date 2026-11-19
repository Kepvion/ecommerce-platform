@extends('layouts.admin')

@section('title', 'SEO Settings')
@section('page-title', 'Search Engine Optimization (SEO)')

@section('content')
<div class="max-w-2xl bg-white rounded-2xl p-6 border border-slate-200/80 shadow-sm">
    <form action="{{ route('admin.settings.seo.update') }}" method="POST" class="space-y-4 text-xs">
        @csrf
        @method('PUT')

        <div>
            <label class="block font-bold text-slate-700 uppercase tracking-wider text-[11px] mb-1">Default Meta Title</label>
            <input type="text" name="meta_title" value="{{ old('meta_title', \App\Models\Setting::get('meta_title', 'ApexStore - Premier Online Shopping Destination')) }}"
                   class="w-full px-3 py-2 rounded-xl border border-slate-300 focus:ring-2 focus:ring-emerald-500 focus:outline-none">
        </div>

        <div>
            <label class="block font-bold text-slate-700 uppercase tracking-wider text-[11px] mb-1">Default Meta Description</label>
            <textarea name="meta_description" rows="3" class="w-full px-3 py-2 rounded-xl border border-slate-300 focus:ring-2 focus:ring-emerald-500 focus:outline-none">{{ old('meta_description', \App\Models\Setting::get('meta_description', 'Discover premium electronics, audio equipment, smartphones, and fashion accessories with fast delivery and Razorpay secure payments.')) }}</textarea>
        </div>

        <div>
            <label class="block font-bold text-slate-700 uppercase tracking-wider text-[11px] mb-1">Meta Keywords</label>
            <input type="text" name="meta_keywords" value="{{ old('meta_keywords', \App\Models\Setting::get('meta_keywords', 'ecommerce, online shop, gadgets, headphones, smartphones, fast shipping')) }}"
                   class="w-full px-3 py-2 rounded-xl border border-slate-300 focus:ring-2 focus:ring-emerald-500 focus:outline-none">
        </div>

        <div class="pt-4 border-t border-slate-100">
            <button type="submit" class="px-5 py-2.5 bg-emerald-600 hover:bg-emerald-700 text-white font-bold rounded-xl shadow transition">
                Save SEO Metadata
            </button>
        </div>
    </form>
</div>
@endsection
