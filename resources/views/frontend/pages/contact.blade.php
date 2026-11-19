@extends('layouts.app')

@section('title', 'Contact Us')

@section('content')
<div class="max-w-5xl mx-auto px-4 py-12">
    <div class="bg-white rounded-3xl border border-slate-200/80 shadow-sm p-8 sm:p-12">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-10">
            <div class="space-y-6">
                <div>
                    <span class="text-xs font-bold uppercase tracking-wider text-primary-600">Get In Touch</span>
                    <h1 class="text-3xl font-black text-slate-900 tracking-tight mt-1">We'd Love to Hear From You</h1>
                    <p class="text-sm text-slate-500 mt-2 leading-relaxed">
                        Have a question about an order, shipment, or return? Reach out to our customer happiness team.
                    </p>
                </div>

                <div class="space-y-3 text-xs text-slate-700">
                    <p><i class="fa-solid fa-envelope text-slate-400 w-5 mr-2"></i> {{ \App\Models\Setting::get('store_email', 'support@ecommerce.test') }}</p>
                    <p><i class="fa-solid fa-phone text-slate-400 w-5 mr-2"></i> {{ \App\Models\Setting::get('store_phone', '+91 98765 43210') }}</p>
                    <p><i class="fa-solid fa-location-dot text-slate-400 w-5 mr-2"></i> {{ \App\Models\Setting::get('store_address', '123 E-Commerce Blvd, Tech City, India') }}</p>
                </div>
            </div>

            <form action="{{ route('page.contact.submit') }}" method="POST" class="space-y-4">
                @csrf
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Your Name *</label>
                    <input type="text" name="name" required class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs text-slate-900" />
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Email Address *</label>
                    <input type="email" name="email" required class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs text-slate-900" />
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Subject *</label>
                    <input type="text" name="subject" required class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs text-slate-900" />
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Message *</label>
                    <textarea name="message" rows="4" required class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs text-slate-900"></textarea>
                </div>
                <button type="submit" class="w-full py-3 bg-primary-600 hover:bg-primary-700 text-white text-xs font-bold uppercase tracking-wider rounded-xl shadow transition">
                    Send Message
                </button>
            </form>
        </div>
    </div>
</div>
@endsection
