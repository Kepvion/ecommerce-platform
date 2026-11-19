@extends('layouts.admin')

@section('title', 'Static Content Pages')
@section('page-title', 'Site Information & Legal Pages')

@section('content')
<div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-left text-xs text-slate-600">
            <thead class="bg-slate-50 text-[11px] font-bold text-slate-400 uppercase tracking-wider border-b border-slate-200">
                <tr>
                    <th class="px-5 py-3.5">Page Name</th>
                    <th class="px-4 py-3.5">URL Slug</th>
                    <th class="px-4 py-3.5">Status</th>
                    <th class="px-5 py-3.5 text-right">Edit Content</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @foreach($pages as $page)
                    <tr class="hover:bg-slate-50 transition">
                        <td class="px-5 py-3.5 font-bold text-slate-900">
                            {{ $page->title }}
                        </td>
                        <td class="px-4 py-3.5 font-mono text-slate-500">
                            /page/{{ $page->slug }}
                        </td>
                        <td class="px-4 py-3.5">
                            <span class="px-2 py-0.5 rounded-full text-[10px] font-bold uppercase {{ $page->is_active ? 'bg-emerald-100 text-emerald-700' : 'bg-slate-100 text-slate-400' }}">
                                {{ $page->is_active ? 'Live' : 'Hidden' }}
                            </span>
                        </td>
                        <td class="px-5 py-3.5 text-right">
                            <a href="{{ route('admin.static_pages.edit', $page->id) }}" class="text-xs font-bold text-emerald-600 hover:text-emerald-800">
                                Edit Page Body &rarr;
                            </a>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
