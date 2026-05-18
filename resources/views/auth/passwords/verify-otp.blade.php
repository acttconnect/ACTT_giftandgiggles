@extends('layouts.auth')
@section('title','Verify OTP')

@section('content')
<div class="max-w-md w-full mx-auto">
    <div class="text-center mb-8">
        <div class="inline-flex items-center justify-center w-16 h-16 bg-white rounded-full shadow-lg mb-4">
            <i class="fas fa-key text-3xl text-purple-600"></i>
        </div>
        <h1 class="text-3xl font-bold text-white">Verify OTP</h1>
        <p class="text-purple-200 mt-2">Enter the OTP sent to your email</p>
    </div>

    <div class="bg-white rounded-2xl shadow-xl p-8">

        {{-- ERROR --}}
        @if(session('error'))
            <div class="bg-red-50 border-l-4 border-red-500 p-4 mb-6 text-sm text-red-700">
                {{ session('error') }}
            </div>
        @endif

        {{-- SUCCESS --}}
        @if(session('success'))
            <div class="bg-green-50 border-l-4 border-green-500 p-4 mb-6 text-sm text-green-700">
                {{ session('success') }}
            </div>
        @endif

        <form action="{{ route('password.verifyOtp') }}" method="POST">
            @csrf
            {{-- EMAIL (hidden) --}}
            <input type="hidden" name="email" value="{{ $email }}">

            {{-- OTP INPUT --}}
            <div class="mb-6">
                <label class="block text-gray-700 text-sm font-semibold mb-2">OTP</label>
                <div class="relative">
                    <span class="absolute inset-y-0 left-3 flex items-center text-gray-400">
                        <i class="fas fa-key"></i>
                    </span>
                    <input type="text" name="otp" required
                        placeholder="Enter OTP"
                        class="w-full pl-11 pr-4 py-3 border border-gray-300 rounded-lg
                        focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
                </div>
                @error('otp')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- SUBMIT --}}
            <button type="submit"
                class="w-full bg-gradient-to-r from-purple-600 to-indigo-600
                text-white font-semibold py-3 rounded-lg shadow-lg">
                <i class="fas fa-paper-plane mr-2"></i> Verify OTP
            </button>

            <div class="text-center mt-6">
                <p class="text-gray-600 text-sm">
                    Remember your password?
                    <a href="{{ route('admin.login') }}" class="text-indigo-600 hover:text-indigo-500 font-semibold">
                        Sign In
                    </a>
                </p>
            </div>
        </form>
    </div>
</div>
@endsection