@extends('layouts.app')

@section('title', 'Customer Login')

@section('content')
<div class="max-w-md mx-auto px-4 py-16">
    <div class="bg-white p-8 sm:p-10 rounded-3xl border border-slate-200/80 shadow-xl space-y-6">
        <div class="text-center space-y-1">
            <h1 class="text-2xl font-black text-slate-900 tracking-tight">Welcome Back</h1>
            <p class="text-xs text-slate-500">Sign in to manage orders, addresses, and wishlist</p>
        </div>

        <form action="{{ route('login') }}" method="POST" class="space-y-4">
            @csrf
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Email Address</label>
                <input type="email" name="email" value="{{ old('email') }}" required autofocus
                       class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-xs text-slate-900 focus:ring-2 focus:ring-primary-500" />
            </div>

            <div>
                <div class="flex items-center justify-between mb-1">
                    <label class="block text-xs font-bold text-slate-700">Password</label>
                    <a href="{{ route('password.request') }}" class="text-xs text-primary-600 hover:underline">Forgot?</a>
                </div>
                <input type="password" name="password" required
                       class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-xs text-slate-900 focus:ring-2 focus:ring-primary-500" />
            </div>

            <div class="flex items-center">
                <input type="checkbox" name="remember" id="remember" class="rounded text-primary-600 focus:ring-primary-500">
                <label for="remember" class="ml-2 text-xs text-slate-600">Remember me on this device</label>
            </div>

            <button type="submit" class="w-full py-3 bg-primary-600 hover:bg-primary-700 text-white text-xs font-bold uppercase tracking-wider rounded-xl shadow-lg transition">
                Sign In
            </button>
        </form>

        <div class="text-center text-xs text-slate-500 pt-4 border-t border-slate-100">
            Don't have an account? <a href="{{ route('register') }}" class="font-bold text-primary-600 hover:underline">Create Account</a>
        </div>
    </div>
</div>
@endsection
