@extends('layouts.auth')

@section('title', 'User Login')

@section('content')
<div class="max-w-md w-full">
    <div class="text-center mb-8">
        <div class="inline-flex items-center justify-center w-16 h-16 bg-white rounded-full shadow-lg mb-4">
            <i class="fas fa-user text-3xl text-purple-600"></i>
        </div>
        <h1 class="text-3xl font-bold text-white">Welcome Back</h1>
        <p class="text-purple-200 mt-2">Sign in to your account</p>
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

        <form action="{{ route('admin.login.submit') }}" method="POST">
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
                    <input type="email" name="email"
                        value="{{ old('email') }}"
                        placeholder="you@example.com"
                        required
                        class="w-full pl-11 pr-4 py-3 border border-gray-300 rounded-lg
                        focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
                </div>
                @error('email')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- PASSWORD --}}
            <div class="mb-6">
                <label class="block text-gray-700 text-sm font-semibold mb-2">
                    Password
                </label>
                <div class="relative">
                    <span class="absolute inset-y-0 left-3 flex items-center text-gray-400">
                        <i class="fas fa-lock"></i>
                    </span>
                    <input type="password" id="password" name="password"
                        placeholder="••••••••"
                        required
                        class="w-full pl-11 pr-11 py-3 border border-gray-300 rounded-lg
                        focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">

                    <button type="button" onclick="togglePassword('password')"
                        class="absolute inset-y-0 right-3 flex items-center text-gray-400 hover:text-gray-600">
                        <i class="fas fa-eye" id="toggleIcon"></i>
                    </button>
                </div>
                @error('password')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- REMEMBER --}}
            <div class="flex items-center justify-between mb-6">
                <label class="flex items-center text-sm text-gray-700">
                    <input type="checkbox" name="remember"
                        class="h-4 w-4 text-indigo-600 border-gray-300 rounded focus:ring-indigo-500">
                    <span class="ml-2">Remember me</span>
                </label>

            
            </div>

            {{-- SUBMIT --}}
            <button type="submit"
                class="w-full bg-gradient-to-r from-purple-600 to-indigo-600
                hover:from-purple-700 hover:to-indigo-700
                text-white font-semibold py-3 rounded-lg
                focus:outline-none focus:ring-2 focus:ring-purple-500 focus:ring-offset-2
                transition shadow-lg">
                <i class="fas fa-sign-in-alt mr-2"></i> Sign In
            </button>

            {{-- FORGOT PASSWORD LINK --}}
<div class="text-right mt-3">
    <a href="{{ route('password.forgot') }}" 
       class="text-indigo-600 hover:text-indigo-500 text-sm font-semibold">
       Forgot Password
    </a>
</div>

            {{-- REGISTER --}}
            <div class="text-center mt-6">
                <p class="text-gray-600 text-sm">
                    Don’t have an account?
                    <a href="{{ route('vendor.register') }}"
                        class="text-indigo-600 hover:text-indigo-500 font-semibold">
                        Sign up as Vendor
                    </a>
                </p>
            </div>
        </form>
    </div>

    <div class="text-center mt-8">
        <p class="text-purple-200 text-sm">
            © {{ date('Y') }} Powered by Act T Connect. All rights reserved.
        </p>
    </div>
</div>

<script>
function togglePassword(id) {
    const input = document.getElementById(id);
    const icon = document.getElementById('toggleIcon');

    if (input.type === "password") {
        input.type = "text";
        icon.classList.replace('fa-eye', 'fa-eye-slash');
    } else {
        input.type = "password";
        icon.classList.replace('fa-eye-slash', 'fa-eye');
    }
}
</script>
@endsection
