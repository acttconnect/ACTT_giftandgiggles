<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Category;
use App\Models\User;
use App\Models\Vendor;
use Illuminate\Support\Facades\Auth;

class AdminGlobleSearchController extends Controller
{
    public function globalSearch(Request $request)
    {
        $query = trim($request->get('q'));
        if (!$query) {
            return response()->json([]);
        }

        $admin  = Auth::guard('admin')->user();
        $vendor = Auth::guard('vendor')->user();

        $productsQuery = Product::where('name', 'LIKE', "%{$query}%");

        if ($vendor) {
            $productsQuery->where('vendor_id', $vendor->id);
        }

        $products = $productsQuery
            ->limit(5)
            ->get(['id', 'name', 'price']);

        $categories = Category::where('name', 'LIKE', "%{$query}%")
            ->limit(5)
            ->get(['id', 'name']);

        $users = collect();
        $vendors = collect();

        if ($admin) {
            $users = User::where(function ($q) use ($query) {
                    $q->where('name', 'LIKE', "%{$query}%")
                      ->orWhere('email', 'LIKE', "%{$query}%");
                })
                ->limit(5)
                ->get(['id', 'name', 'email']);

            $vendors = Vendor::where(function ($q) use ($query) {
                    $q->where('name', 'LIKE', "%{$query}%")
                      ->orWhere('email', 'LIKE', "%{$query}%");
                })
                ->limit(5)
                ->get(['id', 'name', 'email']);
        }

        return response()->json([
            'products'   => $products,
            'categories' => $categories,
            'users'      => $users,
            'vendors'    => $vendors,
        ]);
    } 
    
    
}