@extends('layouts.auth')
@section('title','Forgot Password')

@section('content')
<div class="max-w-md w-full mx-auto">
    
    <div class="text-center mb-8">
        <h1 class="text-3xl font-bold text-white-800">Forgot Password</h1>
        <p class="text-white-500 mt-2">Enter your email to receive OTP</p>
    </div>

    <div class="bg-white rounded-2xl shadow-xl p-8 border">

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

        <form action="{{ route('user.password.sendOtp') }}" method="POST">
            @csrf

            {{-- EMAIL --}}
            <div class="mb-6">
                <label class="block text-gray-700 text-sm font-semibold mb-2">
                    Email Address
                </label>

                <div class="relative">
                    <span class="absolute inset-y-0 left-3 flex items-center text-gray-400">
                        <i class="fas fa-envelope"></i>
                    </span>

                    <input type="email" name="email" value="{{ old('email') }}"
                        placeholder="you@example.com"
                        class="w-full pl-11 pr-4 py-3 border border-gray-300 rounded-lg
                        focus:outline-none focus:ring-2 focus:ring-orange-500 focus:border-orange-500">
                </div>

                @error('email')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- BUTTON --}}
            <button type="submit"
                class="w-full bg-orange-500 hover:bg-orange-600
                text-white font-semibold py-3 rounded-lg shadow-md transition duration-200">
                Send OTP
            </button>

        </form>
    </div>
</div>
@endsection