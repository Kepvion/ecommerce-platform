<aside class="w-full md:w-64 flex-shrink-0">
    <div class="bg-white p-6 rounded-3xl border border-slate-200/80 shadow-sm space-y-6">
        <div class="flex items-center space-x-3 pb-4 border-b border-slate-100">
            <div class="w-12 h-12 rounded-full bg-slate-800 text-white font-bold flex items-center justify-center text-base">
                {{ substr(Auth::user()->name, 0, 1) }}
            </div>
            <div class="overflow-hidden">
                <span class="font-bold text-sm text-slate-900 block truncate">{{ Auth::user()->name }}</span>
                <span class="text-[11px] text-slate-400 block truncate">{{ Auth::user()->email }}</span>
            </div>
        </div>

        <nav class="space-y-1 text-xs font-semibold">
            <a href="{{ route('customer.dashboard') }}" 
               class="flex items-center px-3 py-2.5 rounded-xl transition {{ request()->routeIs('customer.dashboard') ? 'bg-primary-50 text-primary-700' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900' }}">
                <i class="fa-solid fa-gauge w-5 mr-2 text-slate-400"></i> Dashboard
            </a>
            <a href="{{ route('customer.orders') }}" 
               class="flex items-center px-3 py-2.5 rounded-xl transition {{ request()->routeIs('customer.orders*') ? 'bg-primary-50 text-primary-700' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900' }}">
                <i class="fa-solid fa-box w-5 mr-2 text-slate-400"></i> My Orders
            </a>
            <a href="{{ route('customer.addresses') }}" 
               class="flex items-center px-3 py-2.5 rounded-xl transition {{ request()->routeIs('customer.addresses*') ? 'bg-primary-50 text-primary-700' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900' }}">
                <i class="fa-solid fa-map-location-dot w-5 mr-2 text-slate-400"></i> Address Book
            </a>
            <a href="{{ route('customer.profile') }}" 
               class="flex items-center px-3 py-2.5 rounded-xl transition {{ request()->routeIs('customer.profile*') ? 'bg-primary-50 text-primary-700' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900' }}">
                <i class="fa-solid fa-user-gear w-5 mr-2 text-slate-400"></i> Profile & Security
            </a>
            <a href="{{ route('wishlist.index') }}" 
               class="flex items-center px-3 py-2.5 rounded-xl transition {{ request()->routeIs('wishlist.*') ? 'bg-primary-50 text-primary-700' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900' }}">
                <i class="fa-solid fa-heart w-5 mr-2 text-slate-400"></i> My Wishlist
            </a>
        </nav>

        <div class="pt-4 border-t border-slate-100">
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="w-full flex items-center px-3 py-2 text-xs font-bold text-rose-600 hover:bg-rose-50 rounded-xl transition">
                    <i class="fa-solid fa-arrow-right-from-bracket w-5 mr-2 text-rose-400"></i> Sign Out
                </button>
            </form>
        </div>
    </div>
</aside>
