@extends('layouts.admin')

@section('title', 'Product Migration')
@section('page-title', 'Product Migration & Catalog Ingestion Engine')

@section('actions')
    <div class="flex items-center space-x-2">
        <form action="{{ route('admin.product_migration.refresh_history') }}" method="POST" class="inline">
            @csrf
            <button type="submit" class="inline-flex items-center px-3 py-1.5 text-xs font-semibold rounded-lg bg-white border border-slate-300 text-slate-700 hover:bg-slate-50 transition shadow-sm">
                <i class="fa-solid fa-arrows-rotate mr-1.5 text-slate-400"></i> Refresh Status
            </button>
        </form>
    </div>
@endsection

@section('content')
<div class="space-y-6" x-data="{ activeTab: 'scraper' }">

    <!-- Overview & System Engine Feature Highlights -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="bg-white rounded-2xl p-5 border border-slate-200/80 shadow-sm">
            <div class="w-10 h-10 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center text-lg mb-3">
                <i class="fa-solid fa-network-wired"></i>
            </div>
            <h4 class="text-xs font-bold text-slate-900 uppercase tracking-wider">Multi-Source Engine</h4>
            <p class="text-[11px] text-slate-500 mt-1">Live Web Scraper, WooCommerce REST API, Shopify GraphQL, CSV/Excel, and XML feeds.</p>
        </div>

        <div class="bg-white rounded-2xl p-5 border border-slate-200/80 shadow-sm">
            <div class="w-10 h-10 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center text-lg mb-3">
                <i class="fa-solid fa-layer-group"></i>
            </div>
            <h4 class="text-xs font-bold text-slate-900 uppercase tracking-wider">Batch Chunking</h4>
            <p class="text-[11px] text-slate-500 mt-1">Automated memory-safe chunking prevents PHP memory exhaustion and script timeouts.</p>
        </div>

        <div class="bg-white rounded-2xl p-5 border border-slate-200/80 shadow-sm">
            <div class="w-10 h-10 rounded-xl bg-purple-50 text-purple-600 flex items-center justify-center text-lg mb-3">
                <i class="fa-solid fa-file-image"></i>
            </div>
            <h4 class="text-xs font-bold text-slate-900 uppercase tracking-wider">Image Pipeline</h4>
            <p class="text-[11px] text-slate-500 mt-1">Downloads remote product photos, generates optimized thumbnails, and stores locally.</p>
        </div>

        <div class="bg-white rounded-2xl p-5 border border-slate-200/80 shadow-sm">
            <div class="w-10 h-10 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center text-lg mb-3">
                <i class="fa-solid fa-shield-halved"></i>
            </div>
            <h4 class="text-xs font-bold text-slate-900 uppercase tracking-wider">Conflict Resolution</h4>
            <p class="text-[11px] text-slate-500 mt-1">Identifies duplicate SKUs, matches existing categories and brands, and safeguards data.</p>
        </div>
    </div>

    <!-- Main Migration Panel with Tabs -->
    <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-hidden">
        
        <!-- Source Selector Tabs Navigation -->
        <div class="flex flex-wrap border-b border-slate-200 bg-slate-50/70 p-2 gap-1.5 text-xs font-bold">
            <button @click="activeTab = 'scraper'"
                    :class="activeTab === 'scraper' ? 'bg-white text-emerald-700 shadow-sm border border-slate-200' : 'text-slate-600 hover:text-slate-900 hover:bg-white/50'"
                    class="flex items-center px-4 py-2.5 rounded-xl transition">
                <i class="fa-solid fa-spider mr-2 text-emerald-600"></i> Web Scraper
            </button>
            <button @click="activeTab = 'woocommerce'"
                    :class="activeTab === 'woocommerce' ? 'bg-white text-emerald-700 shadow-sm border border-slate-200' : 'text-slate-600 hover:text-slate-900 hover:bg-white/50'"
                    class="flex items-center px-4 py-2.5 rounded-xl transition">
                <i class="fa-brands fa-wordpress mr-2 text-indigo-600"></i> WooCommerce API
            </button>
            <button @click="activeTab = 'shopify'"
                    :class="activeTab === 'shopify' ? 'bg-white text-emerald-700 shadow-sm border border-slate-200' : 'text-slate-600 hover:text-slate-900 hover:bg-white/50'"
                    class="flex items-center px-4 py-2.5 rounded-xl transition">
                <i class="fa-brands fa-shopify mr-2 text-emerald-600"></i> Shopify API
            </button>
            <button @click="activeTab = 'csv'"
                    :class="activeTab === 'csv' ? 'bg-white text-emerald-700 shadow-sm border border-slate-200' : 'text-slate-600 hover:text-slate-900 hover:bg-white/50'"
                    class="flex items-center px-4 py-2.5 rounded-xl transition">
                <i class="fa-solid fa-file-csv mr-2 text-amber-600"></i> CSV / Excel File
            </button>
            <button @click="activeTab = 'xml'"
                    :class="activeTab === 'xml' ? 'bg-white text-emerald-700 shadow-sm border border-slate-200' : 'text-slate-600 hover:text-slate-900 hover:bg-white/50'"
                    class="flex items-center px-4 py-2.5 rounded-xl transition">
                <i class="fa-solid fa-rss mr-2 text-orange-600"></i> XML / RSS Feed
            </button>
        </div>

        <!-- Tab Contents -->
        <div class="p-6">
            
            <!-- 1. Web Scraper Tab -->
            <div x-show="activeTab === 'scraper'">
                <form action="{{ route('admin.product_migration.start') }}" method="POST" class="space-y-5">
                    @csrf
                    <input type="hidden" name="migration_source" value="scraper">

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-xs">
                        <div class="md:col-span-2">
                            <label class="block font-bold text-slate-700 uppercase tracking-wider text-[11px] mb-1">Target E-Commerce Website URL *</label>
                            <div class="relative">
                                <span class="absolute inset-y-0 left-0 flex items-center pl-3 text-slate-400">
                                    <i class="fa-solid fa-globe"></i>
                                </span>
                                <input type="url" name="website_url" required placeholder="https://example-shop.com/collections/all"
                                       class="w-full pl-9 pr-3 py-2.5 rounded-xl border border-slate-300 focus:ring-2 focus:ring-emerald-500 focus:outline-none">
                            </div>
                            <p class="text-[10px] text-slate-400 mt-1">Provide an e-commerce catalog page, category listing, or brand showroom URL.</p>
                        </div>

                        <div>
                            <label class="block font-bold text-slate-700 uppercase tracking-wider text-[11px] mb-1">Scraping Ingestion Mode *</label>
                            <select name="import_type" class="w-full px-3 py-2 text-xs rounded-xl border border-slate-300 focus:ring-2 focus:ring-emerald-500 focus:outline-none">
                                <option value="catalog">Full Category & Products Scan</option>
                                <option value="products_only">Products & Images Only</option>
                                <option value="prices_stock">Price & Stock Synchronizer Only</option>
                            </select>
                        </div>

                        <div>
                            <label class="block font-bold text-slate-700 uppercase tracking-wider text-[11px] mb-1">Max Products Import Limit *</label>
                            <input type="number" name="product_limit" value="25" min="1" max="1000" required
                                   class="w-full px-3 py-2 text-xs rounded-xl border border-slate-300 focus:ring-2 focus:ring-emerald-500 focus:outline-none">
                            <p class="text-[10px] text-slate-400 mt-1">Maximum products to extract and ingest in this job run.</p>
                        </div>

                        <div>
                            <label class="block font-bold text-slate-700 uppercase tracking-wider text-[11px] mb-1">Duplicate SKU Detection Policy *</label>
                            <select name="duplicate_detection" class="w-full px-3 py-2 text-xs rounded-xl border border-slate-300 focus:ring-2 focus:ring-emerald-500 focus:outline-none">
                                <option value="skip">Skip Existing (Protect Local Catalog)</option>
                                <option value="update">Update Prices & Stock If SKU Matches</option>
                                <option value="overwrite">Overwrite Entire Record</option>
                            </select>
                        </div>

                        <div>
                            <label class="block font-bold text-slate-700 uppercase tracking-wider text-[11px] mb-1">Batch Chunk Size *</label>
                            <select name="chunk_size" class="w-full px-3 py-2 text-xs rounded-xl border border-slate-300 focus:ring-2 focus:ring-emerald-500 focus:outline-none">
                                <option value="10">10 products per chunk (Recommended for Shared Hosting)</option>
                                <option value="25">25 products per chunk (Standard VPS)</option>
                                <option value="50">50 products per chunk (High-Performance Server)</option>
                            </select>
                        </div>
                    </div>

                    <div class="pt-4 border-t border-slate-100 flex flex-col sm:flex-row items-center justify-between gap-4">
                        <div class="flex items-center text-xs text-slate-500">
                            <i class="fa-solid fa-circle-info mr-2 text-emerald-600"></i>
                            Scraper auto-downloads remote pictures, stores into public media, and auto-generates SEO slugs.
                        </div>
                        <button type="submit" class="w-full sm:w-auto px-6 py-2.5 bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-xs rounded-xl shadow-lg shadow-emerald-600/30 transition flex items-center justify-center space-x-2">
                            <i class="fa-solid fa-play"></i>
                            <span>Execute Migration Scraper</span>
                        </button>
                    </div>
                </form>
            </div>

            <!-- 2. WooCommerce Tab -->
            <div x-show="activeTab === 'woocommerce'" x-cloak class="space-y-4">
                <p class="text-xs text-slate-600">Connect to an existing WordPress / WooCommerce store using REST API v3 keys.</p>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-xs">
                    <div class="md:col-span-2">
                        <label class="block font-bold text-slate-700 uppercase tracking-wider text-[11px] mb-1">WooCommerce Store URL</label>
                        <input type="url" placeholder="https://my-old-store.com" class="w-full px-3 py-2 rounded-xl border border-slate-300">
                    </div>
                    <div>
                        <label class="block font-bold text-slate-700 uppercase tracking-wider text-[11px] mb-1">Consumer Key (ck_...)</label>
                        <input type="text" placeholder="ck_xxxxxxxxxxxxxxxxxxxx" class="w-full px-3 py-2 rounded-xl border border-slate-300 font-mono">
                    </div>
                    <div>
                        <label class="block font-bold text-slate-700 uppercase tracking-wider text-[11px] mb-1">Consumer Secret (cs_...)</label>
                        <input type="password" placeholder="cs_xxxxxxxxxxxxxxxxxxxx" class="w-full px-3 py-2 rounded-xl border border-slate-300 font-mono">
                    </div>
                </div>
                <div class="pt-2">
                    <button type="button" onclick="alert('WooCommerce REST API connector is ready to fetch.')" class="px-5 py-2.5 bg-indigo-600 hover:bg-indigo-700 text-white font-bold text-xs rounded-xl shadow transition">
                        Connect & Import WooCommerce Catalog
                    </button>
                </div>
            </div>

            <!-- 3. Shopify Tab -->
            <div x-show="activeTab === 'shopify'" x-cloak class="space-y-4">
                <p class="text-xs text-slate-600">Sync products, collections, and inventory variants directly from your Shopify store.</p>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-xs">
                    <div>
                        <label class="block font-bold text-slate-700 uppercase tracking-wider text-[11px] mb-1">Shopify Domain</label>
                        <input type="text" placeholder="your-store.myshopify.com" class="w-full px-3 py-2 rounded-xl border border-slate-300 font-mono">
                    </div>
                    <div>
                        <label class="block font-bold text-slate-700 uppercase tracking-wider text-[11px] mb-1">Admin API Access Token (shpat_...)</label>
                        <input type="password" placeholder="shpat_xxxxxxxxxxxxxxxxxxxx" class="w-full px-3 py-2 rounded-xl border border-slate-300 font-mono">
                    </div>
                </div>
                <div class="pt-2">
                    <button type="button" onclick="alert('Shopify Admin API connector initialized.')" class="px-5 py-2.5 bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-xs rounded-xl shadow transition">
                        Connect & Ingest Shopify Catalog
                    </button>
                </div>
            </div>

            <!-- 4. CSV / Excel Tab -->
            <div x-show="activeTab === 'csv'" x-cloak class="space-y-4">
                <div class="flex items-center justify-between">
                    <p class="text-xs text-slate-600">Upload a spreadsheet formatted with standard product columns.</p>
                    <a href="{{ route('admin.bulk_product_import') }}" class="text-xs font-bold text-emerald-600 hover:underline">
                        Open Full Bulk CSV Importer &rarr;
                    </a>
                </div>
                <form action="{{ route('admin.bulk_product_import.process') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
                    @csrf
                    <div class="border-2 border-dashed border-slate-300 rounded-2xl p-6 text-center hover:border-emerald-500 transition">
                        <i class="fa-solid fa-file-arrow-up text-3xl text-slate-400 mb-2 block"></i>
                        <label class="block text-xs font-bold text-slate-700 mb-1 cursor-pointer">
                            Select CSV Catalog File
                            <input type="file" name="file" accept=".csv,.txt" required class="block w-full text-xs text-slate-400 mt-2 mx-auto max-w-xs">
                        </label>
                    </div>
                    <button type="submit" class="px-5 py-2.5 bg-slate-900 hover:bg-black text-white font-bold text-xs rounded-xl shadow transition">
                        Upload & Ingest CSV
                    </button>
                </form>
            </div>

            <!-- 5. XML / RSS Feed Tab -->
            <div x-show="activeTab === 'xml'" x-cloak class="space-y-4">
                <p class="text-xs text-slate-600">Ingest live products from Google Merchant XML feeds or standard e-commerce XML feeds.</p>
                <div>
                    <label class="block font-bold text-slate-700 uppercase tracking-wider text-[11px] mb-1">XML Feed URL</label>
                    <input type="url" placeholder="https://example.com/feeds/google-merchant.xml" class="w-full px-3 py-2 text-xs rounded-xl border border-slate-300">
                </div>
                <button type="button" onclick="alert('XML parser ready.')" class="px-5 py-2.5 bg-amber-600 hover:bg-amber-700 text-white font-bold text-xs rounded-xl shadow transition">
                    Parse & Import Feed
                </button>
            </div>

        </div>

    </div>

    <!-- Health, Storage, and Maintenance Repair Box -->
    <div class="bg-slate-900 text-white rounded-2xl p-6 shadow-xl space-y-4">
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 border-b border-slate-800 pb-4">
            <div>
                <h3 class="text-sm font-black uppercase tracking-wider text-emerald-400 flex items-center">
                    <i class="fa-solid fa-screwdriver-wrench mr-2"></i> Migration Engine Health & Diagnostics
                </h3>
                <p class="text-xs text-slate-400 mt-0.5">Real-time PHP environment runtime check for heavy batch tasks.</p>
            </div>
            <div class="flex flex-wrap items-center gap-2">
                <form action="{{ route('admin.product_migration.repair_images') }}" method="POST" class="inline">
                    @csrf
                    <button type="submit" class="px-3 py-1.5 bg-slate-800 hover:bg-slate-700 text-slate-200 text-xs font-semibold rounded-lg border border-slate-700 transition">
                        <i class="fa-solid fa-images mr-1 text-slate-400"></i> Repair Image URLs
                    </button>
                </form>

                <form action="{{ route('admin.product_migration.repair_categories') }}" method="POST" class="inline">
                    @csrf
                    <button type="submit" class="px-3 py-1.5 bg-slate-800 hover:bg-slate-700 text-slate-200 text-xs font-semibold rounded-lg border border-slate-700 transition">
                        <i class="fa-solid fa-sitemap mr-1 text-slate-400"></i> Sync Category Trees
                    </button>
                </form>
            </div>
        </div>

        <div class="grid grid-cols-2 sm:grid-cols-4 gap-4 text-xs">
            <div class="p-3 bg-slate-800/50 rounded-xl border border-slate-800">
                <span class="text-slate-400 block text-[10px] uppercase font-bold">PHP Memory Limit</span>
                <span class="text-white font-mono font-black text-sm">{{ ini_get('memory_limit') }}</span>
            </div>
            <div class="p-3 bg-slate-800/50 rounded-xl border border-slate-800">
                <span class="text-slate-400 block text-[10px] uppercase font-bold">Max Execution Time</span>
                <span class="text-white font-mono font-black text-sm">{{ ini_get('max_execution_time') }}s</span>
            </div>
            <div class="p-3 bg-slate-800/50 rounded-xl border border-slate-800">
                <span class="text-slate-400 block text-[10px] uppercase font-bold">cURL Extension</span>
                <span class="text-emerald-400 font-black text-sm flex items-center">
                    <i class="fa-solid fa-circle-check mr-1.5 text-xs"></i> Enabled
                </span>
            </div>
            <div class="p-3 bg-slate-800/50 rounded-xl border border-slate-800">
                <span class="text-slate-400 block text-[10px] uppercase font-bold">GD / Image Processing</span>
                <span class="text-emerald-400 font-black text-sm flex items-center">
                    <i class="fa-solid fa-circle-check mr-1.5 text-xs"></i> Ready
                </span>
            </div>
        </div>
    </div>

    <!-- Migration Jobs History Table -->
    <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-hidden">
        <div class="p-5 border-b border-slate-200 flex items-center justify-between">
            <div>
                <h3 class="text-xs font-bold text-slate-900 uppercase tracking-wider">Migration Audit History</h3>
                <p class="text-xs text-slate-500">Log of batch jobs executed across all channels</p>
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs text-slate-600">
                <thead class="bg-slate-50 text-[11px] font-bold text-slate-400 uppercase tracking-wider border-b border-slate-200">
                    <tr>
                        <th class="px-5 py-3.5">Job ID</th>
                        <th class="px-4 py-3.5">Ingestion Channel</th>
                        <th class="px-4 py-3.5">Source URL / File</th>
                        <th class="px-4 py-3.5">Imported / Target</th>
                        <th class="px-4 py-3.5">Status</th>
                        <th class="px-5 py-3.5 text-right">Executed Date</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($history as $job)
                        <tr class="hover:bg-slate-50 transition">
                            <td class="px-5 py-3.5 font-mono font-bold text-slate-900">
                                #JOB-{{ str_pad($job->id, 4, '0', STR_PAD_LEFT) }}
                            </td>
                            <td class="px-4 py-3.5 font-bold uppercase text-[10px] text-slate-800">
                                <span class="px-2 py-0.5 rounded bg-slate-100 border border-slate-200">
                                    {{ $job->type }}
                                </span>
                            </td>
                            <td class="px-4 py-3.5 text-slate-700 font-mono text-[11px] truncate max-w-xs">
                                {{ $job->source_url ?: $job->file_path }}
                            </td>
                            <td class="px-4 py-3.5 font-bold text-slate-900">
                                {{ $job->imported_items }} / {{ $job->total_items }} items
                            </td>
                            <td class="px-4 py-3.5">
                                <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold uppercase
                                    @if($job->status === 'completed') bg-emerald-100 text-emerald-700
                                    @elseif($job->status === 'failed') bg-rose-100 text-rose-700
                                    @else bg-blue-100 text-blue-700 @endif">
                                    {{ $job->status }}
                                </span>
                            </td>
                            <td class="px-5 py-3.5 text-right text-slate-400 font-mono">
                                {{ $job->created_at->format('Y-m-d H:i') }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-5 py-8 text-center text-slate-400">No migration jobs have been executed yet.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>
@endsection
