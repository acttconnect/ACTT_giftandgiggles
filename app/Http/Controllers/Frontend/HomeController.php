<?php

namespace App\Http\Controllers\Frontend;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;
use App\Models\Category;
use App\Models\Product;
use App\Models\ProductImage;
use App\Models\ProductVariant;
use App\Models\Review;

use Illuminate\Http\Request;

class HomeController extends Controller
{
    /**
     * Display the dynamic Home Page.
     */
//    public function index()
// {
    
//     $categories = Category::whereNull('parent_id')->with('children')->get();
//  $topCategories = Category::whereNull('parent_id')
//     ->with(['children', 'products.orderItems'])
//     ->get()
//     ->sortByDesc(function ($category) {
//         return $category->products->sum(function ($product) {
//             return $product->orderItems->count();
//         });
//     });

//     $products = Product::latest()->take(10)->get();
//     $new_arrivals = Product::latest()->take(10)->get(); 
    
//     $randomProducts = Product::where('status', 'active')
//         ->inRandomOrder()
//         ->take(2)
//         ->get();

//     return view('frontend.home.index', compact(
//         'categories',
//         'topCategories',
//         'products',
//         'randomProducts'
       
//     ));
//     }

public function index()
{
    $categories = Category::whereNull('parent_id')
        ->with('children')
        ->get();

    $topCategories = Category::whereNull('parent_id')
        ->with(['children', 'products.orderItems'])
        ->get()
        ->sortByDesc(function ($category) {
            return $category->products
                ->where('status', 'active')
                ->sum(function ($product) {
                    return $product->orderItems->count();
                });
        });

    $products = Product::where('status', 'active')
        ->latest()
        ->take(10)
        ->get();

    $new_arrivals = Product::where('status', 'active')
        ->latest()
        ->take(10)
        ->get();

    $randomProducts = Product::where('status', 'active')
        ->inRandomOrder()
        ->take(2)
        ->get();

    return view('frontend.home.index', compact(
        'categories',
        'topCategories',
        'products',
        'randomProducts'
    ));
}

public function dealProducts(Request $request, $type)
{
    $query = Product::where('status', 'active');

    // ✅ TYPE BASE FILTER (IMPORTANT)
    if ($type == 'lightning') {
        $query->where('discount', '<', 40);
        $title = "Lightning Deals";
    } else {
        $query->where('discount', '>=', 40);
        $title = "Unbeatable Deals";
    }

    // ✅ CATEGORY FILTER
    $query->when($request->category, function ($q) use ($request) {
        $categoryId = $request->category;
        $q->where(function($sub) use($categoryId) {
            $sub->where('category_id', $categoryId)
                ->orWhere('sub_cat_id', $categoryId);
        });
    });

    // ✅ PRICE FILTER
    $query->when($request->price, function ($q) use ($request) {
        $q->where('price', '<=', $request->price);
    });

    // ✅ SORT
    $query->when($request->sort, function ($q) use ($request) {
        if ($request->sort == 'low_high') $q->orderBy('price', 'ASC');
        elseif ($request->sort == 'high_low') $q->orderBy('price', 'DESC');
        elseif ($request->sort == 'newest') $q->orderBy('created_at', 'DESC');
    });

    // ✅ RATING
    $query->when($request->rating, function ($q) use ($request) {
        $rating = (int) $request->rating;
        $q->withAvg('reviews', 'rating')
          ->having('reviews_avg_rating', '>=', $rating);
    });

    $products = $query->latest()->paginate(12)->withQueryString();

    $categories = Category::whereNull('parent_id')->with('children')->get();

    return view('frontend.deals.index', compact('products', 'title', 'categories'));
}

    /**
     * Optional: Shop page with filters
     */
    public function shop(Request $request)
    {
        $query = Product::query();

        // Filter by category if ID is passed
        if ($request->has('category')) {
            $query->where('category_id', $request->category);
        }

        $products = $query->latest()->paginate(12);
        $categories = Category::all();

        return view('shop', compact('products', 'categories'));
    }
}