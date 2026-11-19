<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Banner;
use App\Models\Product;
use App\Models\Brand;
use App\Models\AuditLog;
use Illuminate\Http\Request;

class AdminContentController extends Controller
{
    public function bannerSlider()
    {
        $banners = Banner::where('position', 'hero_slider')->orderBy('sort_order')->get();
        return view('admin.content.banners', compact('banners'));
    }

    public function storeBanner(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'subtitle' => 'nullable|string|max:255',
            'button_text' => 'nullable|string|max:100',
            'link_url' => 'nullable|string|max:255',
            'position' => 'required|in:hero_slider,promo_banner,middle_banner',
            'image' => 'required|image|max:4096',
            'sort_order' => 'nullable|integer',
            'is_active' => 'nullable|boolean',
        ]);

        $validated['is_active'] = $request->boolean('is_active', true);
        $validated['image_path'] = $request->file('image')->store('banners', 'public');

        Banner::create($validated);
        return back()->with('success', 'Banner created successfully.');
    }

    public function deleteBanner(int $id)
    {
        $banner = Banner::findOrFail($id);
        $banner->delete();
        return back()->with('success', 'Banner deleted.');
    }

    public function promoBanners()
    {
        $banners = Banner::where('position', 'promo_banner')->orderBy('sort_order')->get();
        return view('admin.content.promo-banners', compact('banners'));
    }

    public function heroProducts()
    {
        $products = Product::with('primaryImage')->latest()->take(50)->get();
        return view('admin.content.hero-products', compact('products'));
    }

    public function featuredProducts()
    {
        $featuredProducts = Product::where('is_featured', true)->get();
        $allProducts = Product::latest()->get();
        return view('admin.content.featured-products', compact('featuredProducts', 'allProducts'));
    }

    public function updateFeaturedProducts(Request $request)
    {
        $productIds = $request->input('product_ids', []);
        Product::whereNotIn('id', $productIds)->update(['is_featured' => false]);
        Product::whereIn('id', $productIds)->update(['is_featured' => true]);

        return back()->with('success', 'Featured products updated successfully.');
    }

    public function newArrivals()
    {
        $newArrivals = Product::where('is_new_arrival', true)->get();
        $allProducts = Product::latest()->get();
        return view('admin.content.new-arrivals', compact('newArrivals', 'allProducts'));
    }

    public function updateNewArrivals(Request $request)
    {
        $productIds = $request->input('product_ids', []);
        Product::whereNotIn('id', $productIds)->update(['is_new_arrival' => false]);
        Product::whereIn('id', $productIds)->update(['is_new_arrival' => true]);

        return back()->with('success', 'New Arrivals updated successfully.');
    }

    public function bestSellers()
    {
        $bestSellers = Product::where('is_bestseller', true)->get();
        $allProducts = Product::latest()->get();
        return view('admin.content.bestsellers', compact('bestSellers', 'allProducts'));
    }

    public function updateBestSellers(Request $request)
    {
        $productIds = $request->input('product_ids', []);
        Product::whereNotIn('id', $productIds)->update(['is_bestseller' => false]);
        Product::whereIn('id', $productIds)->update(['is_bestseller' => true]);

        return back()->with('success', 'Best Sellers updated successfully.');
    }

    public function featuredBrands()
    {
        $brands = Brand::all();
        return view('admin.content.featured-brands', compact('brands'));
    }

    public function updateFeaturedBrands(Request $request)
    {
        $brandIds = $request->input('brand_ids', []);
        Brand::whereNotIn('id', $brandIds)->update(['is_featured' => false]);
        Brand::whereIn('id', $brandIds)->update(['is_featured' => true]);

        return back()->with('success', 'Featured brands updated successfully.');
    }
}
