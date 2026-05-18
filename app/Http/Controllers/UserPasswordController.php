<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class UserPasswordController extends Controller
{
    // Show forgot password form
    public function showForgotForm()
    {
        return view('auth.user.forgot'); // new folder
    }

    // Send OTP
    public function sendOtp(Request $request)
    {
        $request->validate([
            'email' => 'required|email'
        ]);

        $user = User::where('email', $request->email)
                    ->where('role', 'user') 
                    ->first();

        if (!$user) {
            // ❌ Admin ya invalid email
            return back()->with('error', 'Invalid email or not allowed.');
        }

        // OTP generate
        $user->otp = '111111';
        $user->otp_expires_at = now()->addMinutes(10);
        $user->save();

        return redirect()->route('user.password.verifyOtpForm', ['email' => $user->email])
            ->with('success', 'OTP sent to your email.');
    }

    // Show OTP form
    public function showVerifyOtpForm(Request $request)
    {
        $email = $request->query('email');
        return view('auth.user.verify-otp', compact('email'));
    }

    // Verify OTP
    public function verifyOtp(Request $request)
    {
        $request->validate([
            'otp' => 'required|digits:6',
            'email' => 'required|email'
        ]);

        $user = User::where('email', $request->email)
                    ->where('role', 'user') 
                    ->whereNotNull('otp')
                    ->where('otp', $request->otp)
                    ->where('otp_expires_at', '>=', now())
                    ->first();

        if (!$user) {
            return back()->with('error', 'Invalid or expired OTP.');
        }

        // store role (optional)
        session(['role' => 'user']);

        return redirect()->route('user.password.resetForm', ['email' => $user->email])
            ->with('success', 'OTP verified. Now reset your password.');
    }

    // Show reset form
    public function showResetPasswordForm(Request $request)
    {
        $email = $request->query('email');
        return view('auth.user.reset', compact('email'));
    }

    // Reset password
    public function resetPassword(Request $request)
    {
        $request->merge(['password_confirmation' => $request->confirm_password]);

        $request->validate([
            'email' => 'required|email',
            'password' => 'required|min:6|confirmed'
        ]);

        $user = User::where('email', $request->email)
                    ->where('role', 'user') 
                    ->first();

        if (!$user) {
            return back()->with('error', 'User not found.');
        }

        $user->password = Hash::make($request->password);
        $user->otp = null;
        $user->otp_expires_at = null;
        $user->save();

        return redirect()->route('login') 
            ->with('success', 'Password reset successfully.');
    }
}