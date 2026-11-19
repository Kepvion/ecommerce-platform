@extends('layouts.app')

@section('title', $page->meta_title ?? ($page->title ?? $defaultTitle))

@section('content')
<div class="max-w-4xl mx-auto px-4 py-12">
    <div class="bg-white p-8 sm:p-12 rounded-3xl border border-slate-200/80 shadow-sm space-y-6">
        <h1 class="text-3xl font-black text-slate-900 tracking-tight pb-4 border-b border-slate-100">
            {{ $page->title ?? $defaultTitle }}
        </h1>
        <div class="prose max-w-none text-sm text-slate-600 leading-relaxed space-y-4">
            {!! nl2br(e($page->content ?? 'Content is currently being updated by our administration team.')) !!}
        </div>
    </div>
</div>
@endsection
