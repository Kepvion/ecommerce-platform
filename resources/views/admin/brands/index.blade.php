@extends('layouts.admin')

@section('title', 'Brands')
@section('page-title', 'Brand Partners & Manufacturers')

@section('actions')
    <a href="{{ route('admin.brands.create') }}" class="inline-flex items-center px-3 py-1.5 text-xs font-semibold rounded-lg bg-emerald-600 text-white hover:bg-emerald-700 transition shadow-sm">
        <i class="fa-solid fa-plus mr-1.5"></i> Add Brand
    </a>
@endsection

@section('content')
<div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-left text-xs text-slate-600">
            <thead class="bg-slate-50 text-[11px] font-bold text-slate-400 uppercase tracking-wider border-b border-slate-200">
                <tr>
                    <th class="px-5 py-3.5">Brand</th>
                    <th class="px-4 py-3.5">Official Website</th>
                    <th class="px-4 py-3.5">Products Linked</th>
                    <th class="px-4 py-3.5">Featured</th>
                    <th class="px-4 py-3.5">Status</th>
                    <th class="px-5 py-3.5 text-right">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse($brands as $brand)
                    <tr class="hover:bg-slate-50 transition">
                        <td class="px-5 py-3.5">
                            <div class="flex items-center space-x-3">
                                <div class="w-10 h-10 rounded-xl bg-slate-100 border border-slate-200 flex items-center justify-center font-bold text-xs overflow-hidden flex-shrink-0">
                                    @if($brand->logo)
                                        <img src="{{ asset('storage/' . $brand->logo) }}" class="w-full h-full object-contain p-1">
                                    @else
                                        {{ strtoupper(substr($brand->name, 0, 2)) }}
                                    @endif
                                </div>
                                <div>
                                    <span class="font-bold text-slate-900 block">{{ $brand->name }}</span>
                                    <span class="text-[10px] text-slate-400 font-mono">/brand/{{ $brand->slug }}</span>
                                </div>
                            </div>
                        </td>
                        <td class="px-4 py-3.5">
                            @if($brand->website)
                                <a href="{{ $brand->website }}" target="_blank" class="text-emerald-600 hover:underline flex items-center font-mono text-[11px]">
                                    <i class="fa-solid fa-arrow-up-right-from-square mr-1 text-[9px]"></i> {{ Str::limit($brand->website, 30) }}
                                </a>
                            @else
                                <span class="text-slate-400">—</span>
                            @endif
                        </td>
                        <td class="px-4 py-3.5">
                            <span class="px-2.5 py-0.5 rounded-lg bg-blue-50 text-blue-700 font-bold text-[11px]">
                                {{ $brand->products_count }} items
                            </span>
                        </td>
                        <td class="px-4 py-3.5">
                            <span class="px-2 py-0.5 rounded-full text-[10px] font-bold uppercase {{ $brand->is_featured ? 'bg-amber-100 text-amber-800' : 'bg-slate-100 text-slate-400' }}">
                                {{ $brand->is_featured ? 'Yes' : 'No' }}
                            </span>
                        </td>
                        <td class="px-4 py-3.5">
                            <span class="px-2 py-0.5 rounded-full text-[10px] font-bold uppercase {{ $brand->is_active ? 'bg-emerald-100 text-emerald-700' : 'bg-slate-100 text-slate-400' }}">
                                {{ $brand->is_active ? 'Active' : 'Disabled' }}
                            </span>
                        </td>
                        <td class="px-5 py-3.5 text-right space-x-2">
                            <a href="{{ route('admin.brands.edit', $brand->id) }}" class="p-1.5 text-slate-500 hover:text-emerald-600 font-bold">
                                <i class="fa-solid fa-pen-to-square"></i>
                            </a>
                            <form action="{{ route('admin.brands.destroy', $brand->id) }}" method="POST" class="inline" onsubmit="return confirm('Delete this brand?');">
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
                        <td colspan="6" class="px-5 py-8 text-center text-slate-400">No brands registered. Click "Add Brand" to create one.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
