@extends('layouts.admin')

@section('title', 'Hero Banners')
@section('page-title', 'Homepage Hero Slider Banners')

@section('content')
<div class="space-y-6">

    <!-- Upload Banner Form -->
    <div class="bg-white rounded-2xl p-6 border border-slate-200/80 shadow-sm">
        <h3 class="text-xs font-bold text-slate-900 uppercase tracking-wider mb-4">Add New Hero Slide</h3>
        <form action="{{ route('admin.banners.store') }}" method="POST" enctype="multipart/form-data" class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-4 text-xs">
            @csrf
            <input type="hidden" name="position" value="hero_slider">

            <div>
                <label class="block font-bold text-slate-700 uppercase tracking-wider text-[11px] mb-1">Title *</label>
                <input type="text" name="title" required placeholder="e.g. Summer Mega Sale"
                       class="w-full px-3 py-2 rounded-xl border border-slate-300 focus:ring-2 focus:ring-emerald-500 focus:outline-none">
            </div>

            <div>
                <label class="block font-bold text-slate-700 uppercase tracking-wider text-[11px] mb-1">Subtitle / Callout</label>
                <input type="text" name="subtitle" placeholder="Up to 50% off select items"
                       class="w-full px-3 py-2 rounded-xl border border-slate-300 focus:ring-2 focus:ring-emerald-500 focus:outline-none">
            </div>

            <div>
                <label class="block font-bold text-slate-700 uppercase tracking-wider text-[11px] mb-1">Link URL</label>
                <input type="text" name="link_url" placeholder="/shop?category=electronics"
                       class="w-full px-3 py-2 rounded-xl border border-slate-300 focus:ring-2 focus:ring-emerald-500 focus:outline-none">
            </div>

            <div>
                <label class="block font-bold text-slate-700 uppercase tracking-wider text-[11px] mb-1">Banner Image (1920x600) *</label>
                <input type="file" name="image" required accept="image/*"
                       class="w-full text-xs text-slate-500 file:mr-2 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-emerald-50 file:text-emerald-700 hover:file:bg-emerald-100">
            </div>

            <div class="md:col-span-4 pt-2 flex justify-end">
                <button type="submit" class="px-5 py-2.5 bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-xs rounded-xl shadow transition">
                    Upload & Add to Slider
                </button>
            </div>
        </form>
    </div>

    <!-- Existing Banners List -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        @forelse($banners as $banner)
            <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-hidden flex flex-col justify-between">
                <div class="relative aspect-[16/7] bg-slate-900">
                    <img src="{{ asset('storage/' . $banner->image_path) }}" class="w-full h-full object-cover">
                    <div class="absolute inset-0 bg-gradient-to-t from-black/70 via-transparent to-transparent flex items-end p-4">
                        <div>
                            <h4 class="font-bold text-white text-sm">{{ $banner->title }}</h4>
                            <p class="text-xs text-slate-300">{{ $banner->subtitle }}</p>
                        </div>
                    </div>
                </div>
                <div class="p-4 flex items-center justify-between border-t border-slate-100 text-xs">
                    <span class="text-slate-400 font-mono text-[10px]">{{ $banner->link_url ?: 'No link attached' }}</span>
                    <form action="{{ route('admin.banners.destroy', $banner->id) }}" method="POST" onsubmit="return confirm('Delete banner?');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="text-rose-600 hover:text-rose-800 font-bold">
                            <i class="fa-solid fa-trash-can mr-1"></i> Delete
                        </button>
                    </form>
                </div>
            </div>
        @empty
            <div class="md:col-span-2 bg-white rounded-2xl p-8 text-center text-slate-400 border border-slate-200/80 text-xs">
                No hero banners configured yet. Use the upload box above to add your first banner.
            </div>
        @endforelse
    </div>

</div>
@endsection
