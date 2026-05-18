@extends('layouts.auth')
@section('title','Reset Password')

@section('content')
<div class="max-w-md w-full mx-auto">
    <div class="text-center mb-8">
        <div class="inline-flex items-center justify-center w-16 h-16 bg-white rounded-full shadow-lg mb-4">
            <i class="fas fa-unlock-alt text-3xl text-purple-600"></i>
        </div>
        <h1 class="text-3xl font-bold text-white">Reset Password</h1>
        <p class="text-purple-200 mt-2">Enter your new password</p>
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

        <form action="{{ route('password.reset') }}" method="POST">
            @csrf
            <input type="hidden" name="email" value="{{ $email }}">
            <input type="hidden" name="role" value="{{ session('role') }}">

            {{-- NEW PASSWORD --}}
            <div class="mb-6">
                <label class="block text-gray-700 text-sm font-semibold mb-2">New Password</label>
                <div class="relative">
                    <span class="absolute inset-y-0 left-3 flex items-center text-gray-400">
                        <i class="fas fa-lock"></i>
                    </span>
                    <input type="password" id="new_password" name="password" required
                        placeholder="••••••••"
                        class="w-full pl-11 pr-11 py-3 border border-gray-300 rounded-lg
                        focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
                    <button type="button" onclick="togglePassword('new_password','toggleNewIcon')"
                        class="absolute inset-y-0 right-3 flex items-center text-gray-400 hover:text-gray-600">
                        <i class="fas fa-eye" id="toggleNewIcon"></i>
                    </button>
                </div>
                @error('password')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- CONFIRM PASSWORD --}}
            <div class="mb-6">
                <label class="block text-gray-700 text-sm font-semibold mb-2">Confirm Password</label>
                <div class="relative">
                    <span class="absolute inset-y-0 left-3 flex items-center text-gray-400">
                        <i class="fas fa-lock"></i>
                    </span>
                    <input type="password" id="confirm_password" name="confirm_password" required
                        placeholder="••••••••"
                        class="w-full pl-11 pr-11 py-3 border border-gray-300 rounded-lg
                        focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
                    <button type="button" onclick="togglePassword('confirm_password','toggleConfirmIcon')"
                        class="absolute inset-y-0 right-3 flex items-center text-gray-400 hover:text-gray-600">
                        <i class="fas fa-eye" id="toggleConfirmIcon"></i>
                    </button>
                </div>
            </div>

            {{-- SUBMIT --}}
            <button type="submit"
                class="w-full bg-gradient-to-r from-purple-600 to-indigo-600
                text-white font-semibold py-3 rounded-lg shadow-lg">
                <i class="fas fa-unlock mr-2"></i> Reset Password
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

<script>
function togglePassword(inputId, iconId) {
    const input = document.getElementById(inputId);
    const icon = document.getElementById(iconId);

    if (input.type === "password") {
        input.type = "text";
        icon.classList.replace('fa-eye','fa-eye-slash');
    } else {
        input.type = "password";
        icon.classList.replace('fa-eye-slash','fa-eye');
    }
}
</script>
@endsection