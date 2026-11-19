@extends('layouts.admin')

@section('title', 'Bulk Product CSV Import')
@section('page-title', 'Bulk Product CSV Importer')

@section('content')
<div class="max-w-2xl bg-white rounded-2xl p-6 border border-slate-200/80 shadow-sm space-y-6">
    <div>
        <h3 class="text-xs font-bold text-slate-900 uppercase tracking-wider mb-1">Upload Product Inventory CSV</h3>
        <p class="text-xs text-slate-500">Supported columns: <span class="font-mono text-emerald-700 font-bold">name, sku, price, stock, description</span>.</p>
    </div>

    <form action="{{ route('admin.bulk_product_import.process') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
        @csrf

        <div class="border-2 border-dashed border-slate-300 rounded-2xl p-6 text-center hover:border-emerald-500 transition">
            <i class="fa-solid fa-boxes-stacked text-3xl text-slate-400 mb-2 block"></i>
            <label class="block text-xs font-bold text-slate-700 mb-1 cursor-pointer">
                Select Catalog CSV File
                <input type="file" name="file" accept=".csv,.txt" required class="block w-full text-xs text-slate-400 mt-2 mx-auto max-w-xs">
            </label>
        </div>

        <button type="submit" class="px-5 py-2.5 bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-xs rounded-xl shadow transition">
            Import Products
        </button>
    </form>
</div>
@endsection
