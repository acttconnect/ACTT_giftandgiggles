<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class UserAuthController extends Controller
{
    public function showLogin() {
        return view('auth.user.login');
    }

    public function showAdminLogin() {
        return view('auth.login');
    }

    public function showRegister() {
        return view('auth.user.register');
    }

    public function register(Request $request)
    {
        $request->validate([
            'name'     => 'required|string|max:255',
            'email'    => 'required|email|unique:users,email',
            'password' => 'required|confirmed|min:6',
        ]);

        User::create([
            'name'     => $request->name,
            'email'    => $request->email,
            'password' => Hash::make($request->password),
            'status'   => 'active',
            'role'     => 'user',
        ]);

        return redirect()->route('login')
            ->with('success','Registration successful. Welcome to Gifts & Giggles! ✨');
    }

    public function login(Request $request)
    {
        $request->validate([
            'email'    => 'required|email',
            'password' => 'required',
        ]);

        if (!Auth::attempt($request->only('email','password'))) {
            return back()->with('error','Invalid credentials');
        }

        $user = Auth::user();

        if ($user->status === 'blocked') {
            Auth::logout();
            return back()->with('error','Account blocked by admin');
        }

        // --- SMART REDIRECTION ---
        // Agar role admin ya vendor hai, toh hamesha dashboard bhejo
        if ($user->role === 'admin' || $user->role === 'vendor') {
            return redirect()->route('dashboard')->with('success', 'Welcome to Admin Panel!');
        }

        // Normal User ko home page par bhejo
        return redirect()->route('home')->with('success', 'Logged in successfully! 🎈');
    }

    public function logout(Request $request)
    {
        // Logout se pehle check karo ki banda admin tha ya nahi
        $user = Auth::user();
        $isAdmin = $user && ($user->role === 'admin' || $user->role === 'vendor');

        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

     
        if ($isAdmin) {
            return redirect()->route('admin.login')->with('success', 'Admin logged out safely.');
        }

        // Normal user ke liye normal login
        return redirect()->route('login')->with('success', 'Successfully logged out.');
    }
}