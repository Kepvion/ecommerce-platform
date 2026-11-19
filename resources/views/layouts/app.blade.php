<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full bg-slate-50">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', \App\Models\Setting::get('store_name', 'ApexStore')) - {{ \App\Models\Setting::get('store_tagline', 'Premium E-Commerce Platform') }}</title>
    <meta name="description" content="@yield('meta_description', \App\Models\Setting::get('meta_description', 'Discover top quality products across electronics, fashion, lifestyle and more.'))">
    <meta name="keywords" content="@yield('meta_keywords', \App\Models\Setting::get('meta_keywords', 'ecommerce, online store, shopping'))">

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:300,400,500,600,700,800&display=swap" rel="stylesheet" />

    <!-- FontAwesome 6 -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" />

    <!-- Tailwind CSS CDN & Alpine.js -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            darkMode: 'class',
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Inter', 'sans-serif'],
                    },
                    colors: {
                        brand: {
                            50: '#f0fdf4',
                            100: '#dcfce7',
                            200: '#bbf7d0',
                            300: '#86efac',
                            400: '#4ade80',
                            500: '#22c55e',
                            600: '#16a34a',
                            700: '#15803d',
                            800: '#166534',
                            900: '#14532d',
                        },
                        primary: {
                            50: '#eff6ff',
                            100: '#dbeafe',
                            200: '#bfdbfe',
                            300: '#93c5fd',
                            400: '#60a5fa',
                            500: '#3b82f6',
                            600: '#2563eb',
                            700: '#1d4ed8',
                            800: '#1e40af',
                            900: '#1e3a8a',
                        }
                    }
                }
            }
        }
    </script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.13.5/dist/cdn.min.js"></script>

    <style>
        [x-cloak] { display: none !important; }
    </style>

    @stack('styles')
</head>
<body class="flex flex-col min-h-full font-sans text-slate-800 antialiased" x-data="{ mobileMenuOpen: false, searchOpen: false }">

    <!-- Top Announcement Bar -->
    <div class="bg-slate-900 text-slate-300 text-xs py-2 px-4 border-b border-slate-800">
        <div class="max-w-7xl mx-auto flex flex-wrap justify-between items-center gap-2">
            <div class="flex items-center space-x-4">
                <span><i class="fa-solid fa-truck-fast text-brand-400 mr-1.5"></i> Free shipping on orders over {{ \App\Models\Setting::get('currency_symbol', '₹') }}{{ number_format(\App\Models\Setting::get('free_shipping_threshold', 500)) }}</span>
                <span class="hidden sm:inline text-slate-600">|</span>
                <span class="hidden sm:inline"><i class="fa-solid fa-shield-halved text-emerald-400 mr-1.5"></i> 100% Genuine & Secure Razorpay Payments</span>
            </div>
            <div class="flex items-center space-x-4">
                <a href="{{ route('page.contact') }}" class="hover:text-white transition">24/7 Support</a>
                <span class="text-slate-600">|</span>
                <a href="{{ route('page.about') }}" class="hover:text-white transition">About Store</a>
                <span class="text-slate-600">|</span>
                <span class="text-emerald-400 font-medium">Currency: {{ \App\Models\Setting::get('currency_code', 'INR') }} ({{ \App\Models\Setting::get('currency_symbol', '₹') }})</span>
            </div>
        </div>
    </div>

    <!-- Main Navigation Header -->
    <header class="bg-white sticky top-0 z-40 shadow-sm border-b border-slate-200">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-20 gap-4">
                
                <!-- Logo -->
                <div class="flex-shrink-0 flex items-center">
                    <a href="{{ route('home') }}" class="flex items-center space-x-2.5">
                        <div class="w-10 h-10 rounded-xl bg-gradient-to-tr from-brand-600 to-primary-600 flex items-center justify-center text-white shadow-md">
                            <i class="fa-solid fa-bag-shopping text-xl"></i>
                        </div>
                        <div>
                            <span class="text-2xl font-black tracking-tight text-slate-900">{{ \App\Models\Setting::get('store_name', 'ApexStore') }}</span>
                            <span class="block text-[10px] font-semibold tracking-wider uppercase text-brand-600 -mt-1">Online Store</span>
                        </div>
                    </a>
                </div>

                <!-- Desktop Search Bar -->
                <div class="hidden md:flex flex-1 max-w-xl mx-4">
                    <form action="{{ route('shop.index') }}" method="GET" class="w-full relative">
                        <input type="text" name="q" value="{{ request('q') }}" placeholder="Search products, brands, categories or SKU..." 
                               class="w-full pl-11 pr-24 py-2.5 bg-slate-100 border border-slate-200 rounded-full text-sm text-slate-800 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-primary-500 focus:bg-white transition" />
                        <div class="absolute left-4 top-3 text-slate-400">
                            <i class="fa-solid fa-magnifying-glass text-sm"></i>
                        </div>
                        <button type="submit" class="absolute right-1.5 top-1.5 px-4 py-1.5 bg-primary-600 hover:bg-primary-700 text-white text-xs font-semibold rounded-full shadow-sm transition">
                            Search
                        </button>
                    </form>
                </div>

                <!-- Right Action Icons & User -->
                <div class="flex items-center space-x-4 sm:space-x-6">
                    <!-- Mobile Search Trigger -->
                    <button @click="searchOpen = !searchOpen" class="md:hidden text-slate-600 hover:text-slate-900 text-lg p-1.5">
                        <i class="fa-solid fa-magnifying-glass"></i>
                    </button>

                    <!-- Wishlist -->
                    @auth('web')
                        <a href="{{ route('wishlist.index') }}" class="relative text-slate-700 hover:text-rose-600 transition p-1.5 group">
                            <i class="fa-regular fa-heart text-xl group-hover:scale-110 transition-transform"></i>
                            @php $wishlistCount = Auth::user()->wishlists()->count(); @endphp
                            @if($wishlistCount > 0)
                                <span class="absolute -top-1 -right-1 bg-rose-500 text-white text-[10px] font-bold rounded-full w-5 h-5 flex items-center justify-center ring-2 ring-white">
                                    {{ $wishlistCount }}
                                </span>
                            @endif
                        </a>
                    @else
                        <a href="{{ route('login') }}" class="relative text-slate-700 hover:text-rose-600 transition p-1.5 group" title="Wishlist">
                            <i class="fa-regular fa-heart text-xl"></i>
                        </a>
                    @endauth

                    <!-- Cart -->
                    @php
                        $cartSummary = app(\App\Services\CartService::class)->getSummary();
                    @endphp
                    <a href="{{ route('cart.index') }}" class="relative text-slate-700 hover:text-primary-600 transition p-1.5 flex items-center group">
                        <div class="relative">
                            <i class="fa-solid fa-cart-shopping text-xl group-hover:scale-110 transition-transform"></i>
                            @if($cartSummary['item_count'] > 0)
                                <span class="absolute -top-2 -right-2 bg-brand-600 text-white text-[10px] font-bold rounded-full w-5 h-5 flex items-center justify-center ring-2 ring-white">
                                    {{ $cartSummary['item_count'] }}
                                </span>
                            @endif
                        </div>
                        <div class="hidden lg:block ml-2.5 text-left">
                            <span class="block text-[10px] font-medium text-slate-500 uppercase tracking-wider">My Cart</span>
                            <span class="block text-xs font-bold text-slate-900">{{ \App\Models\Setting::get('currency_symbol', '₹') }}{{ number_format($cartSummary['total'], 2) }}</span>
                        </div>
                    </a>

                    <!-- Account / Auth Dropdown -->
                    @auth('web')
                        <div class="relative" x-data="{ open: false }">
                            <button @click="open = !open" @click.outside="open = false" class="flex items-center space-x-2 text-sm text-slate-700 hover:text-slate-900 focus:outline-none">
                                <div class="w-9 h-9 rounded-full bg-slate-200 border border-slate-300 flex items-center justify-center text-slate-700 font-bold">
                                    {{ substr(Auth::user()->name, 0, 1) }}
                                </div>
                                <span class="hidden md:inline font-medium text-slate-800 truncate max-w-[100px]">{{ Auth::user()->name }}</span>
                                <i class="fa-solid fa-chevron-down text-xs text-slate-400"></i>
                            </button>
                            <div x-show="open" x-cloak class="absolute right-0 mt-2 w-56 bg-white rounded-xl shadow-xl border border-slate-100 py-2 z-50 animate-fadeIn">
                                <div class="px-4 py-2 border-b border-slate-100">
                                    <p class="text-xs text-slate-500">Signed in as</p>
                                    <p class="text-sm font-semibold text-slate-900 truncate">{{ Auth::user()->email }}</p>
                                </div>
                                <a href="{{ route('customer.dashboard') }}" class="flex items-center px-4 py-2 text-sm text-slate-700 hover:bg-slate-50">
                                    <i class="fa-solid fa-gauge text-slate-400 w-5 mr-2"></i> Account Dashboard
                                </a>
                                <a href="{{ route('customer.orders') }}" class="flex items-center px-4 py-2 text-sm text-slate-700 hover:bg-slate-50">
                                    <i class="fa-solid fa-box text-slate-400 w-5 mr-2"></i> My Orders
                                </a>
                                <a href="{{ route('customer.addresses') }}" class="flex items-center px-4 py-2 text-sm text-slate-700 hover:bg-slate-50">
                                    <i class="fa-solid fa-map-location-dot text-slate-400 w-5 mr-2"></i> Address Book
                                </a>
                                <a href="{{ route('customer.profile') }}" class="flex items-center px-4 py-2 text-sm text-slate-700 hover:bg-slate-50">
                                    <i class="fa-solid fa-user-gear text-slate-400 w-5 mr-2"></i> Profile & Password
                                </a>
                                <div class="border-t border-slate-100 my-1"></div>
                                <form action="{{ route('logout') }}" method="POST">
                                    @csrf
                                    <button type="submit" class="w-full flex items-center px-4 py-2 text-sm text-rose-600 hover:bg-rose-50">
                                        <i class="fa-solid fa-arrow-right-from-bracket w-5 mr-2"></i> Sign Out
                                    </button>
                                </form>
                            </div>
                        </div>
                    @else
                        <div class="flex items-center space-x-2">
                            <a href="{{ route('login') }}" class="px-4 py-2 text-sm font-medium text-slate-700 hover:text-primary-600 transition">
                                Log in
                            </a>
                            <a href="{{ route('register') }}" class="hidden sm:inline-flex px-4 py-2 bg-primary-600 hover:bg-primary-700 text-white text-sm font-semibold rounded-lg shadow-sm transition">
                                Register
                            </a>
                        </div>
                    @endauth

                    <!-- Mobile Menu Button -->
                    <button @click="mobileMenuOpen = !mobileMenuOpen" class="md:hidden text-slate-600 hover:text-slate-900 p-2">
                        <i class="fa-solid fa-bars text-xl"></i>
                    </button>
                </div>
            </div>

            <!-- Mobile Search Bar (Expandable) -->
            <div x-show="searchOpen" x-cloak class="md:hidden pb-4">
                <form action="{{ route('shop.index') }}" method="GET" class="relative">
                    <input type="text" name="q" value="{{ request('q') }}" placeholder="Search products..." 
                           class="w-full pl-10 pr-4 py-2 bg-slate-100 border border-slate-200 rounded-lg text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-primary-500" />
                    <div class="absolute left-3 top-2.5 text-slate-400">
                        <i class="fa-solid fa-magnifying-glass text-sm"></i>
                    </div>
                </form>
            </div>
        </div>

        <!-- Secondary Categories Navigation Menu -->
        <nav class="hidden md:block bg-slate-50 border-t border-slate-200">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex items-center justify-between">
                    <div class="flex items-center space-x-8 h-12 text-sm font-semibold">
                        <a href="{{ route('home') }}" class="{{ request()->routeIs('home') ? 'text-primary-600 border-b-2 border-primary-600' : 'text-slate-700 hover:text-primary-600' }} h-full flex items-center">
                            Home
                        </a>
                        <a href="{{ route('shop.index') }}" class="{{ request()->routeIs('shop.index') && !request('category') ? 'text-primary-600 border-b-2 border-primary-600' : 'text-slate-700 hover:text-primary-600' }} h-full flex items-center">
                            All Products
                        </a>
                        @php
                            $navCategories = \App\Models\Category::active()->root()->orderBy('sort_order')->take(6)->get();
                        @endphp
                        @foreach($navCategories as $cat)
                            <a href="{{ route('shop.index', ['category' => $cat->slug]) }}" class="{{ request('category') === $cat->slug ? 'text-primary-600 border-b-2 border-primary-600' : 'text-slate-700 hover:text-primary-600' }} h-full flex items-center">
                                {{ $cat->name }}
                            </a>
                        @endforeach
                        <a href="{{ route('blog.index') }}" class="{{ request()->routeIs('blog.*') ? 'text-primary-600 border-b-2 border-primary-600' : 'text-slate-700 hover:text-primary-600' }} h-full flex items-center">
                            Blog
                        </a>
                        <a href="{{ route('page.contact') }}" class="{{ request()->routeIs('page.contact') ? 'text-primary-600 border-b-2 border-primary-600' : 'text-slate-700 hover:text-primary-600' }} h-full flex items-center">
                            Contact
                        </a>
                    </div>
                    <div>
                        <a href="{{ route('shop.index', ['sort' => 'bestseller']) }}" class="text-xs font-bold uppercase tracking-wider text-rose-600 hover:text-rose-700 flex items-center">
                            <i class="fa-solid fa-fire-flame-curved mr-1.5 animate-pulse"></i> Best Deals & Offers
                        </a>
                    </div>
                </div>
            </div>
        </nav>

        <!-- Mobile Drawer Navigation -->
        <div x-show="mobileMenuOpen" x-cloak class="md:hidden fixed inset-0 z-50 flex">
            <div class="fixed inset-0 bg-slate-900/60 backdrop-blur-sm" @click="mobileMenuOpen = false"></div>
            <div class="relative max-w-xs w-full bg-white h-full shadow-2xl p-6 flex flex-col justify-between overflow-y-auto z-10">
                <div>
                    <div class="flex items-center justify-between pb-4 border-b border-slate-200">
                        <span class="text-xl font-bold text-slate-900">{{ \App\Models\Setting::get('store_name', 'ApexStore') }}</span>
                        <button @click="mobileMenuOpen = false" class="text-slate-500 hover:text-slate-900 p-1">
                            <i class="fa-solid fa-xmark text-xl"></i>
                        </button>
                    </div>
                    <div class="py-4 space-y-3 font-medium text-slate-800">
                        <a href="{{ route('home') }}" class="block py-1.5 hover:text-primary-600">Home</a>
                        <a href="{{ route('shop.index') }}" class="block py-1.5 hover:text-primary-600">Shop Catalog</a>
                        @foreach($navCategories as $cat)
                            <a href="{{ route('shop.index', ['category' => $cat->slug]) }}" class="block py-1.5 text-slate-600 hover:text-primary-600">
                                {{ $cat->name }}
                            </a>
                        @endforeach
                        <a href="{{ route('blog.index') }}" class="block py-1.5 hover:text-primary-600">Blog & Stories</a>
                        <a href="{{ route('page.about') }}" class="block py-1.5 hover:text-primary-600">About Us</a>
                        <a href="{{ route('page.contact') }}" class="block py-1.5 hover:text-primary-600">Contact Support</a>
                    </div>
                </div>
                <div class="pt-6 border-t border-slate-200 space-y-2">
                    @auth('web')
                        <a href="{{ route('customer.dashboard') }}" class="block w-full text-center py-2.5 bg-slate-100 rounded-lg font-semibold text-slate-800">My Account</a>
                        <form action="{{ route('logout') }}" method="POST">
                            @csrf
                            <button type="submit" class="w-full text-center py-2 text-rose-600 font-medium">Log out</button>
                        </form>
                    @else
                        <a href="{{ route('login') }}" class="block w-full text-center py-2.5 bg-slate-100 rounded-lg font-semibold text-slate-800">Log In</a>
                        <a href="{{ route('register') }}" class="block w-full text-center py-2.5 bg-primary-600 text-white rounded-lg font-semibold">Create Account</a>
                    @endauth
                </div>
            </div>
        </div>
    </header>

    <!-- Flash Alerts -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-4">
        @if(session('success'))
            <div class="rounded-xl bg-emerald-50 p-4 border border-emerald-200 flex items-start space-x-3 mb-4 animate-fadeIn">
                <i class="fa-solid fa-circle-check text-emerald-600 text-lg mt-0.5"></i>
                <div class="flex-1 text-sm font-medium text-emerald-800">
                    {{ session('success') }}
                </div>
            </div>
        @endif

        @if(session('error'))
            <div class="rounded-xl bg-rose-50 p-4 border border-rose-200 flex items-start space-x-3 mb-4 animate-fadeIn">
                <i class="fa-solid fa-circle-exclamation text-rose-600 text-lg mt-0.5"></i>
                <div class="flex-1 text-sm font-medium text-rose-800">
                    {{ session('error') }}
                </div>
            </div>
        @endif

        @if(session('warning'))
            <div class="rounded-xl bg-amber-50 p-4 border border-amber-200 flex items-start space-x-3 mb-4 animate-fadeIn">
                <i class="fa-solid fa-triangle-exclamation text-amber-600 text-lg mt-0.5"></i>
                <div class="flex-1 text-sm font-medium text-amber-800">
                    {{ session('warning') }}
                </div>
            </div>
        @endif
    </div>

    <!-- Main Page Content -->
    <main class="flex-grow">
        @yield('content')
    </main>

    <!-- Professional Footer -->
    <footer class="bg-slate-900 text-slate-300 border-t border-slate-800 mt-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-5 gap-10">
                <!-- Column 1: Brand & Contact -->
                <div class="lg:col-span-2 space-y-4">
                    <div class="flex items-center space-x-2.5">
                        <div class="w-10 h-10 rounded-xl bg-gradient-to-tr from-brand-600 to-primary-600 flex items-center justify-center text-white shadow-md">
                            <i class="fa-solid fa-bag-shopping text-xl"></i>
                        </div>
                        <span class="text-2xl font-black text-white tracking-tight">{{ \App\Models\Setting::get('store_name', 'ApexStore') }}</span>
                    </div>
                    <p class="text-sm text-slate-400 leading-relaxed pr-6">
                        {{ \App\Models\Setting::get('store_tagline', 'Your ultimate shopping destination for high quality premium goods with fast doorstep delivery and secure payments.') }}
                    </p>
                    <div class="space-y-2 text-sm text-slate-300 pt-2">
                        <p><i class="fa-solid fa-location-dot text-slate-400 w-5 mr-2"></i> {{ \App\Models\Setting::get('store_address', '123 E-Commerce Boulevard, Tech Park, India') }}</p>
                        <p><i class="fa-solid fa-phone text-slate-400 w-5 mr-2"></i> {{ \App\Models\Setting::get('store_phone', '+91 98765 43210') }}</p>
                        <p><i class="fa-solid fa-envelope text-slate-400 w-5 mr-2"></i> {{ \App\Models\Setting::get('store_email', 'support@ecommerce.test') }}</p>
                    </div>
                </div>

                <!-- Column 2: Quick Links -->
                <div>
                    <h3 class="text-sm font-semibold uppercase tracking-wider text-white mb-4">Shopping Guide</h3>
                    <ul class="space-y-2.5 text-sm">
                        <li><a href="{{ route('shop.index') }}" class="hover:text-white transition">All Products</a></li>
                        <li><a href="{{ route('shop.index', ['sort' => 'bestseller']) }}" class="hover:text-white transition">Best Sellers</a></li>
                        <li><a href="{{ route('shop.index', ['sort' => 'latest']) }}" class="hover:text-white transition">New Arrivals</a></li>
                        <li><a href="{{ route('cart.index') }}" class="hover:text-white transition">My Shopping Cart</a></li>
                        <li><a href="{{ route('wishlist.index') }}" class="hover:text-white transition">Wishlist</a></li>
                    </ul>
                </div>

                <!-- Column 3: Customer Care & Policies -->
                <div>
                    <h3 class="text-sm font-semibold uppercase tracking-wider text-white mb-4">Customer Care</h3>
                    <ul class="space-y-2.5 text-sm">
                        <li><a href="{{ route('page.about') }}" class="hover:text-white transition">About Us</a></li>
                        <li><a href="{{ route('page.contact') }}" class="hover:text-white transition">Contact Us</a></li>
                        <li><a href="{{ route('page.shipping') }}" class="hover:text-white transition">Shipping Policy</a></li>
                        <li><a href="{{ route('page.returns') }}" class="hover:text-white transition">Return & Refund Policy</a></li>
                        <li><a href="{{ route('page.privacy') }}" class="hover:text-white transition">Privacy Policy</a></li>
                        <li><a href="{{ route('page.terms') }}" class="hover:text-white transition">Terms & Conditions</a></li>
                    </ul>
                </div>

                <!-- Column 4: Newsletter -->
                <div>
                    <h3 class="text-sm font-semibold uppercase tracking-wider text-white mb-4">Stay In The Loop</h3>
                    <p class="text-xs text-slate-400 mb-4 leading-relaxed">
                        Subscribe to receive special discounts, exclusive product drops, and weekly offers.
                    </p>
                    <form action="{{ route('newsletter.subscribe') }}" method="POST" class="space-y-2">
                        @csrf
                        <input type="email" name="email" required placeholder="Enter your email" 
                               class="w-full px-3 py-2 bg-slate-800 border border-slate-700 rounded-lg text-sm text-white placeholder-slate-500 focus:outline-none focus:ring-2 focus:ring-brand-500" />
                        <button type="submit" class="w-full py-2 bg-brand-600 hover:bg-brand-700 text-white text-xs font-bold uppercase tracking-wider rounded-lg shadow-sm transition">
                            Subscribe
                        </button>
                    </form>
                    <div class="pt-4 flex items-center space-x-3 text-slate-400">
                        <span class="text-xs">Pay Securely With:</span>
                        <i class="fa-brands fa-cc-visa text-xl hover:text-white transition"></i>
                        <i class="fa-brands fa-cc-mastercard text-xl hover:text-white transition"></i>
                        <span class="font-bold text-xs bg-slate-800 px-2 py-0.5 rounded text-emerald-400">Razorpay</span>
                    </div>
                </div>
            </div>

            <div class="border-t border-slate-800 mt-12 pt-8 flex flex-col md:flex-row items-center justify-between text-xs text-slate-500">
                <p>&copy; {{ date('Y') }} {{ \App\Models\Setting::get('store_name', 'ApexStore') }}. All rights reserved.</p>
                <div class="flex items-center space-x-6 mt-4 md:mt-0">
                    <a href="{{ route('page.privacy') }}" class="hover:text-slate-400">Privacy</a>
                    <a href="{{ route('page.terms') }}" class="hover:text-slate-400">Terms</a>
                    <a href="{{ route('page.sitemap') }}" class="hover:text-slate-400">Sitemap</a>
                    <a href="{{ route('admin.login') }}" class="text-slate-600 hover:text-slate-400">Admin Portal</a>
                </div>
            </div>
        </div>
    </footer>

    @stack('scripts')
</body>
</html>
