<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Vendor;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;

class AdminUserController extends Controller
{
    // LIST USERS
    public function index()
    {
       
        $users = User::where('role', '!=', 'admin')->latest()->get();
        return view('dashboard.users.index', compact('users'));
    }
      


    // REGISTER NEW USER (From Admin or Public)
    public function register(Request $request)
    {
        $data = $request->validate([
            'name'     => 'required|string|max:255',
            'email'    => 'required|email|unique:users',
            'password' => 'required|min:6|confirmed',
            'role'     => 'nullable|string' 
        ]);

        $user = User::create([
            'name'     => $data['name'],
            'email'    => $data['email'],
            'password' => Hash::make($data['password']),
            'role'     => $request->role ?? 'user',
            'status'   => 'active',
        ]);

     
        if($user->role === 'vendor') {
            Vendor::create([
                'user_id' => $user->id,
                'phone'   => 'N/A',
                'status'  => 'active'
            ]);
        }

        return redirect()->route('login')->with('success', 'Registration successful! Please login.');
    }

    // UPDATE USER
    public function update(Request $request, User $user)
    {
        dd("1");
        if ($user->role === 'admin') {
            abort(403, 'Admin user cannot be updated');
        }

        $request->validate([
            'name'  => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $user->id,
        ]);

        $user->update($request->only('name', 'email'));

        return back()->with('success', 'User updated successfully');
    }

    // MAKE USER → VENDOR (With Transaction for Safety)
    public function makeVendor(User $user)
    {
        if ($user->role !== 'user') {
            return back()->with('error', 'User is already a ' . $user->role);
        }

        DB::transaction(function () use ($user) {
            $user->update(['role' => 'vendor']);

            Vendor::updateOrCreate(
                ['user_id' => $user->id],
                [
                    'phone'  => 'N/A',
                    'status' => 'active', 
                ]
            );
        });

        return back()->with('success', 'User converted to Vendor successfully');
    }

    // BLOCK/UNBLOCK Logic (Unified)
   /* ===========================
        BLOCK USER
    =========================== */
    public function block(User $user)
    {
        if ($user->role === 'admin') {
            return back()->with('error', 'Admin cannot be blocked');
        }

        $user->update(['status' => 'blocked']);

        return back()->with('success', 'User blocked successfully');
    }

    /* ===========================
        UNBLOCK USER
    =========================== */
    public function unblock(User $user)
    {
        if ($user->role === 'admin') {
            return back()->with('error', 'Admin cannot be unblocked');
        }

        $user->update(['status' => 'active']);

        return back()->with('success', 'User unblocked successfully');
    }

    // DELETE USER
    public function destroy(User $user)
    {
        if ($user->role === 'admin') {
            return back()->with('error', 'Admin cannot be deleted');
        }

        
        User::where('id', $user->id)->delete();
        $user->delete();

        return back()->with('success', 'User deleted successfully');
    }
}