<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Vendor;
use App\Models\Checkout; 
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Cart;

use Illuminate\Support\Facades\DB;

class CheckoutController extends Controller
{
    /* ---------- CHECKOUT PAGE (BUY NOW SINGLE PRODUCT) ---------- */
public function index(Request $request)
{
    // dd($request->all());
    if (!auth()->check()) {
        return redirect()->route('login');
    }

    // -------------------------
    // BUY NOW FLOW
    // -------------------------
    if ($request->has('buy_now') && $request->buy_now) {
        $buyNowItem = Checkout::where('user_id', auth()->id())->latest()->first();
        
        if ($buyNowItem) {
            return view('frontend.checkout.index', [
                'cartItems'    => collect([$buyNowItem]),
                'subtotal'     => $buyNowItem->subtotal,
                'totalActual'  => $buyNowItem->actual_price * $buyNowItem->quantity,
                'totalDiscount'=> $buyNowItem->total_discount,
                'shipping'     => $buyNowItem->shipping,
                'grandTotal'   => $buyNowItem->total,
                'isBuyNow'     => true
            ]);
        } else {
            // If somehow Buy Now record missing, fallback to home or show error
            return redirect()->route('shop')->with('error', 'No product found for Buy Now.');
        }
    }

    // -------------------------
    // CART FLOW
    // -------------------------
    $cart = Cart::where('user_id', auth()->id())
                ->where('status', 'active')
                ->with('items')
                ->first();

    if (!$cart || !$cart->items->count()) {
        return redirect()->route('shop')->with('error', 'Your cart is empty.');
    }

    $subtotal = 0;
    $totalActual = 0;
    foreach ($cart->items as $item) {
        $subtotal += $item->price * $item->quantity;
        $totalActual += $item->actual_price * $item->quantity;
    }
    $totalDiscount = $totalActual - $subtotal;
    $shipping = $subtotal >= 999 ? 0 : 50;
    $grandTotal = $subtotal + $shipping;

    return view('frontend.checkout.index', [
        'cartItems'    => $cart->items,
        'subtotal'     => $subtotal,
        'totalActual'  => $totalActual,
        'totalDiscount'=> $totalDiscount,
        'shipping'     => $shipping,
        'grandTotal'   => $grandTotal,
        'isBuyNow'     => false
    ]);
}


// \*----------order placed------*?


public function place(Request $request)
{
    // dd($request->all());
     $subtotal = $request->subtotal ?? 0;
    $discount = $request->discount ?? 0;
    // $shipping = $request->shipping ?? 0;
    $shipping = $subtotal >= 999 ? 0 : 50;
    $gst_amount = $request->gst_amount ?? 0;
    $total_payable = $request->total_payable ?? ($subtotal + $gst_amount + $shipping);
    

    // Debug everything before saving
  

    DB::beginTransaction();

    try {

        // =====================
        // BUY NOW FLOW
        // =====================
        // if ($request->has('buy_now')) {
        if ($request->buy_now == 1 && !$request->has('cart')) {

            $buyNowItem = Checkout::where('user_id', auth()->id())->latest()->first();

            if (!$buyNowItem) {
                throw new \Exception('Buy Now product not found');
            }

            $product = Product::with('vendor')->find($buyNowItem->product_id);

            // ✅ VENDOR DAYS FETCH
            $shippingDays = $product->shipping_days ?? 3;
            $deliveryDays = $product->delivery_days ?? 5;

            

            $gstPercent = $product->gst_percentage ?? 0;
            $gstAmount  = ($buyNowItem->subtotal * $gstPercent) / 100;

            $order = Order::create([
                'user_id'        => auth()->id(),
                'name'           => $request->name,
                'phone'          => $request->phone,
                'address'        => $request->address,
                'payment_method' => $request->payment_method,
                'total'          => $buyNowItem->total,
                'gst_amount'     => $gstAmount,
                'shipping'       => $shipping,
                'shipping_days'  => $shippingDays,
                'delivery_days'  => $deliveryDays,

                'status'         => 'processing',
            ]);

            OrderItem::create([
                'order_id'   => $order->id,
                'product_id' => $buyNowItem->product_id,
                'price'      => $buyNowItem->price,
                'quantity'   => $buyNowItem->quantity,
                'size'       => $buyNowItem->size,
                'color'      => $buyNowItem->color,
            ]);

            DB::commit();

            return redirect()->route('frontend.orders')
                ->with('success', 'Order placed successfully.');
        }

        // =====================
        // CART FLOW
        // =====================
        $cart = Cart::where('user_id', auth()->id())
                    ->where('status', 'active')
                    ->with('items')
                    ->first();

        if (!$cart || !$cart->items->count()) {
            throw new \Exception('Cart empty.');
        }

        $subtotal = 0;
        $totalActual = 0;
        $gstAmount = 0;

        // default values (multi-vendor case me last product ka use hoga)
        $shippingDays = 3;
        $deliveryDays = 5;

        foreach ($cart->items as $item) {

            $product = Product::with('vendor')->find($item->product_id);

            // ✅ VENDOR DAYS FETCH
            if ($product && $product->vendor) {
                $shippingDays = $product->shipping_days ?? 3;
                $deliveryDays = $product->delivery_days ?? 5;
            }

            $subtotal += $item->price * $item->quantity;
            $totalActual += $item->actual_price * $item->quantity;

            if ($product && $product->gst_percentage) {
                $gstAmount += ($item->price * $item->quantity * $product->gst_percentage) / 100;
            }
        }

        $shipping = $subtotal >= 999 ? 0 : 50;
        $grandTotal = $subtotal + $shipping + $gstAmount;

        

        $order = Order::create([
            'user_id'        => auth()->id(),
            'name'           => $request->name,
            'phone'          => $request->phone,
            'address'        => $request->address,
            'payment_method' => $request->payment_method,

            'total'          => $grandTotal,
            'gst_amount'     => $gstAmount,
            'shipping'       => $shipping,

            // ✅ ADD HERE
            'shipping_days'  => $shippingDays,
            'delivery_days'  => $deliveryDays,

            'status'         => 'processing',
        ]);

        foreach ($cart->items as $item) {

            OrderItem::create([
                'order_id'   => $order->id,
                'product_id' => $item->product_id,
                'price'      => $item->price * $item->quantity,
                'quantity'   => $item->quantity,
                'size'       => $item->size,
                'color'      => $item->color,
            ]);
        }

        $cart->items()->delete();
        $cart->update(['status' => 'converted']);

        DB::commit();

        return redirect()->route('frontend.orders')
    ->with('success', 'Order placed successfully.');

    } catch (\Exception $e) {
        DB::rollBack();
        return back()->with('error', $e->getMessage());
    }
}
////////////////////////////////////////////////



    /* ---------- BUY NOW ---------- */
public function buyNow(Request $request, $id)
{
    
    if (!auth()->check()) {
        return redirect()->route('login');
    }

    DB::beginTransaction();

    try {
        $product = Product::lockForUpdate()->findOrFail($id);
        $quantity = 1;

        if ($product->stock < $quantity) {
            throw new \Exception("Product is out of stock.");
        }

        $subtotal = $product->price * $quantity;
        $totalActual = $product->actual_price * $quantity;
        $totalDiscount = $totalActual - $subtotal;

        $shipping = $subtotal >= 999 ? 0 : 50;

        // ✅ GST CALCULATION
        $gstPercent = $product->gst_percentage ?? 12;
        $gstAmount = ($subtotal * $gstPercent) / 100;

        // ✅ FINAL TOTAL
        $grandTotal = $subtotal + $shipping + $gstAmount;

        Checkout::where('user_id', auth()->id())
                ->where('product_id', $product->id)
                ->delete();

                

        Checkout::create([
            'user_id'        => auth()->id(),
            'product_id'     => $product->id,
            'product_name'   => $product->name,
            'product_image'  => $product->image,
            'price'          => $product->price,
            'actual_price'   => $product->actual_price,
            'quantity'       => $quantity,

            'subtotal'       => $subtotal,
            'total_discount' => $totalDiscount,
            'shipping'       => $shipping,

            'total'          => $grandTotal,

            'size'  => $request->size,
            'color' => $request->color,

            'name'           => auth()->user()->name ?? '',
            'phone'          => auth()->user()->phone ?? '',
            'address'        => auth()->user()->address ?? '',
            'payment_method' => 'online',
        ]);

        DB::commit();

        return redirect()->route('checkout', ['buy_now' => 1]);

    } catch (\Exception $e) {
        DB::rollBack();
        return back()->with('error', $e->getMessage());
    }
}
}
