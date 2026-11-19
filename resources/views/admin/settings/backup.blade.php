@extends('layouts.admin')

@section('title', 'Database Backups')
@section('page-title', 'System Database Backup & Restore')

@section('actions')
    <form action="{{ route('admin.settings.backup.generate') }}" method="POST">
        @csrf
        <button type="submit" class="inline-flex items-center px-4 py-2 text-xs font-bold rounded-xl bg-emerald-600 text-white hover:bg-emerald-700 shadow-sm transition">
            <i class="fa-solid fa-cloud-arrow-down mr-1.5"></i> Create Instant Database Backup (.sql)
        </button>
    </form>
@endsection

@section('content')
<div class="space-y-6">

    <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-hidden">
        <div class="p-5 border-b border-slate-200">
            <h3 class="text-xs font-bold text-slate-900 uppercase tracking-wider">Stored Database Snapshots</h3>
            <p class="text-xs text-slate-500">Self-contained SQL dumps containing all tables, schema definitions, and rows.</p>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs text-slate-600">
                <thead class="bg-slate-50 text-[11px] font-bold text-slate-400 uppercase tracking-wider border-b border-slate-200">
                    <tr>
                        <th class="px-5 py-3.5">Backup Filename</th>
                        <th class="px-4 py-3.5">File Size</th>
                        <th class="px-4 py-3.5">Created At</th>
                        <th class="px-5 py-3.5 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($backups as $b)
                        <tr class="hover:bg-slate-50 transition">
                            <td class="px-5 py-3.5 font-mono font-bold text-slate-900">
                                <i class="fa-solid fa-database mr-2 text-emerald-600"></i>
                                {{ $b['filename'] }}
                            </td>
                            <td class="px-4 py-3.5 font-mono text-slate-600">{{ $b['size'] }}</td>
                            <td class="px-4 py-3.5 text-slate-500">{{ $b['created_at'] }}</td>
                            <td class="px-5 py-3.5 text-right space-x-2">
                                <a href="{{ route('admin.settings.backup.download', $b['filename']) }}" class="px-3 py-1 bg-emerald-50 text-emerald-700 hover:bg-emerald-100 rounded-lg font-bold text-[11px] transition">
                                    <i class="fa-solid fa-download mr-1"></i> Download
                                </a>
                                <form action="{{ route('admin.settings.backup.delete', $b['filename']) }}" method="POST" class="inline" onsubmit="return confirm('Delete backup file?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="p-1 text-slate-400 hover:text-rose-600">
                                        <i class="fa-solid fa-trash-can"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="px-5 py-8 text-center text-slate-400">
                                No database backups generated yet. Click "Create Instant Database Backup" to generate one.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>
@endsection
