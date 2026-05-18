<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\OrderItem;

class ProductReportController extends Controller
{

public function index()
{
    // Admin check
    if (auth()->guard('admin')->check()) {

        $sales = OrderItem::with([
            'product.vendor',
            'order.user'
        ])->latest()->get();

    }
    // Vendor check
    elseif (auth()->guard('vendor')->check()) {

        $vendorId = auth()->guard('vendor')->id();

        $sales = OrderItem::with([
                'product.vendor',
                'order.user'
            ])
            ->whereHas('product', function($q) use ($vendorId) {
                $q->where('vendor_id', $vendorId);
            })
            ->latest()
            ->get();
    }

    return view('admin.reports.product_sales', compact('sales'));
}
}
