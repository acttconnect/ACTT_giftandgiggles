@extends('layouts.frontend')
@section('title', 'Login | Gifts & Giggles')

<style>
    header, footer, nav { display: none !important; }
</style>

@section('content')
<section class="min-h-screen flex items-center justify-center bg-gray-100 py-6 px-4">
    <div class="max-w-md w-full bg-white rounded-3xl shadow-xl p-8 border border-gray-100 relative overflow-hidden">
        
        @if(session('login_error'))
            <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 rounded-lg mb-6 text-sm" role="alert">
                <p class="font-bold">Error</p>
                <p>{{ session('login_error') }}</p>
            </div>
        @endif

        <div class="text-center mb-8">
            <img src="{{ asset('assets/frontend/images/logo1.png') }}" alt="Logo" class="h-12 mx-auto mb-3">
            <h2 class="text-3xl font-extrabold uppercase tracking-tight text-gray-900">Sign In</h2>
            <p class="text-xs text-gray-500 mt-1">Gifts, Giggles & More</p>
        </div>

        <form action="{{ route('user.login.submit') }}" method="POST" class="space-y-5">
            @csrf
            
            <div class="relative">
                <input type="email" name="email" value="{{ old('email') }}"  
                    class="w-full bg-white border-2 border-gray-200 focus:border-blue-400 rounded-full pl-5 pr-5 py-3.5 text-sm transition-all outline-none" 
                    placeholder="Email Address">
            </div>

            <div class="relative">
                <input type="password" name="password"  
                    class="w-full bg-white border-2 border-gray-200 focus:border-blue-400 rounded-full pl-5 pr-5 py-3.5 text-sm transition-all outline-none" 
                    placeholder="Password">
            </div>

            <div class="flex items-center justify-between text-sm px-2">
                <label class="flex items-center gap-2 cursor-pointer">
                    <input type="checkbox" name="remember" class="w-4 h-4 rounded text-blue-400 focus:ring-blue-400">
                    <span class="text-gray-600">Remember Me</span>
                </label>
                
            </div>

            <button type="submit" 
                class="w-full bg-blue-400 hover:bg-purple-700 text-white py-3 rounded-full font-bold text-base uppercase tracking-wider transition-all shadow-md">
                Sign In
            </button>
        </form>

        <div class="text-center mt-8 pt-5 border-t border-gray-100">
            <p class="text-sm text-gray-600">
                New user? 
                <a href="{{ route('user.register') }}" class="text-blue-400 font-bold hover:underline">Create an account</a>
            </p>
        </div>
    </div>
</section>
@endsection