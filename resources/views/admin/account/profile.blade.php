@extends('layouts.admin')

@section('title', 'Admin Profile')
@section('page-title', 'Administrative Profile & Security')

@section('content')
<div class="max-w-4xl space-y-6">

    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        
        <!-- Left Admin Card -->
        <div class="bg-white rounded-2xl p-6 border border-slate-200/80 shadow-sm text-center">
            <div class="w-24 h-24 mx-auto rounded-full bg-emerald-100 text-emerald-700 flex items-center justify-center text-3xl font-black mb-4 border-2 border-emerald-500/20 overflow-hidden shadow-sm">
                @if($admin->avatar)
                    <img src="{{ asset('storage/' . $admin->avatar) }}" class="w-full h-full object-cover">
                @else
                    {{ strtoupper(substr($admin->name, 0, 2)) }}
                @endif
            </div>
            <h3 class="text-base font-bold text-slate-900">{{ $admin->name }}</h3>
            <p class="text-xs text-slate-500">{{ $admin->email }}</p>
            <div class="mt-3">
                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-bold uppercase bg-emerald-100 text-emerald-800">
                    {{ ucfirst($admin->role) }}
                </span>
            </div>

            <div class="mt-6 pt-6 border-t border-slate-100 text-left text-xs space-y-2">
                <div class="flex justify-between text-slate-500">
                    <span>Account Status:</span>
                    <span class="font-bold text-emerald-600">Active</span>
                </div>
                <div class="flex justify-between text-slate-500">
                    <span>Admin Since:</span>
                    <span class="font-medium text-slate-800">{{ $admin->created_at->format('M Y') }}</span>
                </div>
                <div class="flex justify-between text-slate-500">
                    <span>Last Login:</span>
                    <span class="font-medium text-slate-800">{{ $admin->last_login_at ? $admin->last_login_at->diffForHumans() : 'Current session' }}</span>
                </div>
            </div>
        </div>

        <!-- Right Profile & Password Forms -->
        <div class="md:col-span-2 space-y-6">
            
            <!-- Update Details -->
            <div class="bg-white rounded-2xl p-6 border border-slate-200/80 shadow-sm">
                <h3 class="text-sm font-bold text-slate-900 uppercase tracking-wider mb-4">Edit Profile Info</h3>
                <form action="{{ route('admin.profile.update') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
                    @csrf
                    @method('PUT')

                    <div>
                        <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Full Name</label>
                        <input type="text" name="name" value="{{ old('name', $admin->name) }}" required
                               class="w-full px-3 py-2 text-xs rounded-xl border border-slate-300 focus:ring-2 focus:ring-emerald-500 focus:outline-none">
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Email Address</label>
                        <input type="email" value="{{ $admin->email }}" disabled
                               class="w-full px-3 py-2 text-xs rounded-xl border border-slate-200 bg-slate-100 text-slate-500 cursor-not-allowed">
                        <p class="text-[10px] text-slate-400 mt-1">Contact Super Admin to modify system login email address.</p>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Phone Number</label>
                        <input type="text" name="phone" value="{{ old('phone', $admin->phone) }}"
                               class="w-full px-3 py-2 text-xs rounded-xl border border-slate-300 focus:ring-2 focus:ring-emerald-500 focus:outline-none"
                               placeholder="+91 9876543210">
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Profile Photo</label>
                        <input type="file" name="avatar" accept="image/*"
                               class="w-full text-xs text-slate-500 file:mr-4 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-semibold file:bg-emerald-50 file:text-emerald-700 hover:file:bg-emerald-100">
                    </div>

                    <div class="pt-2">
                        <button type="submit" class="px-4 py-2 bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-xs rounded-xl shadow transition">
                            Save Profile Changes
                        </button>
                    </div>
                </form>
            </div>

            <!-- Change Password -->
            <div class="bg-white rounded-2xl p-6 border border-slate-200/80 shadow-sm">
                <h3 class="text-sm font-bold text-slate-900 uppercase tracking-wider mb-4">Update Security Password</h3>
                <form action="{{ route('admin.profile.password') }}" method="POST" class="space-y-4">
                    @csrf
                    @method('PUT')

                    <div>
                        <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Current Password</label>
                        <input type="password" name="current_password" required
                               class="w-full px-3 py-2 text-xs rounded-xl border border-slate-300 focus:ring-2 focus:ring-emerald-500 focus:outline-none">
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">New Password (min 6 chars)</label>
                        <input type="password" name="password" required
                               class="w-full px-3 py-2 text-xs rounded-xl border border-slate-300 focus:ring-2 focus:ring-emerald-500 focus:outline-none">
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Confirm New Password</label>
                        <input type="password" name="password_confirmation" required
                               class="w-full px-3 py-2 text-xs rounded-xl border border-slate-300 focus:ring-2 focus:ring-emerald-500 focus:outline-none">
                    </div>

                    <div class="pt-2">
                        <button type="submit" class="px-4 py-2 bg-slate-900 hover:bg-black text-white font-bold text-xs rounded-xl shadow transition">
                            Update Admin Password
                        </button>
                    </div>
                </form>
            </div>

        </div>

    </div>

</div>
@endsection
