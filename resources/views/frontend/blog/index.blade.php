@extends('layouts.app')

@section('title', 'Blog & Articles')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10 space-y-8">
    <div class="text-center max-w-xl mx-auto">
        <h1 class="text-3xl font-black text-slate-900 tracking-tight">Our Blog & Buying Guides</h1>
        <p class="text-sm text-slate-500 mt-2">Latest trends, product reviews, tech updates, and lifestyle tips.</p>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-8">
        @foreach($posts as $post)
            <article class="bg-white rounded-3xl overflow-hidden border border-slate-200/80 shadow-sm hover:shadow-lg transition flex flex-col justify-between group">
                <div class="h-52 overflow-hidden bg-slate-100">
                    <img src="{{ $post->image_url }}" alt="{{ $post->title }}" class="w-full h-full object-cover group-hover:scale-105 transition duration-500" />
                </div>
                <div class="p-6 flex-1 flex flex-col justify-between">
                    <div>
                        <span class="text-[11px] font-bold text-primary-600 uppercase tracking-wider">{{ $post->published_at ? $post->published_at->format('M d, Y') : '' }}</span>
                        <h2 class="text-base font-bold text-slate-900 mt-1 leading-snug group-hover:text-primary-600 transition">
                            <a href="{{ route('blog.show', $post->slug) }}">{{ $post->title }}</a>
                        </h2>
                        <p class="text-xs text-slate-500 mt-2 line-clamp-3 leading-relaxed">{{ $post->excerpt }}</p>
                    </div>
                    <div class="pt-4 mt-4 border-t border-slate-100 flex items-center justify-between text-xs font-bold text-primary-600">
                        <span>Read Full Story</span>
                        <i class="fa-solid fa-arrow-right text-[10px] group-hover:translate-x-1 transition-transform"></i>
                    </div>
                </div>
            </article>
        @endforeach
    </div>

    <div class="pt-6">
        {{ $posts->links() }}
    </div>
</div>
@endsection
