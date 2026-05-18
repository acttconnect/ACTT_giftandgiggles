<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\Vendor;
use App\Models\User;
use App\Models\Category;

class ProfileController extends Controller
{
    /* ======================
        SHOW PROFILE
    ====================== */
 public function edit()
{
    if (Auth::guard('admin')->check()) {
        $user = Auth::guard('admin')->user();
        $type = 'admin';
    } elseif (Auth::guard('vendor')->check()) {
        $user = Auth::guard('vendor')->user();
        $type = 'vendor';
    } else {
        abort(403);
    }

    $categories = Category::whereNull('parent_id')->get();

    return view('dashboard.profile.index', compact('user', 'type', 'categories'));
}

    /* ======================
        UPDATE PROFILE
    ====================== */
    public function update(Request $request)
    {
        /* ---------- ADMIN ---------- */
        if (Auth::guard('admin')->check()) {
            $user = Auth::guard('admin')->user();

            $request->validate([
                'name'     => 'required|string|max:255',
                'email'    => 'required|unique:users,email,' . $user->id,
                'password' => 'nullable|confirmed|min:8',
            ]);

            $user->name  = $request->name;
            $user->email = $request->email;

            if ($request->filled('password')) {
                $user->password = Hash::make($request->password);
            }

            $user->save();

            return back()->with('success', 'Admin profile updated successfully!');
        }

        /* ---------- VENDOR ---------- */
       /* ---------- VENDOR ---------- */
if (Auth::guard('vendor')->check()) {
    $vendor = Auth::guard('vendor')->user();

    $request->validate([
        'name'           => 'required|string|max:255',
        'email'          => 'required|unique:vendors,email,' . $vendor->id,
        'password'       => 'nullable|confirmed|min:8',
        'phone'          => 'required|string|max:12',
        'business_name'  => 'required|string|max:255',
        'city'           => 'required|string|max:100',
        'country'        => 'required|string|max:100',
        'state'          => 'required|string|max:100',
        'category'       => 'required|string|max:150',
        'business_type'  => 'required|string|max:50',
        'gst_number'     => 'nullable|string|max:50',
        'address'        => 'nullable|string|max:500',
        'pincode'        => 'nullable|string|max:10',
    ]);

    $vendor->name          = $request->name;
    $vendor->email         = $request->email;
    $vendor->phone         = $request->phone;
    $vendor->business_name = $request->business_name;
    $vendor->city          = $request->city;
    $vendor->country       = $request->country;
    $vendor->state         = $request->state;
    $vendor->category      = $request->category;
    $vendor->business_type = $request->business_type;
    $vendor->gst_number    = $request->gst_number;
    $vendor->address       = $request->address;
    $vendor->pincode       = $request->pincode;

    if ($request->filled('password')) {
        $vendor->password = Hash::make($request->password);
    }

    $vendor->save();

    return back()->with('success', 'Vendor profile updated successfully!');
}

        abort(403);
    }
}
