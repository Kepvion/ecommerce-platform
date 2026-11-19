@extends('layouts.admin')

@section('title', 'Blog Articles')
@section('page-title', 'Blog & Editorial Articles')

@section('actions')
    <a href="{{ route('admin.blog.create') }}" class="inline-flex items-center px-3 py-1.5 text-xs font-semibold rounded-lg bg-emerald-600 text-white hover:bg-emerald-700 transition shadow-sm">
        <i class="fa-solid fa-plus mr-1.5"></i> Write Article
    </a>
@endsection

@section('content')
<div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-left text-xs text-slate-600">
            <thead class="bg-slate-50 text-[11px] font-bold text-slate-400 uppercase tracking-wider border-b border-slate-200">
                <tr>
                    <th class="px-5 py-3.5">Article Title</th>
                    <th class="px-4 py-3.5">Author</th>
                    <th class="px-4 py-3.5">Published Date</th>
                    <th class="px-4 py-3.5">Status</th>
                    <th class="px-5 py-3.5 text-right">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse($posts as $post)
                    <tr class="hover:bg-slate-50 transition">
                        <td class="px-5 py-3.5">
                            <div class="font-bold text-slate-900 text-xs">{{ $post->title }}</div>
                            <div class="text-[10px] text-slate-400 font-mono">/blog/{{ $post->slug }}</div>
                        </td>
                        <td class="px-4 py-3.5 font-medium text-slate-700">
                            {{ $post->author ? $post->author->name : 'Staff' }}
                        </td>
                        <td class="px-4 py-3.5 text-slate-500">
                            {{ $post->published_at ? $post->published_at->format('M d, Y') : 'Draft' }}
                        </td>
                        <td class="px-4 py-3.5">
                            <span class="px-2 py-0.5 rounded-full text-[10px] font-bold uppercase {{ $post->is_published ? 'bg-emerald-100 text-emerald-700' : 'bg-slate-100 text-slate-400' }}">
                                {{ $post->is_published ? 'Published' : 'Draft' }}
                            </span>
                        </td>
                        <td class="px-5 py-3.5 text-right space-x-2">
                            <a href="{{ route('admin.blog.edit', $post->id) }}" class="p-1.5 text-slate-500 hover:text-emerald-600 font-bold">
                                <i class="fa-solid fa-pen-to-square"></i>
                            </a>
                            <form action="{{ route('admin.blog.destroy', $post->id) }}" method="POST" class="inline" onsubmit="return confirm('Delete article?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="p-1.5 text-slate-400 hover:text-rose-600">
                                    <i class="fa-solid fa-trash-can"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="px-5 py-8 text-center text-slate-400">No blog posts published yet.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
