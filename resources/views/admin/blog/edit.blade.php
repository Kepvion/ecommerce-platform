@extends('layouts.admin')

@section('title', 'Edit Article #' . $post->id)
@section('page-title', 'Edit Article: ' . $post->title)

@section('actions')
    <a href="{{ route('admin.blog.index') }}" class="inline-flex items-center px-3 py-1.5 text-xs font-semibold rounded-lg bg-white border border-slate-300 text-slate-700 hover:bg-slate-50 transition">
        &larr; Cancel
    </a>
@endsection

@section('content')
<div class="max-w-3xl bg-white rounded-2xl p-6 border border-slate-200/80 shadow-sm">
    <form action="{{ route('admin.blog.update', $post->id) }}" method="POST" enctype="multipart/form-data" class="space-y-4">
        @csrf
        @method('PUT')

        <div>
            <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Article Title *</label>
            <input type="text" name="title" value="{{ old('title', $post->title) }}" required
                   class="w-full px-3 py-2 text-xs rounded-xl border border-slate-300 focus:ring-2 focus:ring-emerald-500 focus:outline-none">
        </div>

        <div>
            <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Excerpt</label>
            <textarea name="excerpt" rows="2" class="w-full px-3 py-2 text-xs rounded-xl border border-slate-300 focus:ring-2 focus:ring-emerald-500 focus:outline-none">{{ old('excerpt', $post->excerpt) }}</textarea>
        </div>

        <div>
            <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Content Body *</label>
            <textarea name="content" rows="10" required class="w-full px-3 py-2 text-xs rounded-xl border border-slate-300 focus:ring-2 focus:ring-emerald-500 focus:outline-none">{{ old('content', $post->content) }}</textarea>
        </div>

        <div>
            <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Update Cover Image</label>
            <input type="file" name="image" accept="image/*"
                   class="w-full text-xs text-slate-500 file:mr-4 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-semibold file:bg-emerald-50 file:text-emerald-700 hover:file:bg-emerald-100">
        </div>

        <label class="flex items-center space-x-2 text-xs text-slate-700 font-semibold cursor-pointer pt-2">
            <input type="checkbox" name="is_published" value="1" {{ $post->is_published ? 'checked' : '' }} class="w-4 h-4 text-emerald-600 rounded border-slate-300 focus:ring-emerald-500">
            <span>Published</span>
        </label>

        <div class="pt-4 border-t border-slate-100">
            <button type="submit" class="px-5 py-2.5 bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-xs rounded-xl shadow transition">
                Save Article Changes
            </button>
        </div>
    </form>
</div>
@endsection
