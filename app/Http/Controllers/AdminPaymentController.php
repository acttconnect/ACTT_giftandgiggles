<?php

namespace App\Http\Controllers;

use App\Models\Payment;
use App\Models\Vendor;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AdminPaymentController extends Controller
{
    public function index()
    {
        $admin  = Auth::guard('admin')->user();
        $vendor = Auth::guard('vendor')->user();

        $query = Payment::with('vendor')->latest();

        // Vendor → sirf apne payments
        if ($vendor) {
            $query->where('vendor_id', $vendor->id);
        }

        $payments = $query->get();

        // Dropdown sirf admin ke liye
        $vendors = $admin ? Vendor::all() : collect();

        return view('dashboard.payments', compact('payments', 'vendors'));
    }

    public function store(Request $request)
    {
        // Sirf admin payment add kar sakta hai
        if (!Auth::guard('admin')->check()) {
            abort(403, 'Unauthorized');
        }

        $data = $request->validate([
            'vendor_id'       => 'required|exists:vendors,id',
            'amount'          => 'required|numeric|min:1',
            'payment_method'  => 'required|string|max:50',
        ]);

        Payment::create([
            'vendor_id'      => $data['vendor_id'],
            'amount'         => $data['amount'],
            'payment_method' => $data['payment_method'],
            'status'         => 'pending',
        ]);

        return back()->with('success', 'Payment recorded successfully!');
    }

    public function updateStatus(Payment $payment, $status)
    {
        // change from the admin panel, so only admin can update status
        if (!Auth::guard('admin')->check()) {
            abort(403, 'Unauthorized');
        }

        $allowed = ['pending', 'completed', 'failed'];

        if (!in_array($status, $allowed)) {
            abort(400, 'Invalid status');
        }

        $payment->update(['status' => $status]);

        return back()->with('success', 'Status updated!');
    }
}
