@extends('layouts.app')

@section('title', 'About Us - ' . \App\Models\Setting::get('store_name', 'ApexStore'))

@section('content')
<div class="max-w-5xl mx-auto px-4 py-12 space-y-12">
    <div class="bg-white p-8 sm:p-14 rounded-3xl border border-slate-200/80 shadow-sm space-y-8">
        <div class="max-w-2xl">
            <span class="text-xs font-bold uppercase tracking-wider text-brand-600">Our Story</span>
            <h1 class="text-3xl sm:text-4xl font-black text-slate-900 tracking-tight mt-1">
                Delivering Excellence Directly to Your Doorstep
            </h1>
            <p class="text-sm text-slate-600 mt-4 leading-relaxed">
                Founded with a mission to bring authentic, high quality consumer products, electronics, and fashion apparel to discerning shoppers worldwide. We partner directly with verified manufacturers and brands to ensure complete product authenticity.
            </p>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-3 gap-6 pt-6 border-t border-slate-100">
            <div class="p-5 bg-slate-50 rounded-2xl border border-slate-100 space-y-2">
                <i class="fa-solid fa-award text-brand-600 text-2xl"></i>
                <h3 class="font-black text-sm text-slate-900">100% Genuine Products</h3>
                <p class="text-xs text-slate-500">Every item in our catalog is authentic and covered by warranty.</p>
            </div>
            <div class="p-5 bg-slate-50 rounded-2xl border border-slate-100 space-y-2">
                <i class="fa-solid fa-shield-check text-primary-600 text-2xl"></i>
                <h3 class="font-black text-sm text-slate-900">Razorpay Protected</h3>
                <p class="text-xs text-slate-500">Industry standard encrypted payments and zero fraud risk.</p>
            </div>
            <div class="p-5 bg-slate-50 rounded-2xl border border-slate-100 space-y-2">
                <i class="fa-solid fa-headset text-indigo-600 text-2xl"></i>
                <h3 class="font-black text-sm text-slate-900">Dedicated Support</h3>
                <p class="text-xs text-slate-500">Our support desk is ready to assist you 7 days a week.</p>
            </div>
        </div>
    </div>
</div>
@endsection
