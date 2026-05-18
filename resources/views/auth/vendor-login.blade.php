@extends('layouts.auth')

@section('title', 'Vendor Login')

@section('content')
<div class="max-w-md w-full">
    <!-- Logo -->
    <div class="text-center mb-8">
        <div class="inline-flex items-center justify-center w-16 h-16 bg-white rounded-full shadow-lg mb-4">
            <i class="fas fa-store text-3xl text-orange-600"></i>
        </div>
        <h1 class="text-3xl font-bold text-white">Vendor Portal</h1>
        <p class="text-purple-200 mt-2">Sign in to your vendor account</p>
    </div>

    <!-- Login Card -->
    <div class="bg-white rounded-2xl shadow-xl p-8 card-hover">
        <!-- Status Alert -->
        <div class="mb-6 bg-blue-50 border-l-4 border-blue-500 p-4">
            <div class="flex">
                <div class="flex-shrink-0">
                    <i class="fas fa-info-circle text-blue-400"></i>
                </div>
                <div class="ml-3">
                    <p class="text-sm text-blue-700">
                        New vendor registrations require admin approval.
                    </p>
                </div>
            </div>
        </div>

        <form action="{{ route('admin.login.submit') }}" method="POST">
            @csrf
            
            <!-- Email -->
            <div class="mb-6">
                <label class="block text-gray-700 text-sm font-semibold mb-2">
                    <i class="fas fa-envelope mr-2 text-gray-400"></i>Business Email
                </label>
                <div class="relative">
                    <input type="email" name="email"
                           class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:border-orange-500 input-focus pl-10"
                           placeholder="business@example.com"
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
                    <input type="password" id="password" name="password"
                           class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:border-orange-500 input-focus pl-10 pr-10"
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

            <!-- Submit Button -->
            <button type="submit"
                    class="w-full bg-gradient-to-r from-orange-600 to-red-600 text-white font-semibold py-3 px-4 rounded-lg hover:from-orange-700 hover:to-red-700 focus:outline-none focus:ring-2 focus:ring-orange-500 focus:ring-offset-2 transition duration-300 mb-6">
                <i class="fas fa-sign-in-alt mr-2"></i>Vendor Login
            </button>

            <!-- Links -->
            <div class="text-center space-y-2">
                <p class="text-gray-600">
                    Not registered yet?
                    <a href="{{ route('vendor.register') }}" class="text-orange-600 hover:text-orange-500 font-semibold">
                        Apply as Vendor
                    </a>
                </p>
                <p class="text-gray-600">
                    Are you a customer?
                    <a href="{{ route('user.login') }}" class="text-orange-600 hover:text-orange-500 font-semibold">
                        User Login
                    </a>
                </p>
            </div>
        </form>
    </div>
</div>
@endsection