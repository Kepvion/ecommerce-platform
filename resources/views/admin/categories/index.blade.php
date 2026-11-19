@extends('layouts.admin')

@section('title', 'Categories')
@section('page-title', 'Product Categories Hierarchy')

@section('actions')
    <a href="{{ route('admin.categories.create') }}" class="inline-flex items-center px-3 py-1.5 text-xs font-semibold rounded-lg bg-emerald-600 text-white hover:bg-emerald-700 transition shadow-sm">
        <i class="fa-solid fa-plus mr-1.5"></i> Add Category
    </a>
@endsection

@section('content')
<div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-left text-xs text-slate-600">
            <thead class="bg-slate-50 text-[11px] font-bold text-slate-400 uppercase tracking-wider border-b border-slate-200">
                <tr>
                    <th class="px-5 py-3.5">Category Name</th>
                    <th class="px-4 py-3.5">Parent Category</th>
                    <th class="px-4 py-3.5">Products Linked</th>
                    <th class="px-4 py-3.5">Sort Order</th>
                    <th class="px-4 py-3.5">Status</th>
                    <th class="px-5 py-3.5 text-right">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse($categories as $category)
                    <tr class="hover:bg-slate-50 transition">
                        <td class="px-5 py-3.5">
                            <div class="flex items-center space-x-3">
                                <div class="w-9 h-9 rounded-xl bg-slate-100 border border-slate-200 flex items-center justify-center text-slate-600 font-bold overflow-hidden flex-shrink-0">
                                    @if($category->image)
                                        <img src="{{ asset('storage/' . $category->image) }}" class="w-full h-full object-cover">
                                    @else
                                        <i class="{{ $category->icon ?: 'fa-solid fa-folder' }} text-xs text-slate-400"></i>
                                    @endif
                                </div>
                                <div>
                                    <span class="font-bold text-slate-900 block">{{ $category->name }}</span>
                                    <span class="text-[10px] text-slate-400 font-mono">/{{ $category->slug }}</span>
                                </div>
                            </div>
                        </td>
                        <td class="px-4 py-3.5 font-medium text-slate-600">
                            {{ $category->parent ? $category->parent->name : '— Root —' }}
                        </td>
                        <td class="px-4 py-3.5">
                            <span class="px-2 py-0.5 rounded-lg bg-blue-50 text-blue-700 font-bold text-[11px]">
                                {{ $category->products_count }} items
                            </span>
                        </td>
                        <td class="px-4 py-3.5 font-mono text-slate-500">{{ $category->sort_order }}</td>
                        <td class="px-4 py-3.5">
                            <span class="px-2 py-0.5 rounded-full text-[10px] font-bold uppercase {{ $category->is_active ? 'bg-emerald-100 text-emerald-700' : 'bg-slate-100 text-slate-500' }}">
                                {{ $category->is_active ? 'Active' : 'Disabled' }}
                            </span>
                        </td>
                        <td class="px-5 py-3.5 text-right space-x-2">
                            <a href="{{ route('admin.categories.edit', $category->id) }}" class="p-1.5 text-slate-500 hover:text-emerald-600 font-bold">
                                <i class="fa-solid fa-pen-to-square"></i>
                            </a>
                            <form action="{{ route('admin.categories.destroy', $category->id) }}" method="POST" class="inline" onsubmit="return confirm('Delete this category?');">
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
                        <td colspan="6" class="px-5 py-8 text-center text-slate-400">No categories found. Click "Add Category" to create one.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
