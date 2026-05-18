<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\ProductImage;
use App\Models\ProductVariant;
use App\Models\Category;
use App\Models\Review;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ShopController extends Controller
{
    public function home()
    {
        $categories = Category::has('products')
            ->with(['products' => function($q) {
                $q->where('status', 'active')->latest()->take(10);
            }])
            ->get();

        return view('frontend.home.index', compact('categories'));
    }
       
 public function index(Request $request)
{

    $categories = Category::whereNull('parent_id')
        ->with('children')
        ->get();

    $discountedProducts = Product::where('status', 'active')
        ->where('discount', '>', 0)
        ->whereColumn('actual_price', '>', 'price')
        ->orderBy('discount', 'DESC')
        ->take(5)
        ->get();

    $query = $request->search;

    $products = Product::where('status', 'active')
        ->when($request->category, function ($q) use ($request) {
            $categoryId = $request->category;
            $q->where(function($sub) use($categoryId) {
                $sub->where('category_id', $categoryId)
                    ->orWhere('sub_cat_id', $categoryId);
            });
        })
        ->when($request->price, function ($q) use ($request) {
            $q->where('price', '<=', $request->price);
        })
        ->when($request->rating, function ($q) use ($request) {
            $rating = (int) $request->rating;
            $q->withAvg('reviews', 'rating')   // adds reviews_avg_rating
              ->having('reviews_avg_rating', '>=', $rating);
        })
        ->when($request->sort, function ($q) use ($request) {
            if ($request->sort == 'low_high') $q->orderBy('price', 'ASC');
            elseif ($request->sort == 'high_low') $q->orderBy('price', 'DESC');
            elseif ($request->sort == 'newest') $q->orderBy('created_at', 'DESC');
        })
        ->latest()
        ->paginate(48)
        ->withQueryString();

    return view('frontend.shop.index', compact('products', 'categories', 'query', 'discountedProducts'));
}

    public function show($id)
{
    $product = Product::with(['reviews', 'category', 'productvariants', 'productImages'])
        ->findOrFail($id);

    $avgRating = $product->reviews->count() > 0 
        ? round($product->reviews->avg('rating'), 1) 
        : 0;

    $relatedProducts = Product::where('category_id', $product->category_id)
        ->where('id', '!=', $id)
        ->where('status', 'active')
        ->take(8)
        ->get();
        
  
    return view('frontend.product.show', compact('product', 'relatedProducts', 'avgRating'));
}

public function storeReview(Request $request, Product $product)
{
    $request->validate([
        'name' => 'required|string|max:255',
        'rating' => 'required|integer|min:1|max:5',
        'review' => 'required|string',
        'images.*' => 'nullable|image|max:2048',
        'video' => 'nullable|mimes:mp4,mov,avi|max:10240',
    ]);

    $review = $product->reviews()->create([
        'user_id' => auth()->id(),
        'name' => $request->name,
        'order_id' => $request->order_id,
        'rating' => $request->rating,
        'review' => $request->review,
    ]);

    if ($request->hasFile('images')) {
        foreach ($request->file('images') as $image) {

            // 🔥 Clean filename
            $filename = time().'_'.str_replace(' ', '_', $image->getClientOriginalName());

            // 🔥 Move to public/storage/reviews
            $image->move(public_path('storage/reviews'), $filename);

            // 🔥 Save path in DB
            $review->images()->create([
                'image' => 'storage/reviews/'.$filename
            ]);
        }
    }

    // VIDEO UPLOAD
if ($request->hasFile('video')) {

    $video = $request->file('video');

    $videoName = time().'_'.$video->getClientOriginalName();

    $video->move(public_path('storage/reviews'), $videoName);

    // save in reviews table
    $review->update([
        'video' => 'storage/reviews/'.$videoName
    ]);
}

    return back()->with('success', 'Review submitted successfully!');
}

 public function categoryShow($id)
{
    // Get the selected category with its subcategories
    $category = Category::with('children')->findOrFail($id);

    // Get IDs of all subcategories
    $subCategoryIds = $category->children->pluck('id')->toArray();

    // Include the parent category as well
    $allCategoryIds = array_merge([$category->id], $subCategoryIds);

    // Get products that belong to this category or its subcategories
    $products = Product::whereIn('category_id', $allCategoryIds)
                        ->where('status', 'active')
                        ->get();

    return view('frontend.shop.category', compact('category', 'products'));
}

public function subCategoryShow(Request $request, $id)
{
    $subcategory = Category::findOrFail($id);

    $query = Product::where('status', 'active');

    // 🔥 Main fix: category + subcategory both support
    $query->when($request->category, function ($q) use ($request) {
        $categoryId = $request->category;

        $q->where(function ($sub) use ($categoryId) {
            $sub->where('category_id', $categoryId)
                ->orWhere('sub_cat_id', $categoryId);
        });
    });

    // 🔥 Subcategory page ka base filter (IMPORTANT)
    $query->where(function ($q) use ($id) {
        $q->where('sub_cat_id', $id)
          ->orWhere('category_id', $id);
    });

    // Price filter
    $query->when($request->price, function ($q) use ($request) {
        $q->where('price', '<=', $request->price);
    });

    // Sort filter
    $query->when($request->sort, function ($q) use ($request) {
        if ($request->sort == 'low_high') {
            $q->orderBy('price', 'ASC');
        } elseif ($request->sort == 'high_low') {
            $q->orderBy('price', 'DESC');
        } elseif ($request->sort == 'newest') {
            $q->orderBy('created_at', 'DESC');
        }
    });

    // Rating filter
    $query->when($request->rating, function ($q) use ($request) {
        $rating = (int) $request->rating;
        $q->withAvg('reviews', 'rating')
          ->having('reviews_avg_rating', '>=', $rating);
    });

    $products = $query->latest()->paginate(12)->withQueryString();

    $categories = Category::whereNull('parent_id')->with('children')->get();

    return view('frontend.shop.subcategory', compact('subcategory', 'products', 'categories'));
}

public function search(Request $request)
{
    $query = trim($request->query('query'));

    if (!$query) {
        return redirect()->route('shop')->with('info', 'Please enter a search term.');
    }

    $products = Product::where('status', 'active')

        // 🔥 THIS IS MISSING (MAIN FIX)
        ->where(function ($q) use ($query) {
            $q->where('name', 'LIKE', "%{$query}%")
              ->orWhere('description', 'LIKE', "%{$query}%");
        })

        // Filters
        ->when($request->category, function ($q) use ($request) {
            $categoryId = $request->category;

            $q->where(function ($sub) use ($categoryId) {
                $sub->where('category_id', $categoryId)
                    ->orWhere('sub_cat_id', $categoryId);
            });
        })

        ->when($request->price, function ($q) use ($request) {
            $q->where('price', '<=', $request->price);
        })

        ->when($request->rating, function ($q) use ($request) {
            $rating = (int) $request->rating;

            $q->withAvg('reviews', 'rating')
              ->having('reviews_avg_rating', '>=', $rating);
        })

        ->when($request->sort, function ($q) use ($request) {
            if ($request->sort == 'low_high') $q->orderBy('price', 'ASC');
            elseif ($request->sort == 'high_low') $q->orderBy('price', 'DESC');
            elseif ($request->sort == 'newest') $q->orderBy('created_at', 'DESC');
        })

        ->latest()
        ->paginate(48)
        ->withQueryString();

    $categories = Category::whereNull('parent_id')->with('children')->get();

    return view('frontend.shop.search', compact('products', 'query', 'categories'));
}

}