@extends('layouts.admin')

@section('title', 'Customer CSV Import')
@section('page-title', 'Bulk Customer Import')

@section('content')
<div class="max-w-2xl bg-white rounded-2xl p-6 border border-slate-200/80 shadow-sm space-y-6">
    <div>
        <h3 class="text-xs font-bold text-slate-900 uppercase tracking-wider mb-1">Import Customers via CSV</h3>
        <p class="text-xs text-slate-500">Upload a CSV file containing columns: <span class="font-mono text-emerald-700 font-bold">name, email, phone</span>.</p>
    </div>

    <form action="{{ route('admin.customer_import.process') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
        @csrf

        <div class="border-2 border-dashed border-slate-300 rounded-2xl p-6 text-center hover:border-emerald-500 transition">
            <i class="fa-solid fa-users text-3xl text-slate-400 mb-2 block"></i>
            <label class="block text-xs font-bold text-slate-700 mb-1 cursor-pointer">
                Choose CSV File
                <input type="file" name="file" accept=".csv,.txt" required class="block w-full text-xs text-slate-400 mt-2 mx-auto max-w-xs">
            </label>
        </div>

        <div class="p-3 bg-amber-50 rounded-xl border border-amber-200 text-amber-800 text-xs">
            <i class="fa-solid fa-triangle-exclamation mr-1 text-amber-600"></i>
            Imported customers will be initialized with temporary default password <span class="font-mono font-bold">Customer@12345</span>.
        </div>

        <button type="submit" class="px-5 py-2.5 bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-xs rounded-xl shadow transition">
            Process Customer Import
        </button>
    </form>
</div>
@endsection
