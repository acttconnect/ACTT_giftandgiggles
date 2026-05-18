<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\UserAddress;
use App\Models\Order;

class UserDashboardController extends Controller
{
 public function dashboard()
{
    $user = Auth::user();

    $orders = Order::where('user_id', $user->id)
        ->latest()
        ->get();

    // Total Spend Logic
    $totalSpend = $orders->filter(function ($order) {
        return $order->payment_method == 'online' ||
              ($order->payment_method == 'cod' && $order->status == 'delivered');
    })->sum('total');

    // User Addresses
    $addresses = UserAddress::where('user_id', $user->id)
        ->latest()
        ->get();

    return view('frontend.dashboard', compact(
        'user',
        'orders',
        'totalSpend',
        'addresses'
    ));
}

    public function updateProfile(Request $request)
    {
        $user = Auth::user();

        $request->validate([
            'name'  => 'required',
            'email' => 'required|email',
            'phone' => 'required'
        ]);

        $user->update([
            'name'  => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
        ]);

        return back()->with('success', 'Profile Updated');
    }

    public function changePassword(Request $request)
    {
        $request->validate([
            'current_password' => 'required',
            'new_password'     => 'required|min:6|same:confirm_password'
        ]);

        $user = Auth::user();

        if (!Hash::check($request->current_password, $user->password)) {
            return back()->with('error', 'Current password wrong');
        }

        $user->update([
            'password' => Hash::make($request->new_password)
        ]);

        return back()->with('success', 'Password Changed');
    }


// UserDashboardController.php

public function storeAddress(Request $request)
{
    $request->validate(
    [
        'full_name' => 'required|string|max:255',
        'phone'     => 'required|digits:10',
        'address'   => 'required|string|max:1000',
    ],
    [
        'full_name.required' => 'Full Name is required.',
        'phone.required'     => 'Phone Number is required.',
        'phone.digits'       => 'Phone Number must be 10 digits.',
        'address.required'   => 'Complete Address is required.',
    ]);

    UserAddress::create([
        'user_id'   => Auth::id(),
        'full_name' => $request->full_name,
        'phone'     => $request->phone,
        'address'   => $request->address,
    ]);

    return back()->with('success', 'Address Saved Successfully');
}
}