@extends('layouts.admin')

@section('title', 'Edit ' . $page->title)
@section('page-title', 'Edit Page: ' . $page->title)

@section('actions')
    <a href="{{ route('admin.static_pages.index') }}" class="inline-flex items-center px-3 py-1.5 text-xs font-semibold rounded-lg bg-white border border-slate-300 text-slate-700 hover:bg-slate-50 transition">
        &larr; Back
    </a>
@endsection

@section('content')
<div class="max-w-3xl bg-white rounded-2xl p-6 border border-slate-200/80 shadow-sm">
    <form action="{{ route('admin.static_pages.update', $page->id) }}" method="POST" class="space-y-4">
        @csrf
        @method('PUT')

        <div>
            <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Page Title *</label>
            <input type="text" name="title" value="{{ old('title', $page->title) }}" required
                   class="w-full px-3 py-2 text-xs rounded-xl border border-slate-300 focus:ring-2 focus:ring-emerald-500 focus:outline-none">
        </div>

        <div>
            <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Page Body Content (HTML / Text) *</label>
            <textarea name="content" rows="12" required class="w-full px-3 py-2 text-xs rounded-xl border border-slate-300 focus:ring-2 focus:ring-emerald-500 focus:outline-none font-mono">{{ old('content', $page->content) }}</textarea>
        </div>

        <label class="flex items-center space-x-2 text-xs text-slate-700 font-semibold cursor-pointer pt-2">
            <input type="checkbox" name="is_active" value="1" {{ $page->is_active ? 'checked' : '' }} class="w-4 h-4 text-emerald-600 rounded border-slate-300 focus:ring-emerald-500">
            <span>Page is Active & Accessible</span>
        </label>

        <div class="pt-4 border-t border-slate-100">
            <button type="submit" class="px-5 py-2.5 bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-xs rounded-xl shadow transition">
                Save Page
            </button>
        </div>
    </form>
</div>
@endsection
