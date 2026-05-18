<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use App\Models\ProductVariant;
use App\Models\ProductImage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AdminProductController extends Controller
{

//     public function index()
// {
//     $vendor = Auth::guard('vendor')->user();

//     $products = Product::with(['category','subCategory','vendor'])
//         ->when($vendor, fn ($q) => $q->where('vendor_id', $vendor->id))
//         ->latest()
//         ->paginate(10);

//   // categories
// if ($vendor) {
//     $categories = Category::where('name', $vendor->category) // fetch by name since ID is null
//         ->with('children')
//         ->get();
// } else {
//     // admin case
//     $categories = Category::whereNull('parent_id')
//         ->with('children')
//         ->get();
// }
    

//     return view('dashboard.products.index', compact('products','categories', 'vendor'));
// }

public function index()
{
    $vendor = Auth::guard('vendor')->user();

    $products = Product::with(['category','subCategory','vendor', 'productvariants','productImages'])
        ->when($vendor, fn ($q) => $q->where('vendor_id', $vendor->id))
        ->latest()
        ->paginate(10);

    if ($vendor) {
        $categories = Category::where('name', $vendor->category)
            ->with('children')
            ->get();
    } else {
        $categories = Category::whereNull('parent_id')
            ->with('children')
            ->get();
    }

    return view('dashboard.products.index', compact('products','categories', 'vendor'));
}
    

    // ================= STORE =================
 // ================= STORE =================
public function store(Request $request)
{
    // dd($request->all());
    $data = $request->validate([
        'name'        => 'required|string|max:255',
        'category_id' => 'required',
        'sub_cat_id'  => 'nullable',
        'price'       => 'required|numeric|min:0',
        'discount'    => 'nullable|numeric|min:0|max:100',
        'stock'       => 'required|integer|min:0',
        'status'      => 'required|in:active,inactive',
        'description' => 'nullable|string',
        'image'       => 'nullable|image|mimes:jpg,jpeg,png,webp',
        'images.*'    => 'nullable|image|mimes:jpg,jpeg,png,webp',
        'sizes'       => 'nullable|array',
        'sizes.*'     => 'nullable|string',
        'colors'      => 'nullable|array',
        'gst_percentage' => 'nullable|numeric',
    ]);

    $discount = $data['discount'] ?? 0;
    $finalPrice = $data['price'] - ($data['price'] * $discount / 100);

    $productData = [
        'name'         => $data['name'],
        'category_id'  => $data['category_id'],
        'sub_cat_id'   => $data['sub_cat_id'],
        'price'        => round($finalPrice,2),
        'actual_price' => $data['price'],
        'discount'     => $discount,
        'stock'        => $data['stock'],
        'status'       => $data['status'],
        'description'  => $data['description'] ?? null,
        'vendor_id'    => Auth::guard('vendor')->id(),
        'size'         => $request->sizes ? json_encode($request->sizes) : null,
        'gst_percentage' => $request->gst_percentage,
        'shipping_days' => $request->shipping_days,
        'delivery_days' => $request->delivery_days,
    ];

    // FIX COLORS
    $formattedColors = [];
    if ($request->colors) {
        $temp = [];
        foreach ($request->colors as $c) {
            if (isset($c['code'])) $temp['code'] = $c['code'];
            if (isset($c['name'])) {
                $temp['name'] = $c['name'];
                $formattedColors[] = $temp;
                $temp = [];
            }
        }
    }
    $productData['color'] = !empty($formattedColors) ? json_encode($formattedColors) : null;

    // IMAGE
    if ($request->hasFile('image')) {
        $file = $request->file('image');
        $name = time().'_'.$file->getClientOriginalName();
        $file->move(public_path('storage/products'), $name);
        $productData['image'] = 'storage/products/'.$name;
    }

    // ✅ PRODUCT CREATE FIRST
    $product = Product::create($productData);

    // MULTIPLE IMAGES
    if ($request->hasFile('images')) {
        foreach ($request->file('images') as $file) {
            $name = uniqid().'_'.$file->getClientOriginalName();
            $file->move(public_path('storage/products'), $name);
            ProductImage::create([
                'product_id' => $product->id,
                'image' => 'storage/products/'.$name
            ]);
        }
    }

    /* ================= VARIANTS AUTO ================= */
    $sizes = $request->sizes ?? [];
    $colors = $formattedColors ?? [];

    // CASE 1: BOTH SIZE + COLOR
    if (!empty($sizes) && !empty($colors)) {
        foreach ($sizes as $size) {
            foreach ($colors as $color) {
                ProductVariant::create([
                    'product_id' => $product->id,
                    'size'  => $size,
                    'color' => $color['name'] ?? null,
                    'price' => $finalPrice,
                    'mrp'   => $data['price'],
                    'stock' => $data['stock']
                ]);
            }
        }
    }
    // CASE 2: ONLY SIZE
    elseif (!empty($sizes)) {
        foreach ($sizes as $size) {
            ProductVariant::create([
                'product_id' => $product->id,
                'size'  => $size,
                'price' => $finalPrice,
                'mrp'   => $data['price'],
                'stock' => $data['stock']
            ]);
        }
    }
    // CASE 3: ONLY COLOR
    elseif (!empty($colors)) {
        foreach ($colors as $color) {
            ProductVariant::create([
                'product_id' => $product->id,
                'color' => $color['name'] ?? null,
                'price' => $finalPrice,
                'mrp'   => $data['price'],
                'stock' => $data['stock']
            ]);
        }
    }

    return back()->with('success','Product added successfully');
}

    // ================= UPDATE =================
public function update(Request $request, Product $product)
{
    $vendor = Auth::guard('vendor')->user();
    if ($vendor && $product->vendor_id !== $vendor->id) {
        abort(403);
    }

    $data = $request->validate([
        'name'        => 'required|string|max:255',
        'category_id' => 'required',
        'sub_cat_id'  => 'nullable',
        'actual_price'=> 'required|numeric|min:0',
        'discount'    => 'nullable|numeric|min:0|max:100',
        'stock'       => 'required|integer|min:0',
        'status'      => 'required|in:active,inactive',
        'description' => 'nullable|string',
        'image'       => 'nullable|image',
        'images.*'    => 'nullable|image',
        'sizes'       => 'nullable|array',
        'colors'      => 'nullable|array',
        'gst_percentage' => 'nullable|numeric',
    ]);

    // ---------------- PRICE CALCULATION ----------------
    $actualPrice = $data['actual_price'];
    $discount = $data['discount'] ?? 0;

    if ($product->actual_price != $actualPrice || $product->discount != $discount) {
        $finalPrice = $actualPrice - ($actualPrice * $discount / 100);
    } else {
        $finalPrice = $product->price;
    }

    // ---------------- PRODUCT UPDATE ----------------
    $product->update([
        'name' => $data['name'],
        'category_id' => $data['category_id'],
        'sub_cat_id' => $data['sub_cat_id'],
        'actual_price' => $actualPrice,
        'discount' => $discount,
        'price' => round($finalPrice, 2),
        'stock' => $data['stock'],
        'status' => $data['status'],
        'description' => $data['description'],
        'shipping_days' => $request->shipping_days,
        'delivery_days' => $request->delivery_days,
        'gst_percentage' => $data['gst_percentage'],
    ]);

       /* ===== SINGLE IMAGE ===== */
    if ($request->hasFile('image')) {

        if ($product->image && file_exists(public_path($product->image))) {
            unlink(public_path($product->image));
        }

        $file = $request->file('image');
        $name = time().'_'.$file->getClientOriginalName();
        $file->move(public_path('storage/products'), $name);

        $data['image'] = 'storage/products/'.$name;
    }

  

    /* ===== SUB IMAGES (PROPER UPDATE) ===== */

/* ===== SUB IMAGES (PROPER UPDATE) ===== */

if ($request->hasFile('images')) {

    // delete old
    foreach ($product->productImages as $img) {
        if (file_exists(public_path($img->image))) {
            unlink(public_path($img->image));
        }
        $img->delete();
    }

    // add new
    foreach ($request->file('images') as $file) {
        $name = uniqid().'_'.$file->getClientOriginalName();
        $file->move(public_path('storage/products'), $name);

        $product->productImages()->create([
            'image' => 'storage/products/'.$name
        ]);
    }
}

    // ---------------- VARIANTS DELETE ----------------
    $product->productvariants()->delete();

    $sizes  = $request->sizes ?? [];
    $colors = $request->colors ?? [];

    // ---------------- VARIANTS CREATE ----------------
    if (!empty($sizes) && !empty($colors)) {
        foreach ($sizes as $size) {
            foreach ($colors as $color) {
                $product->productvariants()->create([
                    'size'  => $size,
                    'color' => $color['name'] ?? null,
                    'price' => $product->price,
                    'mrp'   => $product->actual_price,
                    'stock' => $product->stock,
                ]);
            }
        }
    }
    elseif (!empty($sizes)) {
        foreach ($sizes as $size) {
            $product->productvariants()->create([
                'size'  => $size,
                'price' => $product->price,
                'mrp'   => $product->actual_price,
                'stock' => $product->stock,
            ]);
        }
    }
    elseif (!empty($colors)) {
        foreach ($colors as $color) {
            $product->productvariants()->create([
                'color' => $color['name'] ?? null,
                'price' => $product->price,
                'mrp'   => $product->actual_price,
                'stock' => $product->stock,
            ]);
        }
    }

    $product->update($data);

    return redirect()->back()->with('success', 'Product updated successfully');
}

    // ================= DELETE =================
    public function destroy(Product $product)
    {
        $vendor = Auth::guard('vendor')->user();
        if ($vendor && $product->vendor_id !== $vendor->id) {
            abort(403);
        }

        // delete images
        if ($product->image && file_exists(public_path($product->image))) {
            unlink(public_path($product->image));
        }

        if ($product->images) {
            foreach ($product->images as $img) {
                if (file_exists(public_path($img))) {
                    unlink(public_path($img));
                }
            }
        }
        $product->productvariants()->delete();
        $product->productImages()->delete();
        $product->delete();

        return back()->with('success', 'Product deleted successfully');
    }

    // ProductController.php

public function toggleStatus($id)
{
    $product = Product::findOrFail($id);

    // vendor only own product
    if(Auth::guard('vendor')->check()){
        if($product->vendor_id != Auth::guard('vendor')->id()){
            abort(403);
        }
    }

    $product->status = $product->status == 'active'
        ? 'inactive'
        : 'active';

    $product->save();

    return back()->with('success','Product status updated');
}
}
