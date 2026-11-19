@extends('layouts.admin')

@section('title', 'Edit Brand #' . $brand->id)
@section('page-title', 'Edit Brand: ' . $brand->name)

@section('actions')
    <a href="{{ route('admin.brands.index') }}" class="inline-flex items-center px-3 py-1.5 text-xs font-semibold rounded-lg bg-white border border-slate-300 text-slate-700 hover:bg-slate-50 transition">
        &larr; Cancel
    </a>
@endsection

@section('content')
<div class="max-w-2xl bg-white rounded-2xl p-6 border border-slate-200/80 shadow-sm">
    <form action="{{ route('admin.brands.update', $brand->id) }}" method="POST" enctype="multipart/form-data" class="space-y-4">
        @csrf
        @method('PUT')

        <div>
            <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Brand Name *</label>
            <input type="text" name="name" value="{{ old('name', $brand->name) }}" required
                   class="w-full px-3 py-2 text-xs rounded-xl border border-slate-300 focus:ring-2 focus:ring-emerald-500 focus:outline-none">
        </div>

        <div>
            <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Website Link</label>
            <input type="url" name="website" value="{{ old('website', $brand->website) }}"
                   class="w-full px-3 py-2 text-xs rounded-xl border border-slate-300 focus:ring-2 focus:ring-emerald-500 focus:outline-none">
        </div>

        <div>
            <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Update Logo</label>
            <input type="file" name="logo" accept="image/*"
                   class="w-full text-xs text-slate-500 file:mr-4 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-semibold file:bg-emerald-50 file:text-emerald-700 hover:file:bg-emerald-100">
        </div>

        <div class="flex items-center space-x-6 pt-2">
            <label class="flex items-center space-x-2 text-xs text-slate-700 font-semibold cursor-pointer">
                <input type="checkbox" name="is_active" value="1" {{ old('is_active', $brand->is_active) ? 'checked' : '' }} class="w-4 h-4 text-emerald-600 rounded border-slate-300 focus:ring-emerald-500">
                <span>Active</span>
            </label>
            <label class="flex items-center space-x-2 text-xs text-slate-700 font-semibold cursor-pointer">
                <input type="checkbox" name="is_featured" value="1" {{ old('is_featured', $brand->is_featured) ? 'checked' : '' }} class="w-4 h-4 text-emerald-600 rounded border-slate-300 focus:ring-emerald-500">
                <span>Featured Brand</span>
            </label>
        </div>

        <div class="pt-4 border-t border-slate-100">
            <button type="submit" class="px-5 py-2.5 bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-xs rounded-xl shadow transition">
                Save Brand Changes
            </button>
        </div>
    </form>
</div>
@endsection
