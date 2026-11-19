@extends('layouts.admin')

@section('title', 'Customer Reviews')
@section('page-title', 'Product Reviews & Ratings Moderation')

@section('content')
<div class="space-y-5">

    <!-- Reviews Table -->
    <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs text-slate-600">
                <thead class="bg-slate-50 text-[11px] font-bold text-slate-400 uppercase tracking-wider border-b border-slate-200">
                    <tr>
                        <th class="px-5 py-3.5">Product</th>
                        <th class="px-4 py-3.5">Reviewer</th>
                        <th class="px-4 py-3.5">Rating</th>
                        <th class="px-5 py-3.5">Comment / Feedback</th>
                        <th class="px-4 py-3.5">Status</th>
                        <th class="px-5 py-3.5 text-right">Moderation</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($reviews as $rev)
                        <tr class="hover:bg-slate-50 transition">
                            <td class="px-5 py-3.5">
                                <span class="font-bold text-slate-900 block truncate max-w-[200px]">{{ $rev->product ? $rev->product->name : 'Unknown Product' }}</span>
                            </td>
                            <td class="px-4 py-3.5">
                                <span class="font-semibold text-slate-800">{{ $rev->user ? $rev->user->name : 'Anonymous' }}</span>
                            </td>
                            <td class="px-4 py-3.5">
                                <div class="flex text-amber-400 text-xs">
                                    @for($i = 1; $i <= 5; $i++)
                                        <i class="fa-solid fa-star {{ $i <= $rev->rating ? '' : 'text-slate-200' }}"></i>
                                    @endfor
                                </div>
                            </td>
                            <td class="px-5 py-3.5">
                                <p class="text-slate-700 italic max-w-md line-clamp-2">"{{ $rev->comment }}"</p>
                            </td>
                            <td class="px-4 py-3.5">
                                <span class="px-2 py-0.5 rounded-full text-[10px] font-bold uppercase {{ $rev->is_approved ? 'bg-emerald-100 text-emerald-700' : 'bg-amber-100 text-amber-700' }}">
                                    {{ $rev->is_approved ? 'Approved' : 'Pending' }}
                                </span>
                            </td>
                            <td class="px-5 py-3.5 text-right space-x-2">
                                @if(!$rev->is_approved)
                                    <form action="{{ route('admin.reviews.approve', $rev->id) }}" method="POST" class="inline">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="px-2.5 py-1 bg-emerald-600 hover:bg-emerald-700 text-white rounded-lg font-bold text-[11px] transition">
                                            Approve
                                        </button>
                                    </form>
                                @else
                                    <form action="{{ route('admin.reviews.reject', $rev->id) }}" method="POST" class="inline">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="px-2.5 py-1 bg-amber-500 hover:bg-amber-600 text-white rounded-lg font-bold text-[11px] transition">
                                            Unapprove
                                        </button>
                                    </form>
                                @endif
                                <form action="{{ route('admin.reviews.destroy', $rev->id) }}" method="POST" class="inline" onsubmit="return confirm('Delete review?');">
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
                            <td colspan="6" class="px-5 py-8 text-center text-slate-400">No customer reviews submitted yet.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>
@endsection
