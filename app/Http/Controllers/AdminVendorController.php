<?php

namespace App\Http\Controllers; 

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Vendor;
use App\Models\Product;
use App\Models\OrderItem;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use App\Mail\NewVendorNotification;


class AdminVendorController extends Controller

{
    /* ======================
        LIST VENDORS
    ====================== */
    public function index()
{
    $vendors = Vendor::with(['products'])->latest()->get();
    return view('dashboard.vendors.index', compact('vendors'));
}

    public function orders()
    {
        return OrderItem::whereHas('product', function ($q) {
            $q->where('vendor_id', $this->id);
        })->with(['order', 'product'])->get();
    }

public function getVendorDetails($id)
{
    $vendor = Vendor::findOrFail($id);

    $products = Product::where('vendor_id', $id)->get();

    $orders = OrderItem::whereHas('product', function ($q) use ($id) {
        $q->where('vendor_id', $id);
    })
    ->with(['order', 'product'])
    ->get();

    return response()->json([
        'products' => $products,
        'orders' => $orders
    ]);
}

    /* ======================
        CREATE VENDOR (ADMIN)
    ====================== */
    public function store(Request $request)
    {
        $request->validate([
            'name'          => 'required|string|max:255',
            'email'         => 'required|email|unique:vendors,email',
            'password'      => 'required|min:6',
            'phone'         => 'required|string|max:20',
            'gst_number'    => 'nullable|string|max:50',
            'business_name' => 'nullable|string|max:255',
            'city'          => 'nullable|string|max:100',
            'state'         => 'nullable|string|max:100',
            'category'      => 'nullable|string|max:150',
            'business_type' => 'nullable|string|max:50',
        ]);

        $vendor = Vendor::create([
            'name'          => $request->name,
            'email'         => $request->email,
            'password'      => Hash::make($request->password),
            'phone'         => $request->phone,
            'gst_number'    => $request->gst_number,
            'business_name' => $request->business_name,
            'city'          => $request->city,
            'state'         => $request->state,
            'category'      => $request->category,
            'business_type' => $request->business_type,
            'role'          => 'vendor',
            'status' => 'pending'
        ]);
        
               Mail::to($request->email)
        ->send(new NewVendorNotification($vendor));
  
        
        return redirect()->route('vendors.index')
            ->with('success', 'Vendor created successfully');
    }

    /* ======================
        VIEW VENDOR
    ====================== */
    public function show(Vendor $vendor)
    {
        return view('dashboard.vendors.show', compact('vendor'));
    }

    /* ======================
        UPDATE VENDOR
    ====================== */
  public function update(Request $request, Vendor $vendor)
{
    $request->validate([
        'name' => 'required|string|min:3|max:50',
        'email' => 'required|email|unique:vendors,email,' . $vendor->id,
        'phone' => 'required',
        'business_name' => 'nullable|string|max:100',
        'business_type' => 'nullable|string|max:100',
    ]);

    $vendor->update([
        'name'  => $request->name,
        'email' => $request->email,
        'phone' => $request->phone,
        'business_name' => $request->business_name,
        'business_type' => $request->business_type,
    ]);

    return back()->with('success', 'Vendor updated successfully');
}

    /* ======================
        DELETE VENDOR
    ====================== */
    public function destroy(Vendor $vendor)
    {
        $vendor->delete();

        return back()->with('success', 'Vendor removed');
    }

    /* ======================
        BLOCK / UNBLOCK
    ====================== */
  
public function approve(Vendor $vendor)
{
    $vendor->update(['status' => 'approved']);

    // Temporarily skip email sending
    // Mail::to($vendor->email)->send(new NewVendorNotification($vendor, $vendor->status));

    return back()->with('success', 'Vendor approved successfully');
}

public function reject(Vendor $vendor)
{
    $vendor->update(['status' => 'rejected']);

    // Temporarily skip email sending
    // Mail::to($vendor->email)->send(new NewVendorNotification($vendor, $vendor->status));

    return back()->with('success', 'Vendor rejected successfully');
}
}
