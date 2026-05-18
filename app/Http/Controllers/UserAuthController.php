<?php

namespace App\Http\Controllers;

use Laravel\Socialite\Facades\Socialite;
use App\Models\User;
use App\Models\Vendor;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;


class UserAuthController extends Controller
{
    /* ======================
        SHOW PAGES
    ====================== */

    public function showLogin()
    {
        return view('auth.user.login');
    }

    public function showAdminLogin()
    {
        Auth::logout();
        return view('auth.login');
    }

    public function showRegister()
    {
        return view('auth.user.register');
    }

    public function showVendorRegister()
    {
        $categories = Category::whereNull('parent_id')->get();
        return view('auth.vendorregister', compact('categories'));
    }

    /* ======================
        VENDOR REGISTER
    ====================== */

    public function vendorRegister(Request $request)
{
    // dd($request->all());
    $request->merge([
    'password_confirmation' => $request->confirm_password,
    'gst_number' => strtoupper(trim($request->gst_number)),
]);

$request->validate([
    'name' => 'required|string|max:255',
    'email' => 'required|email|unique:vendors,email|max:255',
    'password' => 'required|string|min:6|confirmed',
    'phone' => 'required|digits_between:10,15|unique:vendors,phone',
    'business_name' => 'required|string|max:255',
    'country' => 'required|string|max:100',
    'state' => 'required|string|max:100',
    'district' => 'required|string|max:100',
    'city' => 'required|string|max:100',
    'pincode' => 'required|digits:6',
    'address' => 'required|string',
    'category' => 'nullable|string|max:150',
    'business_type' => 'required|in:Proprietor,Partnership,LLP,Private Limited',
    'gst_number' => [
    'required',
    'size:15',
    'regex:/^[0-3][0-9][A-Z]{5}[0-9]{4}[A-Z]{1}[1-9A-Z]{1}Z[0-9A-Z]{1}$/',
    'unique:vendors,gst_number'
  ],
    
]);

    Vendor::create([
    'name'           => $request->name,
    'email'          => $request->email,
    'password'       => Hash::make($request->password),
    'role'           => 'vendor',
    'phone'          => $request->phone,
    'business_name'  => $request->business_name,
    'country'        => $request->country,
    'state'          => $request->state,
    'district'       => $request->district,
    'city'           => $request->city,
    'pincode'        => $request->pincode,
    'address'        => $request->address,
    'category'       => $request->category,
    'business_type'  => $request->business_type,
    'gst_number'     => $request->gst_number,
    // 'gst_percentage' => $request->gst_percentage,
    'status'         => 'pending',
]);

    return redirect()->route('admin.login')
        ->with('success', 'Vendor registration submitted. Admin approval pending.');
}

    /* ======================
        ADMIN / VENDOR LOGIN
    ====================== */

    public function adminLogin(Request $request)
    {
        $request->validate([
            'email'    => 'required|email',
            'password' => 'required',
        ]);

        $credentials = $request->only('email', 'password');

        /* ---- ADMIN LOGIN (users table) ---- */
        $admin = User::where('email', $request->email)
            ->where('role', 'admin')
            ->first();

        if ($admin && Auth::guard('admin')->attempt($credentials)) {
            $request->session()->regenerate();
            return redirect()->route('dashboard');
        }

        /* ---- VENDOR LOGIN (vendors table) ---- */
        $vendor = Vendor::where('email', $request->email)->first();

        if ($vendor) {
            if ($vendor->status !== 'approved') {
                return back()->with('error', 'Vendor approval pending');
            }

            if (Auth::guard('vendor')->attempt($credentials)) {
                $request->session()->regenerate();
                return redirect()->route('dashboard');
            }
        }

        return back()->with('error', 'Invalid credentials');
    }

    /* ======================
        USER REGISTER
    ====================== */

   public function register(Request $request)
{
    $request->validate([
        'name'     => 'required|string|max:255',
        'email'    => ['required','unique:users,email'],
        'phone'    => 'required|digits:10',

        'password' => 'required|confirmed|min:6',

        // Location fields
        'country'  => 'required',
        'state'    => 'required',
        'city'     => 'required',
        'district' => 'required',
        'pincode'  => 'required|digits:6',
        'address'  => 'required',
    ]);

    User::create([
        'name'     => $request->name,
        'email'    => $request->email,
        'phone'    => $request->phone,

        'password' => Hash::make($request->password),

        // Location save
        'country'  => $request->country,
        'state'    => $request->state,
        'city'     => $request->city,
        'district' => $request->district,
        'pincode'  => $request->pincode,
        'address'  => $request->address,

        'status'   => 'active',
        'role'     => 'user',
    ]);

    return redirect()->route('login')
        ->with('success', 'Registration successful');
}

    /* ======================
        USER LOGIN
    ====================== */

   
    public function login(Request $request)
{
    $request->validate([
        'email' => 'required|email',
        'password' => 'required|min:6|max:8',
    ]);

    if (!Auth::guard('web')->attempt($request->only('email','password'))) {
        return back()->with('login_error','Invalid credentials');
    }

    $user = Auth::guard('web')->user();

    if ($user->status === 'blocked') {
        Auth::guard('web')->logout();
        return back()->with('login_error','Account blocked');
    }

    return redirect()->route('home')->with('success','Login successful');
}

// Goggle login //

public function googleLogin()
{
    $googleUser = Socialite::driver('google')->stateless()->user();

    $user = User::updateOrCreate(
        ['email' => $googleUser->getEmail()],
        [
            'name' => $googleUser->getName(),
            'google_id' => $googleUser->getId(),
            'password' => Hash::make('12345678')
        ]
    );

    Auth::login($user);

    return redirect()->route('home')->with('success','Login successfully');
}

// Facebook Login //
public function facebookRedirect()
    {
        return Socialite::driver('facebook')->redirect();
    }

    public function facebookCallback()
    {
        $facebookUser = Socialite::driver('facebook')->stateless()->user();

        $user = User::firstOrCreate(
            ['email' => $facebookUser->getEmail()],
            [
                'name' => $facebookUser->getName(),
                'facebook_id' => $facebookUser->getId(),
                'password' => Hash::make('12345678')
            ]
        );

        Auth::login($user, true);
    return redirect()->route('home')->with('success','Login successfully');

    }

    /* ======================
        LOGOUT
    ====================== */

  public function logout(Request $request)
{
  
    if (Auth::guard('admin')->check()) {
        Auth::guard('admin')->logout();
        return redirect()->route('admin.login'); // Admin login page
    }

    if (Auth::guard('vendor')->check()) {
        Auth::guard('vendor')->logout();
        return redirect()->route('admin.login'); 
    } 
    
    Auth::guard('web')->logout();
    $request->session()->invalidate();
    $request->session()->regenerateToken();
    return redirect()->route('login');
} }
