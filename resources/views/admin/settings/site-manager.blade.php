@extends('layouts.admin')

@section('title', 'Site System Status')
@section('page-title', 'Site Health & Server Status')

@section('content')
<div class="grid grid-cols-1 md:grid-cols-2 gap-6">

    <div class="bg-white rounded-2xl p-6 border border-slate-200/80 shadow-sm space-y-3 text-xs">
        <h3 class="text-xs font-bold text-slate-900 uppercase tracking-wider mb-2">Platform Stack Details</h3>
        <div class="flex justify-between py-1.5 border-b border-slate-100">
            <span class="text-slate-500">Framework:</span>
            <span class="font-bold text-slate-900">Laravel {{ app()->version() }}</span>
        </div>
        <div class="flex justify-between py-1.5 border-b border-slate-100">
            <span class="text-slate-500">PHP Version:</span>
            <span class="font-bold text-slate-900">{{ PHP_VERSION }}</span>
        </div>
        <div class="flex justify-between py-1.5 border-b border-slate-100">
            <span class="text-slate-500">Database Engine:</span>
            <span class="font-bold text-slate-900">MySQL / MariaDB</span>
        </div>
        <div class="flex justify-between py-1.5 border-b border-slate-100">
            <span class="text-slate-500">Environment:</span>
            <span class="font-mono font-bold text-emerald-600 uppercase">{{ config('app.env') }}</span>
        </div>
    </div>

    <div class="bg-white rounded-2xl p-6 border border-slate-200/80 shadow-sm space-y-3 text-xs">
        <h3 class="text-xs font-bold text-slate-900 uppercase tracking-wider mb-2">Storage & Performance</h3>
        <div class="flex justify-between py-1.5 border-b border-slate-100">
            <span class="text-slate-500">Cache Driver:</span>
            <span class="font-bold text-slate-900">{{ config('cache.default') }}</span>
        </div>
        <div class="flex justify-between py-1.5 border-b border-slate-100">
            <span class="text-slate-500">Session Driver:</span>
            <span class="font-bold text-slate-900">{{ config('session.driver') }}</span>
        </div>
        <div class="flex justify-between py-1.5 border-b border-slate-100">
            <span class="text-slate-500">App Timezone:</span>
            <span class="font-bold text-slate-900">{{ config('app.timezone') }}</span>
        </div>
    </div>

</div>
@endsection
