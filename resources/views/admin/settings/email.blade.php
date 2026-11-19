@extends('layouts.admin')

@section('title', 'SMTP Email Settings')
@section('page-title', 'Outgoing Mail (SMTP) Configuration')

@section('content')
<div class="max-w-2xl bg-white rounded-2xl p-6 border border-slate-200/80 shadow-sm">
    <form action="{{ route('admin.settings.email.update') }}" method="POST" class="space-y-4 text-xs">
        @csrf
        @method('PUT')

        <div class="grid grid-cols-2 gap-4">
            <div>
                <label class="block font-bold text-slate-700 uppercase tracking-wider text-[11px] mb-1">SMTP Host</label>
                <input type="text" name="mail_host" value="{{ old('mail_host', \App\Models\Setting::get('mail_host', '127.0.0.1')) }}"
                       class="w-full px-3 py-2 rounded-xl border border-slate-300 font-mono">
            </div>
            <div>
                <label class="block font-bold text-slate-700 uppercase tracking-wider text-[11px] mb-1">SMTP Port</label>
                <input type="number" name="mail_port" value="{{ old('mail_port', \App\Models\Setting::get('mail_port', '1025')) }}"
                       class="w-full px-3 py-2 rounded-xl border border-slate-300 font-mono">
            </div>
        </div>

        <div class="grid grid-cols-2 gap-4">
            <div>
                <label class="block font-bold text-slate-700 uppercase tracking-wider text-[11px] mb-1">Username</label>
                <input type="text" name="mail_username" value="{{ old('mail_username', \App\Models\Setting::get('mail_username')) }}"
                       class="w-full px-3 py-2 rounded-xl border border-slate-300 font-mono">
            </div>
            <div>
                <label class="block font-bold text-slate-700 uppercase tracking-wider text-[11px] mb-1">Password</label>
                <input type="password" name="mail_password" value="{{ old('mail_password', \App\Models\Setting::get('mail_password')) }}"
                       class="w-full px-3 py-2 rounded-xl border border-slate-300 font-mono">
            </div>
        </div>

        <div class="grid grid-cols-2 gap-4">
            <div>
                <label class="block font-bold text-slate-700 uppercase tracking-wider text-[11px] mb-1">Sender Email</label>
                <input type="email" name="mail_from_address" value="{{ old('mail_from_address', \App\Models\Setting::get('mail_from_address', 'orders@ecommerce.test')) }}"
                       class="w-full px-3 py-2 rounded-xl border border-slate-300">
            </div>
            <div>
                <label class="block font-bold text-slate-700 uppercase tracking-wider text-[11px] mb-1">Sender Name</label>
                <input type="text" name="mail_from_name" value="{{ old('mail_from_name', \App\Models\Setting::get('mail_from_name', 'ApexStore Orders')) }}"
                       class="w-full px-3 py-2 rounded-xl border border-slate-300">
            </div>
        </div>

        <div class="pt-4 border-t border-slate-100">
            <button type="submit" class="px-5 py-2.5 bg-emerald-600 hover:bg-emerald-700 text-white font-bold rounded-xl shadow transition">
                Save SMTP Configuration
            </button>
        </div>
    </form>
</div>
@endsection
