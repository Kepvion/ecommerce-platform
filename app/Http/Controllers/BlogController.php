<?php

namespace App\Http\Controllers;

use App\Models\BlogPost;
use Illuminate\Http\Request;

class BlogController extends Controller
{
    public function index()
    {
        $posts = BlogPost::published()->with('author')->paginate(6);
        return view('frontend.blog.index', compact('posts'));
    }

    public function show(string $slug)
    {
        $post = BlogPost::published()->where('slug', $slug)->with('author')->firstOrFail();
        $recentPosts = BlogPost::published()->where('id', '!=', $post->id)->take(4)->get();
        return view('frontend.blog.show', compact('post', 'recentPosts'));
    }
}