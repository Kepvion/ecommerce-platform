@extends('layouts.app')

@section('title', 'Forgot Password')

@section('content')
<div class="max-w-md mx-auto px-4 py-16">
    <div class="bg-white p-8 sm:p-10 rounded-3xl border border-slate-200/80 shadow-xl space-y-6">
        <div class="text-center space-y-1">
            <h1 class="text-2xl font-black text-slate-900 tracking-tight">Reset Password</h1>
            <p class="text-xs text-slate-500">Enter your email and we'll send you instructions</p>
        </div>

        @if (session('status'))
            <div class="p-3 bg-emerald-50 text-emerald-800 text-xs rounded-xl border border-emerald-200">
                {{ session('status') }}
            </div>
        @endif

        <form action="{{ route('password.email') }}" method="POST" class="space-y-4">
            @csrf
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Email Address</label>
                <input type="email" name="email" required autofocus
                       class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-xs text-slate-900 focus:ring-2 focus:ring-primary-500" />
            </div>

            <button type="submit" class="w-full py-3 bg-slate-900 hover:bg-slate-800 text-white text-xs font-bold uppercase tracking-wider rounded-xl shadow-md transition">
                Send Reset Link
            </button>
        </form>

        <div class="text-center text-xs text-slate-500 pt-4 border-t border-slate-100">
            <a href="{{ route('login') }}" class="font-bold text-primary-600 hover:underline">&larr; Back to login</a>
        </div>
    </div>
</div>
@endsection
