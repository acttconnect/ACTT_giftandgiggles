<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Blog;

class BlogController extends Controller
{
    /**
     * Blog listing page
     * URL: /blogs
     */
 
    public function index()
    {
        $blogs = Blog::where('status', 'published')
            ->latest()
            ->paginate(9);

        return view('frontend.blogs.index', compact('blogs'));
    }

    public function show($slug)
    {
        $blog = Blog::where('slug', $slug)
            ->where('status', 'published')
            ->firstOrFail();

        return view('frontend.blogs.show', compact('blog'));
    }
}

