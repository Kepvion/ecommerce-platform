<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full bg-slate-100">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'Dashboard') - {{ \App\Models\Setting::get('store_name', 'ApexStore') }} Admin Management</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:300,400,500,600,700,800&display=swap" rel="stylesheet" />

    <!-- FontAwesome 6 -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" />

    <!-- Tailwind CSS CDN & Alpine.js -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Inter', 'sans-serif'],
                    }
                }
            }
        }
    </script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.13.5/dist/cdn.min.js"></script>
    <!-- Chart.js for reports and dashboard -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <style>
        [x-cloak] { display: none !important; }
    </style>

    @stack('styles')
</head>
<body class="h-full font-sans text-slate-800 antialiased" x-data="{ sidebarOpen: false }">

    <div class="flex h-full min-h-screen">

        <!-- Mobile Sidebar Backdrop -->
        <div x-show="sidebarOpen" x-cloak class="fixed inset-0 z-40 bg-slate-900/60 backdrop-blur-sm lg:hidden" @click="sidebarOpen = false"></div>

        <!-- Sidebar Navigation (Matching exact user spec & screenshot) -->
        <aside :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full lg:translate-x-0'"
               class="fixed lg:static inset-y-0 left-0 z-50 w-64 bg-white border-r border-slate-200 flex flex-col justify-between transition-transform duration-200 ease-in-out">
            
            <div class="flex-1 overflow-y-auto">
                <!-- Admin Header Logo -->
                <div class="h-16 flex items-center px-6 border-b border-slate-200 justify-between">
                    <a href="{{ route('admin.dashboard') }}" class="flex items-center space-x-2">
                        <div class="w-8 h-8 rounded-lg bg-emerald-600 flex items-center justify-center text-white font-bold text-sm shadow">
                            <i class="fa-solid fa-cart-flatbed"></i>
                        </div>
                        <span class="text-base font-extrabold tracking-tight text-slate-900 uppercase">Admin Panel</span>
                    </a>
                    <button @click="sidebarOpen = false" class="lg:hidden text-slate-400 hover:text-slate-600">
                        <i class="fa-solid fa-xmark text-lg"></i>
                    </button>
                </div>

                <!-- Navigation List -->
                <nav class="px-3 py-4 space-y-6 text-xs">
                    
                    <!-- MAIN / DASHBOARD -->
                    <div>
                        <div class="px-3 text-[11px] font-bold text-slate-400 uppercase tracking-wider mb-2">Main</div>
                        <a href="{{ route('admin.dashboard') }}" 
                           class="flex items-center px-3 py-2 rounded-lg font-medium transition {{ request()->routeIs('admin.dashboard') ? 'bg-slate-100 text-slate-900 font-semibold' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900' }}">
                            <i class="fa-solid fa-table-columns w-5 mr-2 text-slate-400"></i> Dashboard
                        </a>
                    </div>

                    <!-- CATALOG -->
                    <div>
                        <div class="px-3 text-[11px] font-bold text-slate-400 uppercase tracking-wider mb-2">Catalog</div>
                        <div class="space-y-1">
                            <a href="{{ route('admin.products.index') }}" 
                               class="flex items-center px-3 py-2 rounded-lg font-medium transition {{ request()->routeIs('admin.products.*') ? 'bg-slate-100 text-slate-900 font-semibold' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900' }}">
                                <i class="fa-regular fa-circle w-5 mr-2 text-slate-400"></i> Products
                            </a>
                            <a href="{{ route('admin.categories.index') }}" 
                               class="flex items-center px-3 py-2 rounded-lg font-medium transition {{ request()->routeIs('admin.categories.*') ? 'bg-slate-100 text-slate-900 font-semibold' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900' }}">
                                <i class="fa-solid fa-bars-staggered w-5 mr-2 text-slate-400"></i> Categories
                            </a>
                            <a href="{{ route('admin.brands.index') }}" 
                               class="flex items-center px-3 py-2 rounded-lg font-medium transition {{ request()->routeIs('admin.brands.*') ? 'bg-slate-100 text-slate-900 font-semibold' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900' }}">
                                <i class="fa-regular fa-bookmark w-5 mr-2 text-slate-400"></i> Brands
                            </a>
                            <a href="{{ route('admin.inventory.index') }}" 
                               class="flex items-center px-3 py-2 rounded-lg font-medium transition {{ request()->routeIs('admin.inventory.*') ? 'bg-slate-100 text-slate-900 font-semibold' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900' }}">
                                <i class="fa-solid fa-boxes-stacked w-5 mr-2 text-slate-400"></i> Inventory
                            </a>
                            <a href="{{ route('admin.product_migration') }}" 
                               class="flex items-center px-3 py-2 rounded-lg font-medium transition {{ request()->routeIs('admin.product_migration') ? 'bg-emerald-50 text-emerald-800 font-bold border border-emerald-200' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900' }}">
                                <i class="fa-solid fa-cloud-arrow-down w-5 mr-2 text-emerald-600"></i> Product Migration
                            </a>
                        </div>
                    </div>

                    <!-- SALES -->
                    <div>
                        <div class="px-3 text-[11px] font-bold text-slate-400 uppercase tracking-wider mb-2">Sales</div>
                        <div class="space-y-1">
                            <a href="{{ route('admin.orders.index') }}" 
                               class="flex items-center px-3 py-2 rounded-lg font-medium transition {{ request()->routeIs('admin.orders.*') ? 'bg-slate-100 text-slate-900 font-semibold' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900' }}">
                                <i class="fa-regular fa-clipboard w-5 mr-2 text-slate-400"></i> Orders
                            </a>
                            <a href="{{ route('admin.customers.index') }}" 
                               class="flex items-center px-3 py-2 rounded-lg font-medium transition {{ request()->routeIs('admin.customers.*') ? 'bg-slate-100 text-slate-900 font-semibold' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900' }}">
                                <i class="fa-regular fa-user w-5 mr-2 text-slate-400"></i> Customers
                            </a>
                            <a href="{{ route('admin.coupons.index') }}" 
                               class="flex items-center px-3 py-2 rounded-lg font-medium transition {{ request()->routeIs('admin.coupons.*') ? 'bg-slate-100 text-slate-900 font-semibold' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900' }}">
                                <i class="fa-solid fa-ticket w-5 mr-2 text-slate-400"></i> Coupons
                            </a>
                            <a href="{{ route('admin.reports.index') }}" 
                               class="flex items-center px-3 py-2 rounded-lg font-medium transition {{ request()->routeIs('admin.reports.*') ? 'bg-slate-100 text-slate-900 font-semibold' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900' }}">
                                <i class="fa-solid fa-chart-line w-5 mr-2 text-slate-400"></i> Reports
                            </a>
                        </div>
                    </div>

                    <!-- CONTENT -->
                    <div>
                        <div class="px-3 text-[11px] font-bold text-slate-400 uppercase tracking-wider mb-2">Content</div>
                        <div class="space-y-1">
                            <a href="{{ route('admin.content.banner_slider') }}" 
                               class="flex items-center px-3 py-2 rounded-lg font-medium transition {{ request()->routeIs('admin.content.banner_slider') ? 'bg-slate-100 text-slate-900 font-semibold' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900' }}">
                                <i class="fa-regular fa-image w-5 mr-2 text-slate-400"></i> Banner Slider
                            </a>
                            <a href="{{ route('admin.content.promo_banners') }}" 
                               class="flex items-center px-3 py-2 rounded-lg font-medium transition {{ request()->routeIs('admin.content.promo_banners') ? 'bg-slate-100 text-slate-900 font-semibold' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900' }}">
                                <i class="fa-solid fa-panorama w-5 mr-2 text-slate-400"></i> Promo Banners
                            </a>
                            <a href="{{ route('admin.content.hero_products') }}" 
                               class="flex items-center px-3 py-2 rounded-lg font-medium transition {{ request()->routeIs('admin.content.hero_products') ? 'bg-slate-100 text-slate-900 font-semibold' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900' }}">
                                <i class="fa-regular fa-star w-5 mr-2 text-slate-400"></i> Hero Products
                            </a>
                            <a href="{{ route('admin.content.featured_products') }}" 
                               class="flex items-center px-3 py-2 rounded-lg font-medium transition {{ request()->routeIs('admin.content.featured_products') ? 'bg-slate-100 text-slate-900 font-semibold' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900' }}">
                                <i class="fa-solid fa-award w-5 mr-2 text-slate-400"></i> Featured Products
                            </a>
                            <a href="{{ route('admin.content.new_arrivals') }}" 
                               class="flex items-center px-3 py-2 rounded-lg font-medium transition {{ request()->routeIs('admin.content.new_arrivals') ? 'bg-slate-100 text-slate-900 font-semibold' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900' }}">
                                <i class="fa-solid fa-bolt w-5 mr-2 text-slate-400"></i> New Arrivals
                            </a>
                            <a href="{{ route('admin.content.best_sellers') }}" 
                               class="flex items-center px-3 py-2 rounded-lg font-medium transition {{ request()->routeIs('admin.content.best_sellers') ? 'bg-slate-100 text-slate-900 font-semibold' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900' }}">
                                <i class="fa-solid fa-fire w-5 mr-2 text-slate-400"></i> Best Sellers
                            </a>
                            <a href="{{ route('admin.content.featured_brands') }}" 
                               class="flex items-center px-3 py-2 rounded-lg font-medium transition {{ request()->routeIs('admin.content.featured_brands') ? 'bg-slate-100 text-slate-900 font-semibold' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900' }}">
                                <i class="fa-regular fa-gem w-5 mr-2 text-slate-400"></i> Featured Brands
                            </a>
                            <a href="{{ route('admin.content.blog_posts.index') }}" 
                               class="flex items-center px-3 py-2 rounded-lg font-medium transition {{ request()->routeIs('admin.content.blog_posts.*') ? 'bg-slate-100 text-slate-900 font-semibold' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900' }}">
                                <i class="fa-regular fa-newspaper w-5 mr-2 text-slate-400"></i> Blog Posts
                            </a>
                            <a href="{{ route('admin.content.static_pages.index') }}" 
                               class="flex items-center px-3 py-2 rounded-lg font-medium transition {{ request()->routeIs('admin.content.static_pages.*') ? 'bg-slate-100 text-slate-900 font-semibold' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900' }}">
                                <i class="fa-regular fa-file-lines w-5 mr-2 text-slate-400"></i> Static Pages
                            </a>
                            <a href="{{ route('admin.content.reviews.index') }}" 
                               class="flex items-center px-3 py-2 rounded-lg font-medium transition {{ request()->routeIs('admin.content.reviews.*') ? 'bg-slate-100 text-slate-900 font-semibold' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900' }}">
                                <i class="fa-regular fa-comments w-5 mr-2 text-slate-400"></i> Reviews
                            </a>
                        </div>
                    </div>

                    <!-- MEDIA -->
                    <div>
                        <div class="px-3 text-[11px] font-bold text-slate-400 uppercase tracking-wider mb-2">Media</div>
                        <div class="space-y-1">
                            <a href="{{ route('admin.media.index') }}" 
                               class="flex items-center px-3 py-2 rounded-lg font-medium transition {{ request()->routeIs('admin.media.*') ? 'bg-slate-100 text-slate-900 font-semibold' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900' }}">
                                <i class="fa-regular fa-folder-open w-5 mr-2 text-slate-400"></i> Media Library
                            </a>
                            <a href="{{ route('admin.media.index') }}" class="flex items-center px-3 py-2 rounded-lg font-medium text-slate-600 hover:bg-slate-50 hover:text-slate-900">
                                <i class="fa-regular fa-images w-5 mr-2 text-slate-400"></i> Image Management
                            </a>
                            <a href="{{ route('admin.media.index') }}" class="flex items-center px-3 py-2 rounded-lg font-medium text-slate-600 hover:bg-slate-50 hover:text-slate-900">
                                <i class="fa-solid fa-wand-magic-sparkles w-5 mr-2 text-slate-400"></i> Image to WebP
                            </a>
                        </div>
                    </div>

                    <!-- TOOLS -->
                    <div>
                        <div class="px-3 text-[11px] font-bold text-slate-400 uppercase tracking-wider mb-2">Tools</div>
                        <div class="space-y-1">
                            <a href="{{ route('admin.tools.customer_import') }}" 
                               class="flex items-center px-3 py-2 rounded-lg font-medium transition {{ request()->routeIs('admin.tools.customer_import') ? 'bg-slate-100 text-slate-900 font-semibold' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900' }}">
                                <i class="fa-solid fa-user-plus w-5 mr-2 text-slate-400"></i> Customer Import
                            </a>
                            <a href="{{ route('admin.tools.bulk_product_import') }}" 
                               class="flex items-center px-3 py-2 rounded-lg font-medium transition {{ request()->routeIs('admin.tools.bulk_product_import') ? 'bg-slate-100 text-slate-900 font-semibold' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900' }}">
                                <i class="fa-solid fa-file-import w-5 mr-2 text-slate-400"></i> Bulk Product Import
                            </a>
                            <a href="{{ route('admin.tools.bulk_stock_update') }}" 
                               class="flex items-center px-3 py-2 rounded-lg font-medium transition text-slate-600 hover:bg-slate-50 hover:text-slate-900">
                                <i class="fa-solid fa-boxes-packing w-5 mr-2 text-slate-400"></i> Bulk Stock Update
                            </a>
                            <a href="{{ route('admin.tools.bulk_out_of_stock_update') }}" 
                               class="flex items-center px-3 py-2 rounded-lg font-medium transition text-slate-600 hover:bg-slate-50 hover:text-slate-900">
                                <i class="fa-solid fa-ban w-5 mr-2 text-slate-400"></i> Bulk Out of Stock Update
                            </a>
                            <a href="{{ route('admin.product_migration') }}" 
                               class="flex items-center px-3 py-2 rounded-lg font-medium transition text-slate-600 hover:bg-slate-50 hover:text-slate-900">
                                <i class="fa-solid fa-right-left w-5 mr-2 text-slate-400"></i> Product Migration
                            </a>
                        </div>
                    </div>

                    <!-- SETTINGS -->
                    <div>
                        <div class="px-3 text-[11px] font-bold text-slate-400 uppercase tracking-wider mb-2">Settings</div>
                        <div class="space-y-1">
                            <a href="{{ route('admin.settings.site_settings') }}" 
                               class="flex items-center px-3 py-2 rounded-lg font-medium transition {{ request()->routeIs('admin.settings.site_settings') ? 'bg-slate-100 text-slate-900 font-semibold' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900' }}">
                                <i class="fa-solid fa-sliders w-5 mr-2 text-slate-400"></i> Site Settings
                            </a>
                            <a href="{{ route('admin.settings.site_manager') }}" 
                               class="flex items-center px-3 py-2 rounded-lg font-medium transition {{ request()->routeIs('admin.settings.site_manager') ? 'bg-slate-100 text-slate-900 font-semibold' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900' }}">
                                <i class="fa-solid fa-gear w-5 mr-2 text-slate-400"></i> Site Manager
                            </a>
                            <a href="{{ route('admin.settings.payment_settings') }}" 
                               class="flex items-center px-3 py-2 rounded-lg font-medium transition {{ request()->routeIs('admin.settings.payment_settings') ? 'bg-slate-100 text-slate-900 font-semibold' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900' }}">
                                <i class="fa-regular fa-credit-card w-5 mr-2 text-slate-400"></i> Payment Settings
                            </a>
                            <a href="{{ route('admin.settings.seo_manager') }}" 
                               class="flex items-center px-3 py-2 rounded-lg font-medium transition {{ request()->routeIs('admin.settings.seo_manager') ? 'bg-slate-100 text-slate-900 font-semibold' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900' }}">
                                <i class="fa-solid fa-magnifying-glass-chart w-5 mr-2 text-slate-400"></i> SEO Manager
                            </a>
                            <a href="{{ route('admin.settings.email_settings') }}" 
                               class="flex items-center px-3 py-2 rounded-lg font-medium transition {{ request()->routeIs('admin.settings.email_settings') ? 'bg-slate-100 text-slate-900 font-semibold' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900' }}">
                                <i class="fa-regular fa-envelope w-5 mr-2 text-slate-400"></i> Email Settings
                            </a>
                            <a href="{{ route('admin.settings.delivery_settings') }}" 
                               class="flex items-center px-3 py-2 rounded-lg font-medium transition {{ request()->routeIs('admin.settings.delivery_settings') ? 'bg-slate-100 text-slate-900 font-semibold' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900' }}">
                                <i class="fa-solid fa-truck w-5 mr-2 text-slate-400"></i> Delivery Settings
                            </a>
                            <a href="{{ route('admin.settings.backup_restore') }}" 
                               class="flex items-center px-3 py-2 rounded-lg font-medium transition {{ request()->routeIs('admin.settings.backup_restore') ? 'bg-slate-100 text-slate-900 font-semibold' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900' }}">
                                <i class="fa-solid fa-database w-5 mr-2 text-slate-400"></i> Backup & Restore
                            </a>
                            <a href="{{ route('admin.settings.help_center') }}" 
                               class="flex items-center px-3 py-2 rounded-lg font-medium transition {{ request()->routeIs('admin.settings.help_center') ? 'bg-slate-100 text-slate-900 font-semibold' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900' }}">
                                <i class="fa-regular fa-circle-question w-5 mr-2 text-slate-400"></i> Help Center
                            </a>
                        </div>
                    </div>

                    <!-- ACCOUNT -->
                    <div>
                        <div class="px-3 text-[11px] font-bold text-slate-400 uppercase tracking-wider mb-2">Account</div>
                        <div class="space-y-1">
                            <a href="{{ route('admin.account.profile') }}" 
                               class="flex items-center px-3 py-2 rounded-lg font-medium transition {{ request()->routeIs('admin.account.profile') ? 'bg-slate-100 text-slate-900 font-semibold' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900' }}">
                                <i class="fa-regular fa-id-badge w-5 mr-2 text-slate-400"></i> Admin Profile
                            </a>
                            <form action="{{ route('admin.logout') }}" method="POST">
                                @csrf
                                <button type="submit" class="w-full flex items-center px-3 py-2 rounded-lg font-medium text-rose-600 hover:bg-rose-50 transition">
                                    <i class="fa-solid fa-arrow-right-from-bracket w-5 mr-2 text-rose-400"></i> Logout
                                </button>
                            </form>
                        </div>
                    </div>

                </nav>
            </div>

            <!-- Current User Badge at Bottom of Sidebar -->
            <div class="p-4 border-t border-slate-200 bg-slate-50 flex items-center justify-between">
                <div class="flex items-center space-x-3">
                    <div class="w-9 h-9 rounded-full bg-slate-800 text-white flex items-center justify-center font-bold text-xs shadow-sm">
                        {{ substr(Auth::guard('admin')->user()->name ?? 'A', 0, 1) }}
                    </div>
                    <div class="overflow-hidden">
                        <p class="text-xs font-bold text-slate-900 truncate">{{ Auth::guard('admin')->user()->name ?? 'Administrator' }}</p>
                        <p class="text-[10px] uppercase font-semibold text-emerald-600 tracking-wide">{{ Auth::guard('admin')->user()->role ?? 'Admin' }}</p>
                    </div>
                </div>
            </div>
        </aside>

        <!-- Main Wrapper -->
        <div class="flex-1 flex flex-col min-w-0 overflow-hidden">
            
            <!-- Top Admin Bar -->
            <header class="h-16 bg-white border-b border-slate-200 flex items-center justify-between px-4 sm:px-6 lg:px-8">
                <div class="flex items-center space-x-3">
                    <button @click="sidebarOpen = true" class="lg:hidden text-slate-500 hover:text-slate-900 p-2">
                        <i class="fa-solid fa-bars text-lg"></i>
                    </button>
                    <h1 class="text-lg font-bold text-slate-900">
                        @if(trim($__env->yieldContent('page-title')))
                            @yield('page-title')
                        @elseif(trim($__env->yieldContent('page_title')))
                            @yield('page_title')
                        @else
                            @yield('title', 'Dashboard')
                        @endif
                    </h1>
                </div>

                <div class="flex items-center space-x-4">
                    @yield('actions')
                    <!-- Quick Link to Customer Storefront -->
                    <a href="{{ route('home') }}" target="_blank" 
                       class="inline-flex items-center px-3 py-1.5 bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-semibold rounded-lg transition">
                        <i class="fa-solid fa-arrow-up-right-from-square mr-1.5"></i> Visit Storefront
                    </a>

                    <!-- Status Notification Badge -->
                    <div class="relative">
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-emerald-100 text-emerald-800">
                            <span class="w-1.5 h-1.5 mr-1.5 bg-emerald-500 rounded-full animate-ping"></span> Live MySQL
                        </span>
                    </div>
                </div>
            </header>

            <!-- Alerts Container -->
            <div class="px-4 sm:px-6 lg:px-8 pt-4">
                @if(session('success'))
                    <div class="p-4 rounded-xl bg-emerald-50 border border-emerald-200 text-sm font-medium text-emerald-800 flex items-center space-x-3">
                        <i class="fa-solid fa-circle-check text-emerald-600"></i>
                        <span>{{ session('success') }}</span>
                    </div>
                @endif
                @if(session('error'))
                    <div class="p-4 rounded-xl bg-rose-50 border border-rose-200 text-sm font-medium text-rose-800 flex items-center space-x-3">
                        <i class="fa-solid fa-triangle-exclamation text-rose-600"></i>
                        <span>{{ session('error') }}</span>
                    </div>
                @endif
                @if($errors->any())
                    <div class="p-4 rounded-xl bg-rose-50 border border-rose-200 text-sm text-rose-800">
                        <p class="font-bold mb-1">Please correct the following errors:</p>
                        <ul class="list-disc list-inside space-y-0.5">
                            @foreach($errors->all() as $err)
                                <li>{{ $err }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif
            </div>

            <!-- Page Body -->
            <main class="flex-1 overflow-y-auto p-4 sm:p-6 lg:p-8">
                @yield('content')
            </main>
        </div>
    </div>

    @stack('scripts')
</body>
</html>
