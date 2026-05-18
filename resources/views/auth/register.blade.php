@extends('layouts.auth')

@section('title', 'User Registration')

@section('content')
<div class="max-w-md w-full">
    <!-- Logo -->
    <div class="text-center mb-8">
        <div class="inline-flex items-center justify-center w-16 h-16 bg-white rounded-full shadow-lg mb-4">
            <i class="fas fa-user-plus text-3xl text-purple-600"></i>
        </div>
        <h1 class="text-3xl font-bold text-white">Create Account</h1>
        <p class="text-purple-200 mt-2">Register as a new user</p>
    </div>

    <!-- Register Card -->
    <div class="bg-white rounded-2xl shadow-xl p-8 card-hover">

        {{-- Success Message --}}
        @if(session('success'))
        <div class="bg-green-50 border-l-4 border-green-500 p-4 mb-6">
            <div class="flex">
                <div class="flex-shrink-0">
                    <i class="fas fa-check-circle text-green-400"></i>
                </div>
                <div class="ml-3">
                    <p class="text-sm text-green-700">{{ session('success') }}</p>
                </div>
            </div>
        </div>
        @endif

        {{-- Error Message --}}
        @if(session('error'))
        <div class="bg-red-50 border-l-4 border-red-500 p-4 mb-6">
            <div class="flex">
                <div class="flex-shrink-0">
                    <i class="fas fa-exclamation-circle text-red-400"></i>
                </div>
                <div class="ml-3">
                    <p class="text-sm text-red-700">{{ session('error') }}</p>
                </div>
            </div>
        </div>
        @endif

        <form action="{{ route('user.register.submit') }}" method="POST">
            @csrf

            <!-- Name -->
            <div class="mb-6">
                <label class="block text-gray-700 text-sm font-semibold mb-2">
                    <i class="fas fa-user mr-2 text-gray-400"></i>Full Name
                </label>
                <div class="relative">
                    <input type="text" name="name"
                           class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:border-purple-500 input-focus pl-10"
                           placeholder="Your full name"
                           value="{{ old('name') }}"
                           required>
                    <div class="absolute left-3 top-3 text-gray-400">
                        <i class="far fa-user"></i>
                    </div>
                </div>
                @error('name')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Email -->
            <div class="mb-6">
                <label class="block text-gray-700 text-sm font-semibold mb-2">
                    <i class="fas fa-envelope mr-2 text-gray-400"></i>Email Address
                </label>
                <div class="relative">
                    <input type="email" name="email"
                           class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:border-purple-500 input-focus pl-10"
                           placeholder="you@example.com"
                           value="{{ old('email') }}"
                           required>
                    <div class="absolute left-3 top-3 text-gray-400">
                        <i class="far fa-envelope"></i>
                    </div>
                </div>
                @error('email')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Password -->
            <div class="mb-6">
                <label class="block text-gray-700 text-sm font-semibold mb-2">
                    <i class="fas fa-lock mr-2 text-gray-400"></i>Password
                </label>
                <div class="relative">
                    <input type="password" name="password" id="password"
                           class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:border-purple-500 input-focus pl-10 pr-10"
                           placeholder="••••••••"
                           required>
                    <div class="absolute left-3 top-3 text-gray-400">
                        <i class="fas fa-key"></i>
                    </div>
                    <button type="button" onclick="togglePassword('password')"
                            class="absolute right-3 top-3 text-gray-400 hover:text-gray-600">
                        <i class="fas fa-eye"></i>
                    </button>
                </div>
                @error('password')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Confirm Password -->
            <div class="mb-6">
                <label class="block text-gray-700 text-sm font-semibold mb-2">
                    <i class="fas fa-lock mr-2 text-gray-400"></i>Confirm Password
                </label>
                <div class="relative">
                    <input type="password" name="password_confirmation" id="password_confirmation"
                           class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:border-purple-500 input-focus pl-10 pr-10"
                           placeholder="••••••••"
                           required>
                    <div class="absolute left-3 top-3 text-gray-400">
                        <i class="fas fa-key"></i>
                    </div>
                    <button type="button" onclick="togglePassword('password_confirmation')"
                            class="absolute right-3 top-3 text-gray-400 hover:text-gray-600">
                        <i class="fas fa-eye"></i>
                    </button>
                </div>
                @error('password_confirmation')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Submit -->
            <button type="submit"
                    class="w-full bg-gradient-to-r from-purple-600 to-indigo-600 text-white font-semibold py-3 px-4 rounded-lg hover:from-purple-700 hover:to-indigo-700 transition duration-300">
                <i class="fas fa-user-plus mr-2"></i>Create Account
            </button>

            <!-- Divider -->
            <div class="relative my-8">
                <div class="absolute inset-0 flex items-center">
                    <div class="w-full border-t border-gray-300"></div>
                </div>
                <div class="relative flex justify-center text-sm">
                    <span class="px-4 bg-white text-gray-500">Already have an account?</span>
                </div>
            </div>

            <!-- Login Link -->
            <div class="text-center">
                <a href="{{ route('user.login') }}"
                   class="text-purple-600 hover:text-purple-500 font-semibold">
                    Sign In
                </a>
            </div>
        </form>
    </div>

    <!-- Footer -->
    <div class="text-center mt-8">
        <p class="text-purple-200 text-sm">
            © 2026 E-Commerce Platform. All rights reserved.
        </p>
    </div>
</div>
@endsection
