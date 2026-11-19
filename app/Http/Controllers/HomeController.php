<?php

namespace App\Http\Controllers;

use App\Models\Banner;
use App\Models\Category;
use App\Models\Brand;
use App\Models\Product;
use App\Models\BlogPost;
use App\Models\Review;
use App\Models\Setting;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        $heroBanners = Banner::active()->hero()->get();
        $promoBanners = Banner::active()->promo()->take(4)->get();
        
        $categories = Category::active()->root()->withCount('products')->orderBy('sort_order')->take(8)->get();
        $featuredProducts = Product::active()->featured()->with(['primaryImage', 'category', 'brand'])->take(8)->get();
        $newArrivals = Product::active()->newArrival()->with(['primaryImage', 'category', 'brand'])->latest()->take(8)->get();
        $bestSellers = Product::active()->bestseller()->with(['primaryImage', 'category', 'brand'])->take(8)->get();
        $featuredBrands = Brand::active()->featured()->take(10)->get();
        $latestBlogs = BlogPost::published()->take(3)->get();
        $featuredReviews = Review::approved()->with(['user', 'product'])->where('rating', '>=', 4)->latest()->take(6)->get();

        return view('frontend.home', compact(
            'heroBanners',
            'promoBanners',
            'categories',
            'featuredProducts',
            'newArrivals',
            'bestSellers',
            'featuredBrands',
            'latestBlogs',
            'featuredReviews'
        ));
    }

    public function subscribeNewsletter(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
        ]);

        return back()->with('success', 'Thank you for subscribing to our newsletter!');
    }
}