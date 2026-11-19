<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use App\Models\Admin;
use App\Models\User;
use App\Models\Address;
use App\Models\Category;
use App\Models\Brand;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Models\ProductImage;
use App\Models\Banner;
use App\Models\Coupon;
use App\Models\BlogPost;
use App\Models\StaticPage;
use App\Models\Setting;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Payment;
use App\Models\Review;
use App\Models\ImportJob;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. SETTINGS
        $settings = [
            'store_name' => 'ApexStore',
            'store_tagline' => 'Next-Gen Premium E-Commerce Platform',
            'store_email' => 'support@ecommerce.test',
            'store_phone' => '+91 98765 43210',
            'store_address' => '101 Tech Boulevard, Bandra Kurla Complex, Mumbai, MH 400051, India',
            'currency_symbol' => '₹',
            'currency_code' => 'INR',
            'shipping_fee' => '99.00',
            'free_shipping_threshold' => '999.00',
            'estimated_delivery_days' => '3-5 Business Days',
            'enable_cod' => '1',
            'razorpay_mode' => 'test',
            'razorpay_key_id' => 'rzp_test_51K9vQ4mZ8Qwer',
            'razorpay_key_secret' => '9a8b7c6d5e4f3a2b1c0d9e8f',
            'meta_title' => 'ApexStore - Premier Online Shopping Destination',
            'meta_description' => 'Discover top tier electronics, smart gadgets, audio, and fashion with instant Razorpay checkout and express delivery across India.',
            'meta_keywords' => 'ecommerce, shopping, headphones, smartphones, laptops, fashion, electronics',
            'social_facebook' => 'https://facebook.com/apexstore',
            'social_instagram' => 'https://instagram.com/apexstore',
            'social_twitter' => 'https://twitter.com/apexstore',
        ];

        foreach ($settings as $key => $val) {
            Setting::set($key, $val);
        }

        // 2. ADMIN USERS
        $admin = Admin::firstOrCreate(['email' => 'admin@ecommerce.test'], [
            'name' => 'Super Administrator',
            'phone' => '+91 98765 00001',
            'password' => Hash::make('Admin@12345'),
            'role' => 'super_admin',
            'is_active' => true,
        ]);

        $staff = Admin::firstOrCreate(['email' => 'staff@ecommerce.test'], [
            'name' => 'Store Operations Manager',
            'phone' => '+91 98765 00002',
            'password' => Hash::make('Staff@12345'),
            'role' => 'staff',
            'is_active' => true,
        ]);

        // 3. CUSTOMER USERS
        $customer = User::firstOrCreate(['email' => 'customer@ecommerce.test'], [
            'name' => 'Rahul Sharma',
            'phone' => '+91 98200 12345',
            'password' => Hash::make('Customer@12345'),
            'email_verified_at' => now(),
            'is_active' => true,
        ]);

        $customer2 = User::firstOrCreate(['email' => 'priya.patel@ecommerce.test'], [
            'name' => 'Priya Patel',
            'phone' => '+91 98300 54321',
            'password' => Hash::make('Customer@12345'),
            'email_verified_at' => now(),
            'is_active' => true,
        ]);

        // Saved Addresses for Customer
        Address::firstOrCreate(['user_id' => $customer->id, 'is_default' => true], [
            'full_name' => 'Rahul Sharma',
            'phone' => '+91 98200 12345',
            'type' => 'home',
            'address_line1' => 'Flat 402, Sunshine Heights',
            'address_line2' => 'Near Central Park, Andheri West',
            'city' => 'Mumbai',
            'state' => 'Maharashtra',
            'postal_code' => '400053',
            'country' => 'India',
        ]);

        Address::firstOrCreate(['user_id' => $customer->id, 'type' => 'office'], [
            'full_name' => 'Rahul Sharma (Office)',
            'phone' => '+91 98200 12345',
            'type' => 'office',
            'address_line1' => 'Level 8, Apex Tech Hub, Cyber City',
            'address_line2' => 'Tower B',
            'city' => 'Mumbai',
            'state' => 'Maharashtra',
            'postal_code' => '400051',
            'country' => 'India',
            'is_default' => false,
        ]);

        // 4. BRANDS
        $brandsData = [
            ['name' => 'Apple', 'slug' => 'apple', 'website' => 'https://apple.com', 'is_featured' => true],
            ['name' => 'Sony', 'slug' => 'sony', 'website' => 'https://sony.com', 'is_featured' => true],
            ['name' => 'Samsung', 'slug' => 'samsung', 'website' => 'https://samsung.com', 'is_featured' => true],
            ['name' => 'Bose', 'slug' => 'bose', 'website' => 'https://bose.com', 'is_featured' => true],
            ['name' => 'Dell', 'slug' => 'dell', 'website' => 'https://dell.com', 'is_featured' => true],
            ['name' => 'Logitech', 'slug' => 'logitech', 'website' => 'https://logitech.com', 'is_featured' => false],
            ['name' => 'Nike', 'slug' => 'nike', 'website' => 'https://nike.com', 'is_featured' => true],
            ['name' => 'Adidas', 'slug' => 'adidas', 'website' => 'https://adidas.com', 'is_featured' => false],
        ];

        $brands = [];
        foreach ($brandsData as $b) {
            $brands[$b['slug']] = Brand::firstOrCreate(['slug' => $b['slug']], array_merge($b, ['is_active' => true]));
        }

        // 5. CATEGORIES
        $categoriesData = [
            ['name' => 'Electronics', 'slug' => 'electronics', 'icon' => 'fa-solid fa-laptop', 'sort_order' => 1],
            ['name' => 'Audio & Headphones', 'slug' => 'audio-headphones', 'icon' => 'fa-solid fa-headphones', 'sort_order' => 2],
            ['name' => 'Smartphones & Tablets', 'slug' => 'smartphones', 'icon' => 'fa-solid fa-mobile-screen', 'sort_order' => 3],
            ['name' => 'Computers & Accessories', 'slug' => 'computers', 'icon' => 'fa-solid fa-computer', 'sort_order' => 4],
            ['name' => 'Smart Wearables', 'slug' => 'wearables', 'icon' => 'fa-solid fa-stopwatch', 'sort_order' => 5],
            ['name' => 'Fashion & Lifestyle', 'slug' => 'fashion', 'icon' => 'fa-solid fa-shirt', 'sort_order' => 6],
        ];

        $categories = [];
        foreach ($categoriesData as $c) {
            $categories[$c['slug']] = Category::firstOrCreate(['slug' => $c['slug']], array_merge($c, [
                'is_active' => true,
                'description' => "Explore premium {$c['name']} with exclusive offers and nationwide delivery."
            ]));
        }

        // 6. PRODUCTS (Rich realistic catalog)
        $productsData = [
            [
                'name' => 'Sony WH-1000XM5 Wireless Noise Cancelling Headphones',
                'slug' => 'sony-wh-1000xm5-wireless-headphones',
                'sku' => 'SONY-WH1000XM5-BLK',
                'category_slug' => 'audio-headphones',
                'brand_slug' => 'sony',
                'price' => 34990.00,
                'sale_price' => 29990.00,
                'discount_percent' => 14,
                'stock' => 35,
                'is_featured' => true,
                'is_bestseller' => true,
                'is_new_arrival' => false,
                'short_description' => 'Industry-leading noise canceling with two processors and 8 microphones for unparalleled quietness and audio purity.',
                'description' => "The Sony WH-1000XM5 headphones rewrite the rules for distraction-free listening. Two processors control 8 microphones for unprecedented noise cancellation and exceptional call quality. With a newly developed driver, DSEE – Extreme and Hi-Res audio support the WH-1000XM5 headphones provide awe-inspiring audio quality.\n\nKey Highlights:\n- Auto NC Optimizer automatically optimizes based on wearing conditions.\n- Up to 30-hour battery life with quick charging (3 min charge for 3 hours playback).\n- Ultra-comfortable, lightweight design with soft fit leather.",
                'image_url' => 'https://images.unsplash.com/photo-1505740420928-5e560c06d30e?w=800&q=80',
                'variants' => [
                    ['color' => 'Black', 'size' => 'Standard', 'sku' => 'SONY-WH1000XM5-BLK', 'price' => 29990.00, 'stock' => 20],
                    ['color' => 'Silver', 'size' => 'Standard', 'sku' => 'SONY-WH1000XM5-SLV', 'price' => 29990.00, 'stock' => 15],
                ]
            ],
            [
                'name' => 'Apple iPhone 16 Pro Max 256GB Titanium',
                'slug' => 'apple-iphone-16-pro-max-256gb',
                'sku' => 'APL-IP16PM-256-DT',
                'category_slug' => 'smartphones',
                'brand_slug' => 'apple',
                'price' => 154900.00,
                'sale_price' => 144900.00,
                'discount_percent' => 6,
                'stock' => 18,
                'is_featured' => true,
                'is_bestseller' => true,
                'is_new_arrival' => true,
                'short_description' => 'Forged in grade 5 titanium with the powerful A18 Pro chip, 48MP Fusion camera system, and Camera Control.',
                'description' => "iPhone 16 Pro Max. Built for Apple Intelligence. Featuring a stunning titanium design. Camera Control. 4K 120 fps Dolby Vision. And the A18 Pro chip that delivers tremendous efficiency and power.\n\nSpecs:\n- 6.9-inch Super Retina XDR display with ProMotion\n- Strong and light titanium with textured matte glass back\n- Advanced 48MP Fusion camera with 5x Telephoto zoom\n- All-day battery life with up to 33 hours video playback.",
                'image_url' => 'https://images.unsplash.com/photo-1695048133142-1a20484d2569?w=800&q=80',
                'variants' => [
                    ['color' => 'Desert Titanium', 'size' => '256GB', 'sku' => 'APL-IP16PM-256-DT', 'price' => 144900.00, 'stock' => 8],
                    ['color' => 'Natural Titanium', 'size' => '256GB', 'sku' => 'APL-IP16PM-256-NT', 'price' => 144900.00, 'stock' => 10],
                ]
            ],
            [
                'name' => 'Apple MacBook Pro 14" M3 Pro 18GB 512GB Space Black',
                'slug' => 'apple-macbook-pro-14-m3-pro',
                'sku' => 'APL-MBP14-M3P-SB',
                'category_slug' => 'computers',
                'brand_slug' => 'apple',
                'price' => 219900.00,
                'sale_price' => 199900.00,
                'discount_percent' => 9,
                'stock' => 12,
                'is_featured' => true,
                'is_bestseller' => false,
                'is_new_arrival' => true,
                'short_description' => 'The M3 Pro chip powers monstrous performance for extreme workflows with a Liquid Retina XDR display.',
                'description' => "MacBook Pro blasts forward with M3 Pro, an extremely advanced chip that brings serious performance and capability for demanding workflows.\n\nHighlights:\n- Up to 18 hours of battery life.\n- Brilliant Liquid Retina XDR display with 1,000 nits sustained brightness.\n- Advanced camera and audio: 1080p FaceTime HD camera, studio-quality three-mic array.",
                'image_url' => 'https://images.unsplash.com/photo-1517336714731-489689fd1ca8?w=800&q=80',
                'variants' => [
                    ['color' => 'Space Black', 'size' => '512GB SSD', 'sku' => 'APL-MBP14-M3P-SB', 'price' => 199900.00, 'stock' => 12],
                ]
            ],
            [
                'name' => 'Bose QuietComfort Ultra Wireless Earbuds',
                'slug' => 'bose-quietcomfort-ultra-earbuds',
                'sku' => 'BOSE-QCU-EAR-BLK',
                'category_slug' => 'audio-headphones',
                'brand_slug' => 'bose',
                'price' => 27900.00,
                'sale_price' => 24900.00,
                'discount_percent' => 11,
                'stock' => 28,
                'is_featured' => false,
                'is_bestseller' => true,
                'is_new_arrival' => true,
                'short_description' => 'World-class noise cancellation, breakthrough spatialized audio, and CustomTune technology.',
                'description' => "Bose QuietComfort Ultra Earbuds offer the ultimate wireless earbud experience. Breakthrough spatialized audio makes your music feel more immersive than ever before. CustomTune technology shapes audio to your unique ear canal.",
                'image_url' => 'https://images.unsplash.com/photo-1590658268037-6bf12165a8df?w=800&q=80',
                'variants' => [
                    ['color' => 'Black', 'size' => 'Standard', 'sku' => 'BOSE-QCU-EAR-BLK', 'price' => 24900.00, 'stock' => 15],
                    ['color' => 'White Smoke', 'size' => 'Standard', 'sku' => 'BOSE-QCU-EAR-WS', 'price' => 24900.00, 'stock' => 13],
                ]
            ],
            [
                'name' => 'Samsung Galaxy S24 Ultra 5G 256GB Titanium Gray',
                'slug' => 'samsung-galaxy-s24-ultra-5g',
                'sku' => 'SAM-S24U-256-GRY',
                'category_slug' => 'smartphones',
                'brand_slug' => 'samsung',
                'price' => 139999.00,
                'sale_price' => 129999.00,
                'discount_percent' => 7,
                'stock' => 22,
                'is_featured' => true,
                'is_bestseller' => true,
                'is_new_arrival' => false,
                'short_description' => 'Galaxy AI is here. Epic titanium shield, 200MP camera resolution, built-in S Pen, and Snapdragon 8 Gen 3.',
                'description' => "Meet Galaxy S24 Ultra, the ultimate form of Galaxy Ultra with a new titanium exterior and a 6.8-inch flat display. With Galaxy AI, search like never before, get quick language translations on a call, and turn voice recordings into summaries.",
                'image_url' => 'https://images.unsplash.com/photo-1610945265064-0e34e5519bbf?w=800&q=80',
                'variants' => [
                    ['color' => 'Titanium Gray', 'size' => '256GB', 'sku' => 'SAM-S24U-256-GRY', 'price' => 129999.00, 'stock' => 12],
                    ['color' => 'Titanium Black', 'size' => '256GB', 'sku' => 'SAM-S24U-256-BLK', 'price' => 129999.00, 'stock' => 10],
                ]
            ],
            [
                'name' => 'Apple Watch Series 10 GPS 46mm Jet Black',
                'slug' => 'apple-watch-series-10-gps-46mm',
                'sku' => 'APL-WAT10-46-JB',
                'category_slug' => 'wearables',
                'brand_slug' => 'apple',
                'price' => 52900.00,
                'sale_price' => 49900.00,
                'discount_percent' => 6,
                'stock' => 30,
                'is_featured' => true,
                'is_bestseller' => false,
                'is_new_arrival' => true,
                'short_description' => 'Thinnest Apple Watch ever with our biggest display and new sleep apnea notifications.',
                'description' => "Series 10 is a milestone in the history of Apple Watch. It features our largest and most advanced display yet, showing more information on screen than ever. With Apple Watch’s first wide-angle OLED display, the screen is brighter when viewed from an angle.",
                'image_url' => 'https://images.unsplash.com/photo-1523275335684-37898b6baf30?w=800&q=80',
                'variants' => [
                    ['color' => 'Jet Black', 'size' => '46mm', 'sku' => 'APL-WAT10-46-JB', 'price' => 49900.00, 'stock' => 30],
                ]
            ],
            [
                'name' => 'Dell XPS 16 Laptop Intel Core Ultra 7 32GB 1TB RTX 4060',
                'slug' => 'dell-xps-16-intel-core-ultra-7',
                'sku' => 'DELL-XPS16-U7-1TB',
                'category_slug' => 'computers',
                'brand_slug' => 'dell',
                'price' => 275000.00,
                'sale_price' => 249990.00,
                'discount_percent' => 9,
                'stock' => 8,
                'is_featured' => false,
                'is_bestseller' => false,
                'is_new_arrival' => true,
                'short_description' => 'Unleash peak creativity with the sleek 16.3" 4K OLED InfinityEdge display and Intel AI Boost.',
                'description' => "The Dell XPS 16 brings your creative ideas to life. Powered by Intel Core Ultra processors with built-in AI acceleration, coupled with NVIDIA GeForce RTX 40-Series graphics in a precision-crafted CNC aluminum chassis.",
                'image_url' => 'https://images.unsplash.com/photo-1593642632823-8f785ba67e45?w=800&q=80',
                'variants' => [
                    ['color' => 'Platinum', 'size' => '1TB SSD', 'sku' => 'DELL-XPS16-U7-1TB', 'price' => 249990.00, 'stock' => 8],
                ]
            ],
            [
                'name' => 'Logitech MX Master 3S Performance Wireless Mouse',
                'slug' => 'logitech-mx-master-3s-wireless-mouse',
                'sku' => 'LOGI-MXM3S-GRY',
                'category_slug' => 'computers',
                'brand_slug' => 'logitech',
                'price' => 10995.00,
                'sale_price' => 8995.00,
                'discount_percent' => 18,
                'stock' => 45,
                'is_featured' => true,
                'is_bestseller' => true,
                'is_new_arrival' => false,
                'short_description' => 'Quiet Clicks, 8K DPI track-on-glass sensor, and MagSpeed electromagnetic scrolling.',
                'description' => "Meet MX Master 3S – an iconic mouse remastered for ultimate tactility, performance, and flow. Quiet Click buttons deliver a satisfying soft click feel with 90% less click noise.",
                'image_url' => 'https://images.unsplash.com/photo-1615663245857-ac93bb7c39e7?w=800&q=80',
                'variants' => [
                    ['color' => 'Space Gray', 'size' => 'Standard', 'sku' => 'LOGI-MXM3S-GRY', 'price' => 8995.00, 'stock' => 25],
                    ['color' => 'Pale Gray', 'size' => 'Standard', 'sku' => 'LOGI-MXM3S-PLG', 'price' => 8995.00, 'stock' => 20],
                ]
            ],
            [
                'name' => 'Sony PlayStation 5 Slim Digital Console 1TB',
                'slug' => 'sony-playstation-5-slim-digital',
                'sku' => 'SONY-PS5-SLIM-DIG',
                'category_slug' => 'electronics',
                'brand_slug' => 'sony',
                'price' => 49990.00,
                'sale_price' => 44990.00,
                'discount_percent' => 10,
                'stock' => 14,
                'is_featured' => true,
                'is_bestseller' => true,
                'is_new_arrival' => false,
                'short_description' => 'Slim design packing immense gaming power with 1TB SSD storage and ultra-high speed loading.',
                'description' => "Experience lightning-fast loading with an ultra-high speed SSD, deeper immersion with haptic feedback, adaptive triggers, and 3D Audio, and an all-new generation of incredible PlayStation games.",
                'image_url' => 'https://images.unsplash.com/photo-1606813907291-d86efa9b94db?w=800&q=80',
                'variants' => [
                    ['color' => 'White', 'size' => '1TB', 'sku' => 'SONY-PS5-SLIM-DIG', 'price' => 44990.00, 'stock' => 14],
                ]
            ],
            [
                'name' => 'Nike Air Zoom Pegasus 40 Running Shoes',
                'slug' => 'nike-air-zoom-pegasus-40-running-shoes',
                'sku' => 'NIKE-PEG40-BLK-9',
                'category_slug' => 'fashion',
                'brand_slug' => 'nike',
                'price' => 11995.00,
                'sale_price' => 10495.00,
                'discount_percent' => 13,
                'stock' => 40,
                'is_featured' => false,
                'is_bestseller' => true,
                'is_new_arrival' => false,
                'short_description' => 'A springy ride for every run, familiar feel that is comfortable around sensitive areas like arches and toes.',
                'description' => "A springy ride for any run, the Peg's familiar, just-for-you feel returns to help you accomplish your goals. This milestone version has the same responsiveness you love, but with improved comfort in sensitive areas.",
                'image_url' => 'https://images.unsplash.com/photo-1542291026-7eec264c27ff?w=800&q=80',
                'variants' => [
                    ['color' => 'Black / White', 'size' => 'UK 8', 'sku' => 'NIKE-PEG40-BLK-8', 'price' => 10495.00, 'stock' => 10],
                    ['color' => 'Black / White', 'size' => 'UK 9', 'sku' => 'NIKE-PEG40-BLK-9', 'price' => 10495.00, 'stock' => 15],
                    ['color' => 'Black / White', 'size' => 'UK 10', 'sku' => 'NIKE-PEG40-BLK-10', 'price' => 10495.00, 'stock' => 15],
                ]
            ],
        ];

        foreach ($productsData as $pd) {
            $cat = $categories[$pd['category_slug']] ?? null;
            $brd = $brands[$pd['brand_slug']] ?? null;

            $product = Product::firstOrCreate(['slug' => $pd['slug']], [
                'name' => $pd['name'],
                'sku' => $pd['sku'],
                'category_id' => $cat ? $cat->id : null,
                'brand_id' => $brd ? $brd->id : null,
                'price' => $pd['price'],
                'sale_price' => $pd['sale_price'],
                'discount_percent' => $pd['discount_percent'],
                'stock' => $pd['stock'],
                'low_stock_threshold' => 5,
                'short_description' => $pd['short_description'],
                'description' => $pd['description'],
                'is_active' => true,
                'is_featured' => $pd['is_featured'],
                'is_bestseller' => $pd['is_bestseller'],
                'is_new_arrival' => $pd['is_new_arrival'],
            ]);

            // Save Product Image
            ProductImage::firstOrCreate(['product_id' => $product->id, 'is_primary' => true], [
                'image_path' => $pd['image_url'],
                'sort_order' => 0,
            ]);

            // Save Variants
            if (isset($pd['variants'])) {
                foreach ($pd['variants'] as $v) {
                    ProductVariant::firstOrCreate(['sku' => $v['sku']], [
                        'product_id' => $product->id,
                        'color' => $v['color'] ?? null,
                        'size' => $v['size'] ?? null,
                        'price' => $v['price'],
                        'stock' => $v['stock'],
                        'is_active' => true,
                    ]);
                }
            }
        }

        // 7. HERO & PROMO BANNERS
        Banner::firstOrCreate(['title' => 'The Future of Sound'], [
            'subtitle' => 'Sony WH-1000XM5 & Bose Ultra Earbuds starting at ₹24,900',
            'button_text' => 'Shop Audio Gear',
            'link_url' => '/shop?category=audio-headphones',
            'image_path' => 'https://images.unsplash.com/photo-1546435770-a3e426bf472b?w=1920&q=80',
            'position' => 'hero_slider',
            'sort_order' => 1,
            'is_active' => true,
        ]);

        Banner::firstOrCreate(['title' => 'Titanium Masterpiece'], [
            'subtitle' => 'iPhone 16 Pro Max with A18 Pro Chip. In Stock Now.',
            'button_text' => 'Order Today',
            'link_url' => '/shop?category=smartphones',
            'image_path' => 'https://images.unsplash.com/photo-1511707171634-5f897ff02aa9?w=1920&q=80',
            'position' => 'hero_slider',
            'sort_order' => 2,
            'is_active' => true,
        ]);

        Banner::firstOrCreate(['title' => 'Next-Gen Workspace Gear'], [
            'subtitle' => 'MacBook Pro, XPS 16 & Logitech MX Master Productivity Tools',
            'button_text' => 'Upgrade Setup',
            'link_url' => '/shop?category=computers',
            'image_path' => 'https://images.unsplash.com/photo-1527443224154-c4a3942d3acf?w=1920&q=80',
            'position' => 'hero_slider',
            'sort_order' => 3,
            'is_active' => true,
        ]);

        // 3 Promo Banners
        Banner::firstOrCreate(['title' => 'Gaming Consoles'], [
            'subtitle' => 'PS5 Slim & Accessories',
            'link_url' => '/shop?category=electronics',
            'image_path' => 'https://images.unsplash.com/photo-1607604276583-eef5d076aa5f?w=600&q=80',
            'position' => 'promo_banner',
            'sort_order' => 1,
            'is_active' => true,
        ]);

        Banner::firstOrCreate(['title' => 'Active Smartwatches'], [
            'subtitle' => 'Up to 15% Cashback',
            'link_url' => '/shop?category=wearables',
            'image_path' => 'https://images.unsplash.com/photo-1508685096489-7aacd43bd3b1?w=600&q=80',
            'position' => 'promo_banner',
            'sort_order' => 2,
            'is_active' => true,
        ]);

        Banner::firstOrCreate(['title' => 'Running & Athletics'], [
            'subtitle' => 'Nike Pegasus 40 Collection',
            'link_url' => '/shop?category=fashion',
            'image_path' => 'https://images.unsplash.com/photo-1556906781-9a412961c28c?w=600&q=80',
            'position' => 'promo_banner',
            'sort_order' => 3,
            'is_active' => true,
        ]);

        // 8. COUPONS
        Coupon::firstOrCreate(['code' => 'WELCOME10'], [
            'type' => 'percentage',
            'value' => 10.00,
            'min_order_amount' => 500.00,
            'max_discount' => 1000.00,
            'usage_limit' => 500,
            'per_user_limit' => 1,
            'is_active' => true,
            'starts_at' => now()->subDays(10),
            'expires_at' => now()->addMonths(6),
        ]);

        Coupon::firstOrCreate(['code' => 'FLAT500'], [
            'type' => 'fixed',
            'value' => 500.00,
            'min_order_amount' => 2500.00,
            'usage_limit' => 200,
            'per_user_limit' => 1,
            'is_active' => true,
            'starts_at' => now()->subDays(10),
            'expires_at' => now()->addMonths(3),
        ]);

        // 9. BLOG ARTICLES
        BlogPost::firstOrCreate(['slug' => 'choosing-the-best-noise-cancelling-headphones-in-2026'], [
            'title' => 'Sony WH-1000XM5 vs Bose QC Ultra: Which One Should You Buy in 2026?',
            'author_id' => $admin->id,
            'excerpt' => 'A comprehensive deep-dive into active noise cancellation, soundstage clarity, microphone call isolation, and battery stamina.',
            'content' => "When it comes to top-tier wireless audio headphones, two heavyweights dominate: the Sony WH-1000XM5 and the Bose QuietComfort Ultra.\n\n### 1. Active Noise Cancellation\nSony utilizes its V1 and QN1 dual-chip architecture to dynamically silence background commuter train rumblings and speech chatter. Bose, on the other hand, excels at isolating sudden high-frequency bursts with its CustomTune acoustic chamber calibration.\n\n### 2. Audio Performance & Codecs\nIf you listen to lossless high-resolution tracks on Android or dedicated music players, Sony's LDAC support gives it an edge in raw fidelity. However, Bose's proprietary Spatial Audio creates an expansive 3D audio sphere that works seamlessly across all devices.\n\n### Conclusion\nFor frequent long-haul flyers and office workers, both offer masterclass comfort. If custom EQ and battery stamina matter most, pick Sony. If comfort and immersive spatial mode are your priority, choose Bose.",
            'is_published' => true,
            'published_at' => now()->subDays(4),
        ]);

        BlogPost::firstOrCreate(['slug' => 'top-5-productivity-accessories-for-remote-work'], [
            'title' => 'Top 5 Essential Tech Accessories for Every Remote Work Desk',
            'author_id' => $staff->id,
            'excerpt' => 'Supercharge your daily workflow with these ergonomic, high-performance peripherals and workstation additions.',
            'content' => "Working from home requires tools that eliminate strain while multiplying your output.\n\n1. **Logitech MX Master 3S**: Electromagnetic scrolling and 8K DPI track-on-glass sensor make navigation effortless.\n2. **Ergonomic Monitor Arm**: Keeps your display at eye level, saving your neck and posture.\n3. **Active Noise Cancelling Earbuds**: Stay focused during back-to-back virtual standups.\n4. **Braided USB-C Power Hub**: Consolidates multiple chargers into one tidy cable.\n5. **Mechanical Keyboard**: Satisfying tactile response for fast, fatigue-free typing.",
            'is_published' => true,
            'published_at' => now()->subDays(8),
        ]);

        // 10. STATIC PAGES
        $pages = [
            [
                'title' => 'About Us',
                'slug' => 'about',
                'content' => "<h3>About ApexStore</h3><p>Welcome to <strong>ApexStore</strong>, your premier online destination for authentic technology, consumer electronics, and lifestyle products. Founded with a mission to bring world-class hardware directly to tech enthusiasts and discerning buyers across India, we pride ourselves on rigorous product curation, transparent pricing, and rapid delivery.</p><p>Every product sold on ApexStore is 100% genuine and backed by official manufacturer warranties. We are proud to partner with leading global brands including Apple, Sony, Samsung, Bose, and Dell.</p>",
            ],
            [
                'title' => 'Privacy Policy',
                'slug' => 'privacy',
                'content' => "<h3>Privacy Policy</h3><p>At ApexStore, your privacy and data security are our top priorities. We collect only necessary personal data required to process orders, verify payments through secure gateways like Razorpay, and arrange doorstep logistics.</p><p>We never sell, rent, or lease your private information to third-party marketing brokers. All financial card and UPI credentials are tokenized directly through RBI-compliant secure payment providers.</p>",
            ],
            [
                'title' => 'Terms & Conditions',
                'slug' => 'terms',
                'content' => "<h3>Terms & Conditions</h3><p>By browsing, accessing, or placing an order on ApexStore, you agree to abide by our standard terms of service. Orders are subject to stock availability and validation of payment credentials.</p>",
            ],
            [
                'title' => 'Return & Refund Policy',
                'slug' => 'returns',
                'content' => "<h3>Return & Replacement Policy</h3><p>We offer a hassle-free 7-day replacement guarantee for any defective or transit-damaged items. To initiate a return, navigate to your Customer Dashboard or contact our support desk.</p>",
            ],
            [
                'title' => 'Shipping & Delivery Policy',
                'slug' => 'shipping',
                'content' => "<h3>Shipping Guidelines</h3><p>Orders are dispatched within 24 hours from our Mumbai fulfillment center. Standard delivery timeframe is 3 to 5 business days across all serviceable Indian pincodes. Free shipping applies to all orders with subtotal above ₹999.</p>",
            ],
        ];

        foreach ($pages as $p) {
            StaticPage::firstOrCreate(['slug' => $p['slug']], [
                'title' => $p['title'],
                'content' => $p['content'],
                'is_active' => true,
            ]);
        }

        // 11. SAMPLE ORDERS & PAYMENTS (To demonstrate analytics, orders list, invoice & tracking)
        $p1 = Product::where('slug', 'sony-wh-1000xm5-wireless-headphones')->first();
        $p2 = Product::where('slug', 'apple-watch-series-10-gps-46mm')->first();

        if ($p1 && $p2) {
            // Order 1: Delivered (Paid via Razorpay)
            $order1 = Order::firstOrCreate(['order_number' => 'ORD-2026-9001'], [
                'user_id' => $customer->id,
                'status' => 'delivered',
                'payment_method' => 'razorpay',
                'payment_status' => 'paid',
                'subtotal' => 29990.00,
                'shipping_fee' => 0.00,
                'discount_amount' => 500.00,
                'total_amount' => 29490.00,
                'coupon_code' => 'FLAT500',
                'shipping_address' => [
                    'full_name' => 'Rahul Sharma',
                    'phone' => '+91 98200 12345',
                    'email' => 'customer@ecommerce.test',
                    'address_line1' => 'Flat 402, Sunshine Heights',
                    'address_line2' => 'Near Central Park, Andheri West',
                    'city' => 'Mumbai',
                    'state' => 'Maharashtra',
                    'postal_code' => '400053',
                    'country' => 'India',
                ],
                'courier_name' => 'BlueDart Express',
                'tracking_number' => 'BLU78901234IN',
                'created_at' => now()->subDays(5),
            ]);

            OrderItem::firstOrCreate(['order_id' => $order1->id, 'product_id' => $p1->id], [
                'product_name' => $p1->name,
                'unit_price' => $p1->price,
                'quantity' => 1,
                'subtotal' => $p1->price,
                'variant_details' => 'Color: Black',
            ]);

            Payment::firstOrCreate(['order_id' => $order1->id], [
                'payment_method' => 'razorpay',
                'razorpay_order_id' => 'order_K9vQ4mZ8Qwer01',
                'razorpay_payment_id' => 'pay_K9vQ4mZ8Qwer01_A',
                'amount' => 29490.00,
                'currency' => 'INR',
                'status' => 'paid',
                'response_payload' => ['gateway' => 'razorpay', 'simulated' => true],
            ]);

            // Review for Product 1
            Review::firstOrCreate(['user_id' => $customer->id, 'product_id' => $p1->id], [
                'rating' => 5,
                'comment' => 'The Sony WH-1000XM5 headphones are incredible. Used them on my flight to Delhi and the engine roar completely vanished. Extremely comfortable padding.',
                'is_approved' => true,
            ]);

            // Order 2: Processing (Paid via Razorpay)
            $order2 = Order::firstOrCreate(['order_number' => 'ORD-2026-9002'], [
                'user_id' => $customer->id,
                'status' => 'processing',
                'payment_method' => 'razorpay',
                'payment_status' => 'paid',
                'subtotal' => 49900.00,
                'shipping_fee' => 0.00,
                'discount_amount' => 0.00,
                'total_amount' => 49900.00,
                'shipping_address' => [
                    'full_name' => 'Rahul Sharma',
                    'phone' => '+91 98200 12345',
                    'email' => 'customer@ecommerce.test',
                    'address_line1' => 'Flat 402, Sunshine Heights',
                    'city' => 'Mumbai',
                    'state' => 'Maharashtra',
                    'postal_code' => '400053',
                    'country' => 'India',
                ],
                'courier_name' => 'Delhivery Surface',
                'tracking_number' => 'DEL98765432IN',
                'created_at' => now()->subDay(),
            ]);

            OrderItem::firstOrCreate(['order_id' => $order2->id, 'product_id' => $p2->id], [
                'product_name' => $p2->name,
                'unit_price' => $p2->price,
                'quantity' => 1,
                'subtotal' => $p2->price,
                'variant_details' => 'Color: Jet Black, Size: 46mm',
            ]);

            Payment::firstOrCreate(['order_id' => $order2->id], [
                'payment_method' => 'razorpay',
                'razorpay_order_id' => 'order_K9vQ4mZ8Qwer02',
                'razorpay_payment_id' => 'pay_K9vQ4mZ8Qwer02_B',
                'amount' => 49900.00,
                'currency' => 'INR',
                'status' => 'paid',
            ]);
        }

        // 12. SAMPLE MIGRATION HISTORY JOBS (To display the Migration Screen with realistic history)
        ImportJob::firstOrCreate(['id' => 1], [
            'type' => 'scraper',
            'source_url' => 'https://demo-audio-store.com/collections/wireless-headphones',
            'status' => 'completed',
            'total_items' => 25,
            'imported_items' => 25,
            'error_log' => ['note' => 'Successfully scraped 25 products with high-res images and variant matrix.'],
            'created_at' => now()->subDays(2),
        ]);

        ImportJob::firstOrCreate(['id' => 2], [
            'type' => 'woocommerce',
            'source_url' => 'https://v3-store.test/wp-json/wc/v3',
            'status' => 'completed',
            'total_items' => 50,
            'imported_items' => 50,
            'error_log' => ['note' => 'Synced WooCommerce REST catalog; matched 4 existing brands.'],
            'created_at' => now()->subDays(7),
        ]);
    }
}
