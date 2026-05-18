<?php

namespace App\Http\Controllers;

use App\Models\Blog;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class AdminBlogController extends Controller
{
    public function index()
    {
        $blogs = Blog::latest()->get();
        return view('dashboard.blogs.index', compact('blogs'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required',
            'content' => 'required',
            'image' => 'nullable|image',
        ]);

        $data = $request->only([
            'title',
            'short_description',
            'content',
            'status',
            'meta_title',
            'meta_description',
        ]);

        $data['slug'] = Str::slug($request->title);

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('blogs','public');
        }

        Blog::create($data);

        return back()->with('success','Blog created');
    }

    public function update(Request $request, Blog $blog)
    {
        $data = $request->only([
            'title',
            'short_description',
            'content',
            'status',
            'meta_title',
            'meta_description',
        ]);

        $data['slug'] = Str::slug($request->title);

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('blogs','public');
        }

        $blog->update($data);

        return back()->with('success','Blog updated');
    }

    public function destroy(Blog $blog)
    {
        $blog->delete();
        return back()->with('success','Blog deleted');
    }
}
