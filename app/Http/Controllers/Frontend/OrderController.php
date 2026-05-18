<?php

namespace App\Http\Controllers\Frontend;


use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Support\Facades\Auth;

class OrderController extends Controller
{
    /**
     * Download invoice PDF
     */
  public function downloadInvoice($id)
{
    $order = Order::with(['items.product', 'user'])
        ->where('id', $id)
        ->where('user_id', Auth::id())
        ->firstOrFail();

    return view('frontend.orders.invoice_pdf', compact('order'));
}  

public function tracking(Order $order)
{
    $this->authorizeOrder($order);

    $shippingDays = $order->shipping_days ?? 3;
    $deliveryDays = $order->delivery_days ?? 5;

    $orderDate = \Carbon\Carbon::parse($order->created_at);

    $shippingDate = $orderDate->copy()->addDays($shippingDays);
    $deliveryDate = $orderDate->copy()->addDays($deliveryDays);

    return view('frontend.orders.tracking', compact(
        'order',
        'shippingDate',
        'deliveryDate',
        'shippingDays',
        'deliveryDays'
    ));
}


    /**
     * Show logged-in user's orders
     */
   public function index()
        {
            $orders = Order::with('items.product')
                ->where('user_id', auth()->id())
                ->latest()
                ->get();

            return view('frontend.orders.index', compact('orders'));
        }

    private function authorizeOrder($order)
            {
                if ($order->user_id !== auth()->id()) {
                    abort(403);
                }
            }

}
