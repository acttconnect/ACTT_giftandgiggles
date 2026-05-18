<?php
namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class ProfileController extends Controller
{
   
    public function profile()
    {
      
        $user = Auth::user();
        
      
        return view('frontend.profile.index', compact('user'));
    }

  
    public function update(Request $request)
    {
        $user = Auth::user();

        $request->validate([
            'name'  => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $user->id,
            'current_password' => 'nullable|required_with:password',
            'password' => 'nullable|confirmed|min:8',
        ]);

        // 1. Password Change Logic
        if ($request->filled('password')) {

            if (!Hash::check($request->current_password, $user->password)) {
                return back()->with('error', 'Current password is incorrect.');
            }
            $user->password = Hash::make($request->password);
        }

        // 2. Info Update Logic
        $user->name = $request->name;
        $user->email = $request->email;
        $user->save();

        return back()->with('success', 'Shabash! Profile update ho gayi hai. ');
    }
}