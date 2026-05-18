<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Vendor;
use App\Models\Product;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\ContactMessage;
use App\Models\Notification;
use App\Models\NotificationUser;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class AdminDashboardController extends Controller
{
   public function index()
{
    $user = Auth::user();

    $totalUsers = 0;
    $totalVendors = 0;
    $pendingOrders = 0;
    $totalRevenue = 0;
    $vendorRevenue = 0;
    $vendorOrderTotal = 0;
    $recentOrders = collect();
    $vendorRequests = collect();
    $totalProducts = 0;

    // Notifications (common)
    if ($user->role === 'vendor') {
        $notifications = NotificationUser::with('notification')
            ->where('vendor_id', $user->id)
            ->orderBy('id', 'desc')
            ->get();

        $unreadCount = NotificationUser::where('vendor_id', $user->id)
            ->where('is_read', 0)
            ->count();
    } else {
        $notifications = NotificationUser::with('notification')
            ->where('user_id', $user->id)
            ->orderBy('id', 'desc')
            ->get();

        $unreadCount = NotificationUser::where('user_id', $user->id)
            ->where('is_read', 0)
            ->count();
    }

    // ================= ADMIN =================
    if ($user->role === 'admin') {

        $totalUsers = User::where('role', 'user')->count();
        $totalVendors = Vendor::where('role', 'vendor')->count();
        $pendingOrders = Order::where('status', 'pending')->count();

        // ✅ ADMIN REVENUE (FINAL PAID AMOUNT)
        $totalRevenue = Order::where('status', 'delivered')
            ->where('payment_status', 'success')
            ->sum('total');

        $recentOrders = Order::with(['user', 'items.product.vendor'])
            ->latest()
            ->take(5)
            ->get();

        $vendorRequests = Vendor::where('status', 'pending')
            ->latest()
            ->take(5)
            ->get();
    }

    // ================= VENDOR =================
    elseif ($user->role === 'vendor') {

        $vendorOrdersQuery = Order::whereHas('items.product', function ($q) use ($user) {
            $q->where('vendor_id', $user->id);
        });

        $pendingOrders = (clone $vendorOrdersQuery)
            ->where('status', 'pending')
            ->count();

        // ✅ VENDOR EARNING (ONLY PRODUCTS)
        $vendorRevenue = OrderItem::join('products', 'products.id', '=', 'order_items.product_id')
            ->join('orders', 'orders.id', '=', 'order_items.order_id')
            ->where('products.vendor_id', $user->id)
            ->where('orders.status', 'delivered')
            ->where('orders.payment_status', 'success')
            ->sum(DB::raw('order_items.price * COALESCE(order_items.quantity,1)'));

        // ✅ TOTAL CUSTOMER PAYMENT (INCLUDES GST + SHIPPING)
        $vendorOrderTotal = Order::whereHas('items.product', function ($q) use ($user) {
                $q->where('vendor_id', $user->id);
            })
            ->where('status', 'delivered')
            ->where('payment_status', 'success')
            ->sum('total');

        $recentOrders = Order::with(['user', 'items.product.vendor'])
            ->latest()
            ->take(5)
            ->get();

        $totalProducts = Product::where('vendor_id', $user->id)->count();
    }

    return view('dashboard.index', compact(
        'user',
        'totalUsers',
        'totalVendors',
        'pendingOrders',
        'totalRevenue',        // admin
        'vendorRevenue',       // vendor earning
        'vendorOrderTotal',    // vendor total (GST + shipping included)
        'recentOrders',
        'vendorRequests',
        'totalProducts',
        'notifications',
        'unreadCount'
    ));
}
}
