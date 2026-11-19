@extends('layouts.app')

@section('title', 'Create Account')

@section('content')
<div class="max-w-md mx-auto px-4 py-16">
    <div class="bg-white p-8 sm:p-10 rounded-3xl border border-slate-200/80 shadow-xl space-y-6">
        <div class="text-center space-y-1">
            <h1 class="text-2xl font-black text-slate-900 tracking-tight">Create Account</h1>
            <p class="text-xs text-slate-500">Join our shopping platform for personalized offers</p>
        </div>

        <form action="{{ route('register') }}" method="POST" class="space-y-4">
            @csrf
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Full Name</label>
                <input type="text" name="name" value="{{ old('name') }}" required autofocus
                       class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-xs text-slate-900 focus:ring-2 focus:ring-primary-500" />
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Email Address</label>
                <input type="email" name="email" value="{{ old('email') }}" required
                       class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-xs text-slate-900 focus:ring-2 focus:ring-primary-500" />
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Phone Number (Optional)</label>
                <input type="text" name="phone" value="{{ old('phone') }}"
                       class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-xs text-slate-900 focus:ring-2 focus:ring-primary-500" />
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Password</label>
                <input type="password" name="password" required
                       class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-xs text-slate-900 focus:ring-2 focus:ring-primary-500" />
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Confirm Password</label>
                <input type="password" name="password_confirmation" required
                       class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-xs text-slate-900 focus:ring-2 focus:ring-primary-500" />
            </div>

            <button type="submit" class="w-full py-3 bg-brand-600 hover:bg-brand-700 text-white text-xs font-bold uppercase tracking-wider rounded-xl shadow-lg transition">
                Create My Account
            </button>
        </form>

        <div class="text-center text-xs text-slate-500 pt-4 border-t border-slate-100">
            Already registered? <a href="{{ route('login') }}" class="font-bold text-primary-600 hover:underline">Log in</a>
        </div>
    </div>
</div>
@endsection
