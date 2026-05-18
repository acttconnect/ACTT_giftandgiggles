<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\Vendor;
use Illuminate\Support\Facades\Mail;

class PasswordController extends Controller
{
    // Show forgot password form
    public function showForgotForm()
    {
        return view('auth.passwords.forgot');
    }

    // Send OTP
   public function sendOtp(Request $request)
{
    $request->validate([
        'email' => 'required|email'
    ]);

    $email = $request->email;

    // ✅ 1. Check ADMIN only
    $admin = User::where('email', $email)
                ->where('role', 'admin')
                ->first();

    if ($admin) {
        $role = 'admin';
        $model = $admin;
    } else {

        // ✅ 2. Check VENDOR
        $vendor = Vendor::where('email', $email)->first();

        if ($vendor) {
            $role = 'vendor';
            $model = $vendor;
        } else {

            // ❌ 3. Check USER (block)
            $user = User::where('email', $email)->first();

            if ($user) {
                return back()->with('error', 'Users are not allowed to reset password from here.');
            }

            return back()->with('error', 'Email not found.');
        }
    }

    // OTP generate
    $model->otp = '111111';
    $model->otp_expires_at = now()->addMinutes(10);
    $model->save();

    return redirect()->route('password.verifyOtpForm', ['email' => $model->email])
        ->with('success', "OTP sent to your email.");
}

    // Show OTP verification form
    public function showVerifyOtpForm(Request $request)
    {
        $email = $request->query('email');
        return view('auth.passwords.verify-otp', compact('email'));
    }

    // Verify OTP
    public function verifyOtp(Request $request)
    {
        $request->validate(['otp' => 'required|digits:6', 'email' => 'required|email']);

        $email = $request->email;
        $otp = $request->otp;

        $user = User::where('email', $email)
                ->whereNotNull('otp')   
                ->where('otp', $otp)
                ->where('otp_expires_at', '>=', now())
                ->first();

        $vendor = Vendor::where('email', $email)
                        ->whereNotNull('otp')
                        ->where('otp', $otp)
                        ->where('otp_expires_at', '>=', now())
                        ->first();

        if ($user) {
            
            $role = $user->role;
            $model = $user;
        } elseif ($vendor) {
            

            $role = 'vendor';
            $model = $vendor;
        } else {
            return back()->with('error', 'Invalid or expired OTP.');
        }

        // OTP verified, redirect to reset
        return redirect()->route('password.resetForm', ['email' => $model->email])
            ->with('role', $role)
            ->with('success', 'OTP verified. Now reset your password.');
    }

    // Show reset password form
    public function showResetPasswordForm(Request $request)
    {
        $email = $request->query('email');
        $role = session('role'); // role passed from OTP verification
        return view('auth.passwords.reset', compact('email', 'role'));
    }

    // Reset password
    public function resetPassword(Request $request)
    {
        $request->merge(['password_confirmation' => $request->confirm_password]);

        $request->validate([
            'email' => 'required|email',
            'password' => 'required|string|min:6|confirmed'
        ]);

        $email = $request->email;
        $role = $request->role;

        if ($role == 'vendor') {
            $model = Vendor::where('email', $email)->first();
        } else {
            $model = User::where('email', $email)->first();
        }

        if (!$model) return back()->with('error', 'User not found.');

        $model->password = Hash::make($request->password);
        $model->otp = null;
        $model->otp_expires_at = null;
        $model->save();

        return redirect()->route('admin.login')
            ->with('success', 'Password reset successfully.');
    }
}