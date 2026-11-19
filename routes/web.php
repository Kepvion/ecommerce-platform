<?php

use Illuminate\Support\Facades\Route;

// Storefront Controllers
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ShopController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\WishlistController;
use App\Http\Controllers\CustomerAuthController;
use App\Http\Controllers\CustomerAccountController;
use App\Http\Controllers\ReviewController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\BlogController;

// Admin Controllers
use App\Http\Controllers\Admin\AdminAuthController;
use App\Http\Controllers\Admin\AdminDashboardController;
use App\Http\Controllers\Admin\AdminProductController;
use App\Http\Controllers\Admin\AdminCategoryController;
use App\Http\Controllers\Admin\AdminBrandController;
use App\Http\Controllers\Admin\AdminInventoryController;
use App\Http\Controllers\Admin\AdminOrderController;
use App\Http\Controllers\Admin\AdminCustomerController;
use App\Http\Controllers\Admin\AdminCouponController;
use App\Http\Controllers\Admin\AdminReportController;
use App\Http\Controllers\Admin\AdminContentController;
use App\Http\Controllers\Admin\AdminBlogController;
use App\Http\Controllers\Admin\AdminStaticPageController;
use App\Http\Controllers\Admin\AdminReviewController;
use App\Http\Controllers\Admin\AdminMediaController;
use App\Http\Controllers\Admin\AdminToolsController;
use App\Http\Controllers\Admin\AdminSettingsController;
use App\Http\Controllers\Admin\AdminProfileController;

/*
|--------------------------------------------------------------------------
| Web Routes - Customer Storefront
|--------------------------------------------------------------------------
*/

// Homepage & General
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::post('/newsletter/subscribe', [HomeController::class, 'subscribeNewsletter'])->name('newsletter.subscribe');

// Shop & Products
Route::get('/shop', [ShopController::class, 'index'])->name('shop.index');
Route::get('/product/{slug}', [ShopController::class, 'show'])->name('product.show');
Route::get('/p/{slug}', [ShopController::class, 'show'])->name('shop.show');

// Shopping Cart
Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
Route::post('/cart/add', [CartController::class, 'add'])->name('cart.add');
Route::post('/cart/update', [CartController::class, 'update'])->name('cart.update');
Route::post('/cart/remove', [CartController::class, 'remove'])->name('cart.remove');
Route::post('/cart/clear', [CartController::class, 'clear'])->name('cart.clear');
Route::post('/cart/coupon/apply', [CartController::class, 'applyCoupon'])->name('cart.coupon.apply');
Route::post('/cart/coupon/remove', [CartController::class, 'removeCoupon'])->name('cart.coupon.remove');

// Customer Authentication
Route::middleware('guest')->group(function () {
    Route::get('/login', [CustomerAuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [CustomerAuthController::class, 'login']);
    Route::get('/register', [CustomerAuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [CustomerAuthController::class, 'register']);
    Route::get('/forgot-password', [CustomerAuthController::class, 'showForgotPassword'])->name('password.request');
    Route::post('/forgot-password', [CustomerAuthController::class, 'sendResetLink'])->name('password.email');
});
Route::post('/logout', [CustomerAuthController::class, 'logout'])->name('logout');

// Static Pages
Route::get('/about-us', [PageController::class, 'about'])->name('page.about');
Route::get('/contact-us', [PageController::class, 'contact'])->name('page.contact');
Route::post('/contact-us', [PageController::class, 'contactSubmit'])->name('page.contact.submit');
Route::get('/privacy-policy', [PageController::class, 'privacy'])->name('page.privacy');
Route::get('/terms-and-conditions', [PageController::class, 'terms'])->name('page.terms');
Route::get('/shipping-policy', [PageController::class, 'shipping'])->name('page.shipping');
Route::get('/return-and-refund-policy', [PageController::class, 'returns'])->name('page.returns');
Route::get('/sitemap.xml', [PageController::class, 'sitemap'])->name('page.sitemap');

// Blog
Route::get('/blog', [BlogController::class, 'index'])->name('blog.index');
Route::get('/blog/{slug}', [BlogController::class, 'show'])->name('blog.show');

// Protected Customer Routes
Route::middleware(['customer.auth'])->group(function () {
    // Checkout Flow
    Route::get('/checkout', [CheckoutController::class, 'index'])->name('checkout.index');
    Route::post('/checkout/process', [CheckoutController::class, 'process'])->name('checkout.process');
    Route::post('/checkout/razorpay/verify', [CheckoutController::class, 'razorpayVerify'])->name('checkout.razorpay.verify');
    Route::get('/checkout/order-success/{orderNumber}', [CheckoutController::class, 'success'])->name('checkout.success');

    // Wishlist
    Route::get('/wishlist', [WishlistController::class, 'index'])->name('wishlist.index');
    Route::post('/wishlist/toggle', [WishlistController::class, 'toggle'])->name('wishlist.toggle');
    Route::post('/wishlist/move-to-cart/{productId}', [WishlistController::class, 'moveToCart'])->name('wishlist.move_to_cart');

    // Customer Account
    Route::prefix('account')->name('customer.')->group(function () {
        Route::get('/dashboard', [CustomerAccountController::class, 'dashboard'])->name('dashboard');
        Route::get('/profile', [CustomerAccountController::class, 'profile'])->name('profile');
        Route::put('/profile', [CustomerAccountController::class, 'updateProfile'])->name('profile.update');
        Route::put('/change-password', [CustomerAccountController::class, 'changePassword'])->name('password.update');

        // Addresses
        Route::get('/addresses', [CustomerAccountController::class, 'addresses'])->name('addresses');
        Route::post('/addresses', [CustomerAccountController::class, 'storeAddress'])->name('addresses.store');
        Route::put('/addresses/{id}', [CustomerAccountController::class, 'updateAddress'])->name('addresses.update');
        Route::delete('/addresses/{id}', [CustomerAccountController::class, 'deleteAddress'])->name('addresses.delete');
        Route::post('/addresses/{id}/default', [CustomerAccountController::class, 'setDefaultAddress'])->name('addresses.default');

        // Orders & Tracking
        Route::get('/orders', [CustomerAccountController::class, 'orders'])->name('orders');
        Route::get('/orders/{orderNumber}', [CustomerAccountController::class, 'orderDetails'])->name('orders.details');
        Route::get('/orders/{orderNumber}/track', [CustomerAccountController::class, 'orderTrack'])->name('orders.track');
        Route::get('/orders/{orderNumber}/invoice', [CustomerAccountController::class, 'invoice'])->name('orders.invoice');
    });

    // Reviews
    Route::post('/product/{productId}/review', [ReviewController::class, 'store'])->name('review.store');
});

/*
|--------------------------------------------------------------------------
| Web Routes - Admin Portal (/admin)
|--------------------------------------------------------------------------
*/

Route::prefix('admin')->name('admin.')->group(function () {
    // Admin Guest Routes
    Route::get('/login', [AdminAuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AdminAuthController::class, 'login'])->name('login.post');

    // Admin Authenticated Routes
    Route::middleware(['admin.auth'])->group(function () {
        Route::post('/logout', [AdminAuthController::class, 'logout'])->name('logout');

        // Dashboard
        Route::get('/', [AdminDashboardController::class, 'index'])->name('dashboard');
        Route::get('/dashboard', [AdminDashboardController::class, 'index']);

        // Catalog: Products
        Route::get('/products', [AdminProductController::class, 'index'])->name('products.index');
        Route::get('/products/create', [AdminProductController::class, 'create'])->name('products.create');
        Route::post('/products', [AdminProductController::class, 'store'])->name('products.store');
        Route::get('/products/{id}/edit', [AdminProductController::class, 'edit'])->name('products.edit');
        Route::put('/products/{id}', [AdminProductController::class, 'update'])->name('products.update');
        Route::delete('/products/{id}', [AdminProductController::class, 'destroy'])->name('products.destroy');
        Route::post('/products/{id}/toggle-status', [AdminProductController::class, 'toggleStatus'])->name('products.toggle_status');

        // Catalog: Categories
        Route::get('/categories', [AdminCategoryController::class, 'index'])->name('categories.index');
        Route::get('/categories/create', [AdminCategoryController::class, 'create'])->name('categories.create');
        Route::post('/categories', [AdminCategoryController::class, 'store'])->name('categories.store');
        Route::get('/categories/{id}/edit', [AdminCategoryController::class, 'edit'])->name('categories.edit');
        Route::put('/categories/{id}', [AdminCategoryController::class, 'update'])->name('categories.update');
        Route::delete('/categories/{id}', [AdminCategoryController::class, 'destroy'])->name('categories.destroy');
        Route::post('/categories/{id}/toggle-status', [AdminCategoryController::class, 'toggleStatus'])->name('categories.toggle_status');

        // Catalog: Brands
        Route::get('/brands', [AdminBrandController::class, 'index'])->name('brands.index');
        Route::get('/brands/create', [AdminBrandController::class, 'create'])->name('brands.create');
        Route::post('/brands', [AdminBrandController::class, 'store'])->name('brands.store');
        Route::get('/brands/{id}/edit', [AdminBrandController::class, 'edit'])->name('brands.edit');
        Route::put('/brands/{id}', [AdminBrandController::class, 'update'])->name('brands.update');
        Route::delete('/brands/{id}', [AdminBrandController::class, 'destroy'])->name('brands.destroy');
        Route::post('/brands/{id}/toggle-status', [AdminBrandController::class, 'toggleStatus'])->name('brands.toggle_status');

        // Catalog: Inventory
        Route::get('/inventory', [AdminInventoryController::class, 'index'])->name('inventory.index');
        Route::post('/inventory/{productId}/update-stock', [AdminInventoryController::class, 'updateStock'])->name('inventory.update_stock');
        Route::post('/inventory/bulk-update', [AdminInventoryController::class, 'bulkStockUpdate'])->name('inventory.bulk_update');
        Route::post('/inventory/bulk-out-of-stock', [AdminInventoryController::class, 'bulkOutOfStockUpdate'])->name('inventory.bulk_out_of_stock');
        Route::get('/inventory/history', [AdminInventoryController::class, 'history'])->name('inventory.history');

        // Catalog & Tools: Product Migration
        Route::get('/product-migration', [AdminToolsController::class, 'productMigration'])->name('product_migration');

        // Sales: Orders
        Route::get('/orders', [AdminOrderController::class, 'index'])->name('orders.index');
        Route::get('/orders/{orderNumber}', [AdminOrderController::class, 'show'])->name('orders.show');
        Route::post('/orders/{id}/update-status', [AdminOrderController::class, 'updateStatus'])->name('orders.update_status');
        Route::post('/orders/{id}/update-payment-status', [AdminOrderController::class, 'updatePaymentStatus'])->name('orders.update_payment_status');
        Route::get('/orders/{orderNumber}/invoice', [AdminOrderController::class, 'printInvoice'])->name('orders.invoice');

        // Sales: Customers
        Route::get('/customers', [AdminCustomerController::class, 'index'])->name('customers.index');
        Route::get('/customers/{id}', [AdminCustomerController::class, 'show'])->name('customers.show');
        Route::post('/customers/{id}/toggle-status', [AdminCustomerController::class, 'toggleStatus'])->name('customers.toggle_status');

        // Sales: Coupons
        Route::get('/coupons', [AdminCouponController::class, 'index'])->name('coupons.index');
        Route::get('/coupons/create', [AdminCouponController::class, 'create'])->name('coupons.create');
        Route::post('/coupons', [AdminCouponController::class, 'store'])->name('coupons.store');
        Route::get('/coupons/{id}/edit', [AdminCouponController::class, 'edit'])->name('coupons.edit');
        Route::put('/coupons/{id}', [AdminCouponController::class, 'update'])->name('coupons.update');
        Route::delete('/coupons/{id}', [AdminCouponController::class, 'destroy'])->name('coupons.destroy');
        Route::post('/coupons/{id}/toggle-status', [AdminCouponController::class, 'toggleStatus'])->name('coupons.toggle_status');

        // Sales: Reports
        Route::get('/reports', [AdminReportController::class, 'index'])->name('reports.index');
        Route::get('/reports/export-sales', [AdminReportController::class, 'exportSalesCsv'])->name('reports.export_sales');

        // Content Management
        Route::get('/content/banner-slider', [AdminContentController::class, 'bannerSlider'])->name('content.banner_slider');
        Route::post('/content/banner-slider', [AdminContentController::class, 'storeBanner'])->name('content.banner_slider.store');
        Route::delete('/content/banner-slider/{id}', [AdminContentController::class, 'deleteBanner'])->name('content.banner_slider.destroy');

        Route::get('/content/promo-banners', [AdminContentController::class, 'promoBanners'])->name('content.promo_banners');
        Route::get('/content/hero-products', [AdminContentController::class, 'heroProducts'])->name('content.hero_products');

        Route::get('/content/featured-products', [AdminContentController::class, 'featuredProducts'])->name('content.featured_products');
        Route::post('/content/featured-products', [AdminContentController::class, 'updateFeaturedProducts'])->name('content.featured_products.update');

        Route::get('/content/new-arrivals', [AdminContentController::class, 'newArrivals'])->name('content.new_arrivals');
        Route::post('/content/new-arrivals', [AdminContentController::class, 'updateNewArrivals'])->name('content.new_arrivals.update');

        Route::get('/content/best-sellers', [AdminContentController::class, 'bestSellers'])->name('content.best_sellers');
        Route::post('/content/best-sellers', [AdminContentController::class, 'updateBestSellers'])->name('content.best_sellers.update');

        Route::get('/content/featured-brands', [AdminContentController::class, 'featuredBrands'])->name('content.featured_brands');
        Route::post('/content/featured-brands', [AdminContentController::class, 'updateFeaturedBrands'])->name('content.featured_brands.update');

        Route::get('/content/blog-posts', [AdminBlogController::class, 'index'])->name('content.blog_posts.index');
        Route::get('/content/blog-posts/create', [AdminBlogController::class, 'create'])->name('content.blog_posts.create');
        Route::post('/content/blog-posts', [AdminBlogController::class, 'store'])->name('content.blog_posts.store');
        Route::get('/content/blog-posts/{id}/edit', [AdminBlogController::class, 'edit'])->name('content.blog_posts.edit');
        Route::put('/content/blog-posts/{id}', [AdminBlogController::class, 'update'])->name('content.blog_posts.update');
        Route::delete('/content/blog-posts/{id}', [AdminBlogController::class, 'destroy'])->name('content.blog_posts.destroy');

        Route::get('/content/static-pages', [AdminStaticPageController::class, 'index'])->name('content.static_pages.index');
        Route::get('/content/static-pages/{id}/edit', [AdminStaticPageController::class, 'edit'])->name('content.static_pages.edit');
        Route::put('/content/static-pages/{id}', [AdminStaticPageController::class, 'update'])->name('content.static_pages.update');

        Route::get('/content/reviews', [AdminReviewController::class, 'index'])->name('content.reviews.index');
        Route::post('/content/reviews/{id}/approve', [AdminReviewController::class, 'approve'])->name('content.reviews.approve');
        Route::post('/content/reviews/{id}/reject', [AdminReviewController::class, 'reject'])->name('content.reviews.reject');
        Route::delete('/content/reviews/{id}', [AdminReviewController::class, 'destroy'])->name('content.reviews.destroy');

        // Media Management
        Route::get('/media', [AdminMediaController::class, 'index'])->name('media.index');
        Route::post('/media/upload', [AdminMediaController::class, 'upload'])->name('media.upload');
        Route::delete('/media/{id}', [AdminMediaController::class, 'destroy'])->name('media.destroy');
        Route::post('/media/{id}/convert-webp', [AdminMediaController::class, 'convertToWebp'])->name('media.convert_webp');

        // Tools
        Route::get('/tools/customer-import', [AdminToolsController::class, 'customerImport'])->name('tools.customer_import');
        Route::post('/tools/customer-import', [AdminToolsController::class, 'processCustomerImport'])->name('tools.customer_import.process');
        Route::get('/tools/bulk-product-import', [AdminToolsController::class, 'bulkProductImport'])->name('tools.bulk_product_import');
        Route::post('/tools/bulk-product-import', [AdminToolsController::class, 'processProductImport'])->name('tools.bulk_product_import.process');
        Route::get('/tools/bulk-stock-update', [AdminInventoryController::class, 'index'])->name('tools.bulk_stock_update');
        Route::get('/tools/bulk-out-of-stock-update', [AdminInventoryController::class, 'index'])->name('tools.bulk_out_of_stock_update');

        // Product Migration & Catalog Ingestion Engine (Reproducing media_1789546163752.png)
        Route::get('/product-migration', [AdminToolsController::class, 'productMigration'])->name('product_migration');
        Route::get('/tools/product-migration', [AdminToolsController::class, 'productMigration'])->name('tools.product_migration');
        Route::post('/product-migration/start-scraper', [AdminToolsController::class, 'startScraper'])->name('product_migration.start');
        Route::post('/product-migration/repair-images', [AdminToolsController::class, 'repairImages'])->name('product_migration.repair_images');
        Route::post('/product-migration/repair-categories', [AdminToolsController::class, 'repairCategories'])->name('product_migration.repair_categories');
        Route::post('/product-migration/refresh-history', [AdminToolsController::class, 'refreshHistory'])->name('product_migration.refresh_history');

        // Settings
        Route::get('/settings/site-settings', [AdminSettingsController::class, 'siteSettings'])->name('settings.site_settings');
        Route::post('/settings/site-settings', [AdminSettingsController::class, 'updateSiteSettings'])->name('settings.site_settings.update');

        Route::get('/settings/site-manager', [AdminSettingsController::class, 'siteManager'])->name('settings.site_manager');

        Route::get('/settings/payment-settings', [AdminSettingsController::class, 'paymentSettings'])->name('settings.payment_settings');
        Route::post('/settings/payment-settings', [AdminSettingsController::class, 'updatePaymentSettings'])->name('settings.payment_settings.update');

        Route::get('/settings/seo-manager', [AdminSettingsController::class, 'seoManager'])->name('settings.seo_manager');
        Route::post('/settings/seo-manager', [AdminSettingsController::class, 'updateSeoSettings'])->name('settings.seo_manager.update');

        Route::get('/settings/email-settings', [AdminSettingsController::class, 'emailSettings'])->name('settings.email_settings');
        Route::post('/settings/email-settings', [AdminSettingsController::class, 'updateEmailSettings'])->name('settings.email_settings.update');

        Route::get('/settings/delivery-settings', [AdminSettingsController::class, 'deliverySettings'])->name('settings.delivery_settings');
        Route::post('/settings/delivery-settings', [AdminSettingsController::class, 'updateDeliverySettings'])->name('settings.delivery_settings.update');

        Route::get('/settings/backup-restore', [AdminSettingsController::class, 'backupRestore'])->name('settings.backup_restore');
        Route::post('/settings/backup-restore/generate', [AdminSettingsController::class, 'generateBackup'])->name('settings.backup_restore.generate');
        Route::get('/settings/backup-restore/download/{filename}', [AdminSettingsController::class, 'downloadBackup'])->name('settings.backup_restore.download');
        Route::delete('/settings/backup-restore/delete/{filename}', [AdminSettingsController::class, 'deleteBackup'])->name('settings.backup_restore.delete');

        Route::get('/settings/help-center', [AdminSettingsController::class, 'helpCenter'])->name('settings.help_center');

        // Account
        Route::get('/account/profile', [AdminProfileController::class, 'edit'])->name('account.profile');
        Route::put('/account/profile', [AdminProfileController::class, 'update'])->name('account.profile.update');
        Route::put('/account/change-password', [AdminProfileController::class, 'changePassword'])->name('account.password.update');

        // Route Name Compatibility Aliases (Matching all Blade view route() invocations)
        // Orders
        Route::post('/orders/{id}/status', [AdminOrderController::class, 'updateStatus'])->name('orders.status');
        Route::post('/orders/{id}/payment-status', [AdminOrderController::class, 'updatePaymentStatus'])->name('orders.payment_status');

        // Inventory
        Route::post('/inventory/{productId}/update', [AdminInventoryController::class, 'updateStock'])->name('inventory.update');

        // Reports
        Route::get('/reports-alias', [AdminReportController::class, 'index'])->name('reports');
        Route::get('/reports/export-csv', [AdminReportController::class, 'exportSalesCsv'])->name('reports.export_csv');

        // Banners
        Route::post('/content/banners-store', [AdminContentController::class, 'storeBanner'])->name('banners.store');
        Route::delete('/content/banners-destroy/{id}', [AdminContentController::class, 'deleteBanner'])->name('banners.destroy');

        // Curation
        Route::post('/content/featured-products-alias', [AdminContentController::class, 'updateFeaturedProducts'])->name('featured_products.update');
        Route::post('/content/new-arrivals-alias', [AdminContentController::class, 'updateNewArrivals'])->name('new_arrivals.update');
        Route::post('/content/best-sellers-alias', [AdminContentController::class, 'updateBestSellers'])->name('bestsellers.update');
        Route::post('/content/featured-brands-alias', [AdminContentController::class, 'updateFeaturedBrands'])->name('featured_brands.update');

        // Blog
        Route::get('/content/blog-list', [AdminBlogController::class, 'index'])->name('blog.index');
        Route::get('/content/blog-create', [AdminBlogController::class, 'create'])->name('blog.create');
        Route::post('/content/blog-store', [AdminBlogController::class, 'store'])->name('blog.store');
        Route::get('/content/blog-edit/{id}', [AdminBlogController::class, 'edit'])->name('blog.edit');
        Route::put('/content/blog-update/{id}', [AdminBlogController::class, 'update'])->name('blog.update');
        Route::delete('/content/blog-destroy/{id}', [AdminBlogController::class, 'destroy'])->name('blog.destroy');

        // Static Pages
        Route::get('/content/static-pages-list', [AdminStaticPageController::class, 'index'])->name('static_pages.index');
        Route::get('/content/static-pages-edit/{id}', [AdminStaticPageController::class, 'edit'])->name('static_pages.edit');
        Route::put('/content/static-pages-update/{id}', [AdminStaticPageController::class, 'update'])->name('static_pages.update');

        // Reviews
        Route::post('/content/reviews-approve/{id}', [AdminReviewController::class, 'approve'])->name('reviews.approve');
        Route::post('/content/reviews-reject/{id}', [AdminReviewController::class, 'reject'])->name('reviews.reject');
        Route::delete('/content/reviews-destroy/{id}', [AdminReviewController::class, 'destroy'])->name('reviews.destroy');

        // Tools & Imports
        Route::get('/tools/customer-import-alias', [AdminToolsController::class, 'customerImport'])->name('customer_import');
        Route::post('/tools/customer-import-process', [AdminToolsController::class, 'processCustomerImport'])->name('customer_import.process');
        Route::get('/tools/bulk-product-import-alias', [AdminToolsController::class, 'bulkProductImport'])->name('bulk_product_import');
        Route::post('/tools/bulk-product-import-process', [AdminToolsController::class, 'processProductImport'])->name('bulk_product_import.process');

        // Settings Updates
        Route::post('/settings/site-settings-alias', [AdminSettingsController::class, 'updateSiteSettings'])->name('settings.site.update');
        Route::post('/settings/payment-settings-alias', [AdminSettingsController::class, 'updatePaymentSettings'])->name('settings.payment.update');
        Route::post('/settings/delivery-settings-alias', [AdminSettingsController::class, 'updateDeliverySettings'])->name('settings.delivery.update');
        Route::post('/settings/seo-manager-alias', [AdminSettingsController::class, 'updateSeoSettings'])->name('settings.seo.update');
        Route::post('/settings/email-settings-alias', [AdminSettingsController::class, 'updateEmailSettings'])->name('settings.email.update');

        // Backup
        Route::post('/settings/backup-generate', [AdminSettingsController::class, 'generateBackup'])->name('settings.backup.generate');
        Route::get('/settings/backup-download/{filename}', [AdminSettingsController::class, 'downloadBackup'])->name('settings.backup.download');
        Route::delete('/settings/backup-delete/{filename}', [AdminSettingsController::class, 'deleteBackup'])->name('settings.backup.delete');

        // Account Profile
        Route::put('/account/profile-alias', [AdminProfileController::class, 'update'])->name('profile.update');
        Route::put('/account/change-password-alias', [AdminProfileController::class, 'changePassword'])->name('profile.password');
    });
});
