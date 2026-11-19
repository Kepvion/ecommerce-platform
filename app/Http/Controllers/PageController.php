<?php

namespace App\Http\Controllers;

use App\Models\StaticPage;
use App\Models\Setting;
use Illuminate\Http\Request;

class PageController extends Controller
{
    public function about()
    {
        $page = StaticPage::where('slug', 'about-us')->first();
        return view('frontend.pages.about', compact('page'));
    }

    public function contact()
    {
        return view('frontend.pages.contact');
    }

    public function contactSubmit(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'subject' => 'required|string|max:255',
            'message' => 'required|string|max:2000',
        ]);

        return back()->with('success', 'Thank you! Your message has been received. Our team will get back to you shortly.');
    }

    public function privacy()
    {
        $page = StaticPage::where('slug', 'privacy-policy')->first();
        return view('frontend.pages.show', ['page' => $page, 'defaultTitle' => 'Privacy Policy']);
    }

    public function terms()
    {
        $page = StaticPage::where('slug', 'terms-and-conditions')->first();
        return view('frontend.pages.show', ['page' => $page, 'defaultTitle' => 'Terms & Conditions']);
    }

    public function shipping()
    {
        $page = StaticPage::where('slug', 'shipping-policy')->first();
        return view('frontend.pages.show', ['page' => $page, 'defaultTitle' => 'Shipping Policy']);
    }

    public function returns()
    {
        $page = StaticPage::where('slug', 'return-and-refund-policy')->first();
        return view('frontend.pages.show', ['page' => $page, 'defaultTitle' => 'Return & Refund Policy']);
    }

    public function sitemap()
    {
        $products = \App\Models\Product::active()->get(['slug', 'updated_at']);
        $categories = \App\Models\Category::active()->get(['slug', 'updated_at']);
        $blogs = \App\Models\BlogPost::published()->get(['slug', 'updated_at']);

        return response()->view('frontend.pages.sitemap', compact('products', 'categories', 'blogs'))
            ->header('Content-Type', 'text/xml');
    }
}