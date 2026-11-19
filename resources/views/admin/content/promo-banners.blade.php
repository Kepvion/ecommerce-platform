@extends('layouts.admin')

@section('title', 'Promotional Banners')
@section('page-title', 'Grid Promotional Banners')

@section('content')
<div class="space-y-6">

    <!-- Upload Promo Banner -->
    <div class="bg-white rounded-2xl p-6 border border-slate-200/80 shadow-sm">
        <h3 class="text-xs font-bold text-slate-900 uppercase tracking-wider mb-4">Add Grid Promo Banner</h3>
        <form action="{{ route('admin.banners.store') }}" method="POST" enctype="multipart/form-data" class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-4 text-xs">
            @csrf
            <input type="hidden" name="position" value="promo_banner">

            <div>
                <label class="block font-bold text-slate-700 uppercase tracking-wider text-[11px] mb-1">Title *</label>
                <input type="text" name="title" required placeholder="e.g. Audio Gear"
                       class="w-full px-3 py-2 rounded-xl border border-slate-300 focus:ring-2 focus:ring-emerald-500 focus:outline-none">
            </div>

            <div>
                <label class="block font-bold text-slate-700 uppercase tracking-wider text-[11px] mb-1">Subtext</label>
                <input type="text" name="subtitle" placeholder="Min 30% Off"
                       class="w-full px-3 py-2 rounded-xl border border-slate-300 focus:ring-2 focus:ring-emerald-500 focus:outline-none">
            </div>

            <div>
                <label class="block font-bold text-slate-700 uppercase tracking-wider text-[11px] mb-1">Target Link</label>
                <input type="text" name="link_url" placeholder="/shop"
                       class="w-full px-3 py-2 rounded-xl border border-slate-300 focus:ring-2 focus:ring-emerald-500 focus:outline-none">
            </div>

            <div>
                <label class="block font-bold text-slate-700 uppercase tracking-wider text-[11px] mb-1">Banner Image *</label>
                <input type="file" name="image" required accept="image/*"
                       class="w-full text-xs text-slate-500 file:mr-2 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-emerald-50 file:text-emerald-700 hover:file:bg-emerald-100">
            </div>

            <div class="md:col-span-4 pt-2 flex justify-end">
                <button type="submit" class="px-5 py-2.5 bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-xs rounded-xl shadow transition">
                    Upload Banner
                </button>
            </div>
        </form>
    </div>

    <!-- Promo Grid -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        @forelse($banners as $banner)
            <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-hidden flex flex-col justify-between">
                <div class="relative aspect-[4/3] bg-slate-900">
                    <img src="{{ asset('storage/' . $banner->image_path) }}" class="w-full h-full object-cover">
                    <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-black/20 to-transparent flex items-end p-4">
                        <div>
                            <h4 class="font-bold text-white text-sm">{{ $banner->title }}</h4>
                            <p class="text-xs text-slate-300">{{ $banner->subtitle }}</p>
                        </div>
                    </div>
                </div>
                <div class="p-3.5 flex items-center justify-between border-t border-slate-100 text-xs">
                    <span class="text-slate-400 font-mono text-[10px] truncate max-w-[150px]">{{ $banner->link_url }}</span>
                    <form action="{{ route('admin.banners.destroy', $banner->id) }}" method="POST" onsubmit="return confirm('Delete promo banner?');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="text-rose-600 hover:text-rose-800 font-bold text-xs">
                            <i class="fa-solid fa-trash-can mr-1"></i> Remove
                        </button>
                    </form>
                </div>
            </div>
        @empty
            <div class="md:col-span-3 bg-white rounded-2xl p-8 text-center text-slate-400 border border-slate-200/80 text-xs">
                No promo banners configured yet.
            </div>
        @endforelse
    </div>

</div>
@endsection
