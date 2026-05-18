@extends('layouts.dashboard')
@section('title', 'My Profile')

@section('content')
<div class="max-w-2xl mx-auto">
    <div class="bg-white rounded-xl shadow-md overflow-hidden">

        <!-- HEADER -->
        <div class="bg-indigo-600 px-6 py-4">
            <h3 class="text-white font-bold text-lg">
                {{ ucfirst($type) }} Settings
            </h3>
            <p class="text-indigo-100 text-sm">
                Update your personal information
            </p>
        </div>

        <form action="{{ route('profile.update') }}" method="POST" class="p-6 space-y-6">
            @csrf
            @method('PUT')

            <!-- BASIC INFO -->
            <div>
                <label class="block text-sm font-medium text-gray-700">Full Name</label>
                <input type="text" name="name"
                       value="{{ old('name', $user->name) }}"
                       class="mt-1 block w-full border border-gray-300 rounded-lg px-4 py-2 shadow-sm focus:ring-indigo-500 focus:border-indigo-500">
                @error('name') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700">Email Address</label>
                <input type="email" name="email"
                       value="{{ old('email', $user->email) }}"
                       class="mt-1 block w-full border border-gray-300 rounded-lg px-4 py-2 shadow-sm focus:ring-indigo-500 focus:border-indigo-500">
                @error('email') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
            </div>

            @if($type === 'vendor')

            <!-- BUSINESS DETAILS -->
            <hr>
            <p class="text-gray-500 text-xs uppercase font-bold tracking-wider">Business Details</p>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">

                <!-- PHONE -->
                <div>
                    <label class="block text-sm font-medium text-gray-700">Phone</label>
                    <div class="mt-1 flex">
                        <span class="inline-flex items-center px-3 border border-r-0 border-gray-300 bg-gray-100 text-gray-600 rounded-l-lg">
                            +91
                        </span>
                        <input type="text" name="phone"
                               value="{{ old('phone', str_replace('+91','',$user->phone)) }}"
                               class="flex-1 border border-gray-300 rounded-r-lg px-4 py-2 shadow-sm focus:ring-2 focus:ring-indigo-500">
                    </div>
                    @error('phone') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                </div>

                <!-- BUSINESS NAME -->
                <div>
                    <label class="block text-sm font-medium text-gray-700">Business Name</label>
                    <input type="text" name="business_name"
                           value="{{ old('business_name', $user->business_name) }}"
                           class="mt-1 block w-full border border-gray-300 rounded-lg px-4 py-2 shadow-sm">
                    @error('business_name') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                </div>

                <!-- CATEGORY -->
                <div>
                    <label class="block text-sm font-medium text-gray-700">Category</label>
                    <select name="category"
                            class="mt-1 block w-full border border-gray-300 rounded-lg px-4 py-2 shadow-sm">
                        <option value="">Select Category</option>
                        @foreach($categories as $category)
                            <option value="{{ $category->name }}"
                                {{ old('category', $user->category) == $category->name ? 'selected' : '' }}>
                                {{ $category->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <!-- BUSINESS TYPE -->
                <div>
                    <label class="block text-sm font-medium text-gray-700">Business Type</label>
                    <select name="business_type"
                            class="mt-1 block w-full border border-gray-300 rounded-lg px-4 py-2 shadow-sm">
                        <option value="">Select Business Type</option>
                        <option value="Proprietor" {{ old('business_type', $user->business_type) == 'Proprietor' ? 'selected' : '' }}>Proprietor</option>
                        <option value="Partnership" {{ old('business_type', $user->business_type) == 'Partnership' ? 'selected' : '' }}>Partnership</option>
                        <option value="LLP" {{ old('business_type', $user->business_type) == 'LLP' ? 'selected' : '' }}>LLP</option>
                        <option value="Private Limited" {{ old('business_type', $user->business_type) == 'Private Limited' ? 'selected' : '' }}>Private Limited</option>
                    </select>
                </div>

            </div>

           <!-- GST -->
<hr>
<p class="text-gray-500 text-xs uppercase font-bold tracking-wider">GST Details</p>

<div class="grid grid-cols-1 md:grid-cols-2 gap-4">

    <div>
        <label class="block text-sm font-medium text-gray-700">GST Number</label>
        <input type="text" name="gst_number"
               value="{{ old('gst_number', $user->gst_number) }}"
               class="mt-1 block w-full border border-gray-300 rounded-lg px-4 py-2 shadow-sm">
    </div>

    <div>
        <label class="block text-sm font-medium text-gray-700">Pincode</label>
        <input type="text" name="pincode"
               value="{{ old('pincode', $user->pincode) }}"
               class="mt-1 block w-full border border-gray-300 rounded-lg px-4 py-2 shadow-sm">
    </div>

</div>

            <!-- ADDRESS -->
            <hr>
            <p class="text-gray-500 text-xs uppercase font-bold tracking-wider">Address & Location</p>

            <div>
                <label class="block text-sm font-medium text-gray-700">Full Address</label>
                <textarea name="address"
                          class="mt-1 block w-full border border-gray-300 rounded-lg px-4 py-2 shadow-sm">{{ old('address', $user->address) }}</textarea>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">

    <!-- COUNTRY -->
    <div>
        <label class="block text-sm font-medium text-gray-700">Country</label>
        <select id="country" name="country"
            class="mt-1 block w-full border border-gray-300 rounded-lg px-4 py-2 shadow-sm">
            <option value="">Select Country</option>
        </select>
    </div>

    <!-- STATE -->
    <div>
        <label class="block text-sm font-medium text-gray-700">State</label>
        <select id="state" name="state"
            class="mt-1 block w-full border border-gray-300 rounded-lg px-4 py-2 shadow-sm">
            <option value="">Select State</option>
        </select>
    </div>

    <!-- CITY -->
    <div>
        <label class="block text-sm font-medium text-gray-700">City</label>
        <select id="city_dropdown" name="city"
            class="mt-1 block w-full border border-gray-300 rounded-lg px-4 py-2 shadow-sm">
            <option value="">Select City</option>
        </select>
    </div>

</div>

            @endif

            <!-- PASSWORD -->
            <hr>
            <p class="text-gray-500 text-xs uppercase font-bold tracking-wider">
                Change Password (Leave blank to keep current)
            </p>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700">New Password</label>
                    <input type="password" name="password"
                           class="mt-1 block w-full border border-gray-300 rounded-lg px-4 py-2 shadow-sm">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700">Confirm Password</label>
                    <input type="password" name="password_confirmation"
                           class="mt-1 block w-full border border-gray-300 rounded-lg px-4 py-2 shadow-sm">
                </div>
            </div>

            @error('password')
                <span class="text-red-500 text-xs">{{ $message }}</span>
            @enderror

            <!-- SUBMIT -->
            <div class="pt-4">
                <button type="submit"
                        class="w-full bg-indigo-600 text-white font-bold py-2 px-4 rounded-lg hover:bg-indigo-700 transition shadow-lg">
                    Update Profile
                </button>
            </div>

        </form>
    </div>
</div>
@endsection