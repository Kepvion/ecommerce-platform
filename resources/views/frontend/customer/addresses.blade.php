@extends('layouts.app')

@section('title', 'My Address Book')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8" x-data="{ addModal: false }">
    <div class="flex flex-col md:flex-row gap-8">
        @include('frontend.customer._sidebar')

        <div class="flex-1 space-y-6">
            <div class="bg-white p-6 sm:p-8 rounded-3xl border border-slate-200/80 shadow-sm space-y-6">
                <div class="flex items-center justify-between pb-4 border-b border-slate-100">
                    <h1 class="text-base font-black text-slate-900">Address Book</h1>
                    <button @click="addModal = true" class="px-4 py-2 bg-primary-600 hover:bg-primary-700 text-white text-xs font-bold rounded-xl shadow transition">
                        + Add New Address
                    </button>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    @forelse($addresses as $addr)
                        <div class="p-5 rounded-2xl border {{ $addr->is_default ? 'border-primary-500 bg-primary-50/10' : 'border-slate-200' }} flex flex-col justify-between space-y-4">
                            <div>
                                <div class="flex items-center justify-between mb-2">
                                    <span class="font-extrabold text-sm text-slate-900">{{ $addr->full_name }}</span>
                                    @if($addr->is_default)
                                        <span class="px-2 py-0.5 bg-primary-100 text-primary-700 text-[10px] font-bold rounded uppercase">Default</span>
                                    @endif
                                </div>
                                <p class="text-xs text-slate-600 leading-relaxed">{{ $addr->formatted_address }}</p>
                                <p class="text-xs text-slate-400 mt-1">Phone: {{ $addr->phone }}</p>
                            </div>

                            <div class="flex items-center justify-between pt-3 border-t border-slate-100 text-xs">
                                @if(!$addr->is_default)
                                    <form action="{{ route('customer.addresses.default', $addr->id) }}" method="POST">
                                        @csrf
                                        <button type="submit" class="text-primary-600 hover:underline font-semibold">Set as Default</button>
                                    </form>
                                @else
                                    <span></span>
                                @endif
                                <form action="{{ route('customer.addresses.delete', $addr->id) }}" method="POST" onsubmit="return confirm('Remove address?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-rose-600 hover:underline font-semibold">Delete</button>
                                </form>
                            </div>
                        </div>
                    @empty
                        <p class="col-span-2 text-xs text-slate-400 text-center py-8">No saved addresses found.</p>
                    @endforelse
                </div>
            </div>
        </div>
    </div>

    <!-- Modal to add address -->
    <div x-show="addModal" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/60 backdrop-blur-sm">
        <div class="bg-white rounded-3xl max-w-lg w-full p-6 sm:p-8 space-y-4 shadow-2xl" @click.outside="addModal = false">
            <div class="flex items-center justify-between pb-3 border-b border-slate-100">
                <h3 class="text-base font-black text-slate-900">Add New Address</h3>
                <button @click="addModal = false" class="text-slate-400 hover:text-slate-600"><i class="fa-solid fa-xmark"></i></button>
            </div>
            <form action="{{ route('customer.addresses.store') }}" method="POST" class="space-y-4">
                @csrf
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-bold text-slate-600 mb-1">Full Name *</label>
                        <input type="text" name="full_name" required class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs" />
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-600 mb-1">Phone Number *</label>
                        <input type="text" name="phone" required class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs" />
                    </div>
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-600 mb-1">Address Line 1 *</label>
                    <input type="text" name="address_line1" required class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs" />
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-600 mb-1">Address Line 2 (Optional)</label>
                    <input type="text" name="address_line2" class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs" />
                </div>
                <div class="grid grid-cols-3 gap-3">
                    <div>
                        <label class="block text-xs font-bold text-slate-600 mb-1">City *</label>
                        <input type="text" name="city" required class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs" />
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-600 mb-1">State *</label>
                        <input type="text" name="state" required class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs" />
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-600 mb-1">Postal Code *</label>
                        <input type="text" name="postal_code" required class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs" />
                    </div>
                </div>
                <button type="submit" class="w-full py-3 bg-brand-600 hover:bg-brand-700 text-white text-xs font-bold uppercase rounded-xl shadow transition">Save Address</button>
            </form>
        </div>
    </div>
</div>
@endsection
