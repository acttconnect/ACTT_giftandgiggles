<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Razorpay\Api\Api;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Cart;
use Illuminate\Support\Facades\DB;

class RazorpayController extends Controller
{
    // CREATE ORDER
    public function createOrder(Request $request)
{
    // dd(env('RAZORPAY_KEY'), env('RAZORPAY_SECRET'));
    $api = new Api(env('RAZORPAY_KEY'), env('RAZORPAY_SECRET'));
   

    $orderData = [
        'receipt' => 'rcptid_'.rand(),
        'amount'  => $request->amount,
        'currency'=> 'INR',
        'payment_capture' => 1
    ];

    $razorpayOrder = $api->order->create($orderData);

    return response()->json([
        'order_id' => $razorpayOrder['id'],
        'amount'   => $orderData['amount'],
        'key'      => env('RAZORPAY_KEY')
    ]);
}

    // SUCCESS
    public function success(Request $request)
{
    DB::beginTransaction();

    try {

        $order = Order::create([
            'user_id' => auth()->id(),
            'name' => $request->name,
            'phone' => $request->phone,
            'address' => $request->address,
            'payment_method' => 'online',
            'payment_status' => 'paid',
            'total' => 0, // later calculate kar sakte ho
            'status' => 'processing',
        ]);

        DB::commit();

        return response()->json(['success' => true]);

    } catch (\Exception $e) {
        DB::rollBack();
        return response()->json(['error' => $e->getMessage()]);
    }
}
}