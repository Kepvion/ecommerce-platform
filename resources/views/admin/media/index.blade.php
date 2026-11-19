@extends('layouts.admin')

@section('title', 'Media Assets Library')
@section('page-title', 'Media Library & WebP Asset Optimizer')

@section('content')
<div class="space-y-6">

    <!-- Upload Zone -->
    <div class="bg-white rounded-2xl p-6 border border-slate-200/80 shadow-sm">
        <h3 class="text-xs font-bold text-slate-900 uppercase tracking-wider mb-3">Upload Images to Media Cloud</h3>
        <form action="{{ route('admin.media.upload') }}" method="POST" enctype="multipart/form-data" class="flex flex-col sm:flex-row items-center gap-4 text-xs">
            @csrf
            <input type="file" name="files[]" multiple accept="image/*" required
                   class="flex-1 text-xs text-slate-500 file:mr-4 file:py-2.5 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-semibold file:bg-emerald-50 file:text-emerald-700 hover:file:bg-emerald-100 border border-slate-200 rounded-xl p-2 w-full">
            <button type="submit" class="px-5 py-2.5 bg-emerald-600 hover:bg-emerald-700 text-white font-bold rounded-xl shadow transition flex-shrink-0">
                <i class="fa-solid fa-upload mr-1.5"></i> Upload Files
            </button>
        </form>
    </div>

    <!-- Media Grid -->
    <div class="bg-white rounded-2xl p-6 border border-slate-200/80 shadow-sm">
        <h3 class="text-xs font-bold text-slate-900 uppercase tracking-wider mb-4">Stored Media Assets ({{ $mediaFiles->total() }})</h3>
        
        <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-6 gap-4">
            @forelse($mediaFiles as $media)
                <div class="group relative rounded-xl overflow-hidden border border-slate-200 aspect-square bg-slate-50">
                    <img src="{{ asset('storage/' . $media->file_path) }}" class="w-full h-full object-cover">
                    <div class="absolute inset-0 bg-slate-950/70 opacity-0 group-hover:opacity-100 transition-opacity flex flex-col justify-between p-2">
                        <div class="text-[9px] text-white font-mono truncate">{{ $media->file_name }}</div>
                        <div class="flex justify-end">
                            <form action="{{ route('admin.media.destroy', $media->id) }}" method="POST" onsubmit="return confirm('Delete media file?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="w-6 h-6 rounded bg-rose-600 text-white flex items-center justify-center text-xs hover:bg-rose-700">
                                    <i class="fa-solid fa-trash-can"></i>
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-span-full py-12 text-center text-slate-400 text-xs">
                    <i class="fa-regular fa-images text-3xl mb-2 text-slate-300 block"></i>
                    No media files uploaded yet.
                </div>
            @endforelse
        </div>

        @if($mediaFiles->hasPages())
            <div class="mt-6 pt-4 border-t border-slate-200">
                {{ $mediaFiles->links() }}
            </div>
        @endif
    </div>

</div>
@endsection
