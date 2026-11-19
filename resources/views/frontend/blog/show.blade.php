@extends('layouts.app')

@section('title', $post->meta_title ?: $post->title)
@section('meta_description', $post->meta_description ?: $post->excerpt)

@section('content')
<div class="max-w-4xl mx-auto px-4 py-12 space-y-8">
    <article class="bg-white p-8 sm:p-12 rounded-3xl border border-slate-200/80 shadow-sm space-y-6">
        <a href="{{ route('blog.index') }}" class="text-xs font-semibold text-primary-600 hover:underline">&larr; Back to all articles</a>
        
        <div class="space-y-2">
            <span class="text-xs font-bold text-slate-400 uppercase tracking-wider">{{ $post->published_at ? $post->published_at->format('F d, Y') : '' }}</span>
            <h1 class="text-3xl sm:text-4xl font-black text-slate-900 tracking-tight leading-snug">{{ $post->title }}</h1>
        </div>

        <div class="h-80 sm:h-96 rounded-2xl overflow-hidden bg-slate-100">
            <img src="{{ $post->image_url }}" alt="{{ $post->title }}" class="w-full h-full object-cover" />
        </div>

        <div class="prose max-w-none text-sm text-slate-700 leading-relaxed space-y-4">
            {!! nl2br(e($post->content)) !!}
        </div>
    </article>
</div>
@endsection
