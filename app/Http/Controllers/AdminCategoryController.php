<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AdminCategoryController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | LIST
    |--------------------------------------------------------------------------
    */
    public function index(Request $request)
    {
        $search = $request->search;

        $categories = Category::whereNull('parent_id')
            ->when(Auth::user()?->role === 'vendor', function ($q) {
                $q->where('vendor_id', Auth::id());
            })
            ->when($search, fn ($q) => $q->where('name', 'like', "%{$search}%"))
            ->with('children')
            ->withCount('children')
            ->latest()
            ->paginate(10);

        return view('dashboard.categories.index', compact('categories', 'search'));
    }

    /*
    |--------------------------------------------------------------------------
    | STORE (PUBLIC FOLDER)
    |--------------------------------------------------------------------------
    */
    public function store(Request $request)
{
    $request->validate([
        'name'      => 'required|string|max:255',
        'parent_id' => 'nullable|exists:categories,id', // ✅ IMPORTANT
        'image'     => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
    ]);

    $imagePath = null;

    if ($request->hasFile('image')) {

        $file = $request->file('image');
        $filename = time().'_'.uniqid().'.'.$file->getClientOriginalExtension();

        $destination = public_path('storage/categories');

        if (!file_exists($destination)) {
            mkdir($destination, 0755, true);
        }

        $file->move($destination, $filename);

        $imagePath = 'storage/categories/'.$filename;
    }

    $user = Auth::user();

    Category::create([
        'name'      => $request->name,
        'parent_id' => $request->parent_id, // ✅ THIS IS THE MAIN FIX
        'vendor_id' => null,
        'user_id'   => $user->id,
        'image'     => $imagePath,
    ]);

    return back()->with('success', 'Category added successfully!');
}

    /*
    |--------------------------------------------------------------------------
    | UPDATE (PUBLIC FOLDER)
    |--------------------------------------------------------------------------
    */
    public function update(Request $request, Category $category)
    {
        $request->validate([
            'name'  => 'required|string|max:255',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $data = [
            'name' => $request->name,
        ];

        if ($request->hasFile('image')) {

            // old image delete
            if ($category->image && file_exists(public_path($category->image))) {
                unlink(public_path($category->image));
            }

            $file = $request->file('image');
            $filename = time().'_'.uniqid().'.'.$file->getClientOriginalExtension();

            $destination = public_path('storage/categories');

            if (!file_exists($destination)) {
                mkdir($destination, 0755, true);
            }

            $file->move($destination, $filename);

            $data['image'] = 'storage/categories/'.$filename;
        }

        $category->update($data);

        return back()->with('success', 'Category updated successfully!');
    }

    /*
    |--------------------------------------------------------------------------
    | DELETE
    |--------------------------------------------------------------------------
    */
    public function destroy(Category $category)
    {
        // delete main image
        if ($category->image && file_exists(public_path($category->image))) {
            unlink(public_path($category->image));
        }

        // delete subcategory images
        foreach ($category->children as $child) {
            if ($child->image && file_exists(public_path($child->image))) {
                unlink(public_path($child->image));
            }
        }

        $category->delete();

        return back()->with('success', 'Category deleted successfully!');
    }
}