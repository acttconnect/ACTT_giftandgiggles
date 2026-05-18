<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AdminOrderController extends Controller
{
    public function index()
{
    $admin  = Auth::guard('admin')->user();
    $vendor = Auth::guard('vendor')->user();

    // $query = Order::with(['items.product']);
    $query = Order::with([
    'user',
    'items.product.vendor'
]);

    if ($vendor) {

        $query->whereHas('items.product', function ($q) use ($vendor) {
            $q->where('vendor_id', $vendor->id); 
        });
    } 


    $orders = $query->latest()->paginate(7);
    return view('dashboard.orders.index', compact('orders'));
}

    public function updateStatus(Request $request, Order $order)
{
    $admin  = Auth::guard('admin')->user();
    $vendor = Auth::guard('vendor')->user();

    // Vendor security check
    if ($vendor) {
        $hasProduct = $order->items()
            ->whereHas('product', function ($q) use ($vendor) {
                $q->where('vendor_id', $vendor->id);
            })
            ->exists();

        if (!$hasProduct) {
            abort(403, 'You are not authorized to update this order.');
        }
    }

    $request->validate([
        'status' => 'required|in:pending,processing,delivered,cancelled',
    ]);

    $oldStatus = $order->status; // previous status
    $newStatus = $request->status;

    $data = [
        'status' => $newStatus,
    ];

    // Payment success on delivered
    if ($newStatus == 'delivered') {
        $data['payment_status'] = 'success';
    }

    // STOCK LOGIC
    foreach ($order->items as $item) {
        $product = $item->product;

        if (!$product) continue;

        // Delivered → deduct stock
        if ($oldStatus != 'delivered' && $newStatus == 'delivered') {
            $product->decrement('stock', $item->quantity);
        }

        // Delivered → changed to something else → restore stock
        if ($oldStatus == 'delivered' && $newStatus != 'delivered') {
            $product->increment('stock', $item->quantity);
        }
    }

    $order->update($data);

    return back()->with('success', 'Order status updated successfully');
}
}
