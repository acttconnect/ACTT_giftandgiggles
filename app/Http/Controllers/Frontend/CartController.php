<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Cart;
use App\Models\CartItem;
use Illuminate\Http\Request;

class CartController extends Controller
{
    /* ---------- ADD TO CART ---------- */
    public function add(Product $product)
    {
        if (!auth()->check()) {
            return redirect()->route('login');
        }

        //  Product validation
        if ($product->status !== 'active') {
            return back()->with('error', 'Product is not available');
        }

        if ($product->stock <= 0) {
            return back()->with('error', 'Product is out of stock');
        }

        $userId = auth()->id();

     $cart = Cart::where('user_id', $userId)->first();

                if (!$cart) {
                    $cart = Cart::create([
                        'user_id' => $userId,
                        'status'  => 'active'
                    ]);
                }
                
                // If cart was converted, make it active again
                if ($cart->status !== 'active') {
                    $cart->update(['status' => 'active']);
                }

        $item = CartItem::where('cart_id', $cart->id)
                        ->where('product_id', $product->id)
                        ->first();

        if ($item) {

            //  Stock check before increment
            if ($product->stock <= $item->quantity) {
                return back()->with('error', 'Stock limit reached');
            }

            $item->increment('quantity');

        } else {

            CartItem::create([
                'cart_id'      => $cart->id,
                'product_id'   => $product->id,
                'name'         => $product->name,
                'image'        => $product->image,
                'price'        => $product->price,
                //  FIX: actual_price fallback
                'actual_price' => $product->actual_price > 0 
                                    ? $product->actual_price 
                                    : $product->price,
                'discount'     => $product->discount,
                'quantity'     => 1,
            ]);
        }

        return back()->with('success', 'Added to cart');
    }


    /* ---------- CART PAGE ---------- */
    public function index()
    {
        if (!auth()->check()) {
            return redirect()->route('login');
        }

        $cart = Cart::where('user_id', auth()->id())
                    ->where('status', 'active')
                    ->with('items')
                    ->first();

        $subtotal = 0;
        $totalActual = 0;

        if ($cart && $cart->items->count()) {

            foreach ($cart->items as $item) {

                $subtotal += $item->price * $item->quantity;
                $totalActual += $item->actual_price * $item->quantity;
            }
        }

        $totalDiscount = $totalActual - $subtotal;

        // //  Shipping logic
        $shipping = $subtotal >= 999 ? 0 : 50;

        $grandTotal = $subtotal;

        return view('frontend.cart.index', [
            'cartItems'        => $cart ? $cart->items : collect([]),
            'subtotal'         => $subtotal,
            'totalActual'      => $totalActual,
            'totalDiscount'    => $totalDiscount,
            'shipping'      => $shipping,   
            'grandTotal'    => $subtotal + $shipping, 
            
            'suggestedProducts'=> Product::where('status','active')
                                          ->latest()
                                          ->take(6)
                                          ->get()
        ]);
        
    }


    /* ---------- UPDATE QTY ---------- */
    public function update(Request $request)
    {
        $request->validate([
            'id'  => 'required|integer',
            'qty' => 'required|integer|min:1',
        ]);

        $item = CartItem::where('id', $request->id)
                        ->whereHas('cart', function ($q) {
                            $q->where('user_id', auth()->id());
                        })
                        ->firstOrFail();

        $product = Product::findOrFail($item->product_id);

        if ($product->stock < $request->qty) {
            return response()->json([
                'success' => false,
                'message' => 'Not enough stock available'
            ], 400);
        }

        $item->update(['quantity' => $request->qty]);

        return response()->json(['success' => true]);
    }


    /* ---------- REMOVE ITEM ---------- */
    public function remove($id)
    {
        CartItem::where('id', $id)
                ->whereHas('cart', function ($q) {
                    $q->where('user_id', auth()->id());
                })
                ->delete();

        return back()->with('success', 'Item removed');
    }
}
