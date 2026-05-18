@extends('layouts.auth')

@section('title','Vendor Registration')

@section('content')
<div class="min-h-screen flex items-center justify-center px-4">
    <div class="bg-white w-full max-w-2xl rounded-2xl shadow-xl p-8">

        <h2 class="text-2xl font-bold text-center text-gray-800">
            Create Vendor Account
        </h2>
        <p class="text-center text-sm text-gray-500 mb-6">
            Admin approval required after registration
        </p>

        <!-- Validation Errors -->
        <!-- @if ($errors->any())
            <div class="mb-4 bg-red-50 border border-red-200 text-red-700 p-3 rounded">
                <ul class="list-disc pl-4 text-sm">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif -->

        <form method="POST" action="{{ route('vendor.register.submit') }}" class="space-y-5 no-password-check">
            @csrf

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="text-xs text-gray-500">Full Name</label>
                    <input name="name" value="{{ old('name') }}"
                        class="w-full border border-gray-300 rounded-lg px-3 py-2 text-dark-600 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
                    @error('name')
                        <span class="text-red-500 text-xs">{{ $message }}</span>
                    @enderror
                </div>

                <div>
                    <label class="text-xs text-gray-500">Email *</label>
                    <input name="email" type="email" value="{{ old('email') }}"
                        class="w-full border border-gray-300 rounded-lg px-3 py-2 text-dark-600 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
                    @error('email')
                        <span class="text-red-500 text-xs">{{ $message }}</span>
                    @enderror
                </div>

                <div>
                    <label class="text-xs text-gray-500">Mobile Number</label>
                    <input name="phone" value="{{ old('phone') }}"
                        class="w-full border border-gray-300 rounded-lg px-3 py-2 text-dark-600 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
                    @error('phone')
                        <span class="text-red-500 text-xs">{{ $message }}</span>
                    @enderror
                </div>

                <div>
                    <label class="text-xs text-gray-500">Business / Shop Name</label>
                    <input name="business_name" value="{{ old('business_name') }}"
                        class="w-full border border-gray-300 rounded-lg px-3 py-2 text-dark-600 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
                    @error('business_name')
                        <span class="text-red-500 text-xs">{{ $message }}</span>
                    @enderror
                </div>
            </div>


            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="text-xs text-gray-500">Category</label>
                    <select name="category" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-dark-600 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
                        <option value="">Select Category</option>
                        @foreach($categories as $category)
                            <option value="{{ $category->name }}" {{ old('category') == $category->name ? 'selected' : '' }}>
                                {{ $category->name }}
                            </option>
                        @endforeach
                    </select>
                    @error('category')
                        <span class="text-red-500 text-xs">{{ $message }}</span>
                    @enderror
                </div>

                <div>
                    <label class="text-xs text-gray-500">Business Type</label>
                    <select name="business_type" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-dark-600 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
                        <option value="">Select</option>
                        <option value="Proprietor" {{ old('business_type') == 'Proprietor' ? 'selected' : '' }}>Proprietor</option>
                        <option value="Partnership" {{ old('business_type') == 'Partnership' ? 'selected' : '' }}>Partnership</option>
                        <option value="LLP" {{ old('business_type') == 'LLP' ? 'selected' : '' }}>LLP</option>
                        <option value="Private Limited" {{ old('business_type') == 'Private Limited' ? 'selected' : '' }}>Private Limited</option>
                    </select>
                    @error('business_type')
                        <span class="text-red-500 text-xs">{{ $message }}</span>
                    @enderror
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="text-xs text-gray-500">Password *</label>
                    <input type="password" name="password"
                           class="w-full border border-gray-300 rounded-lg px-3 py-2 text-dark-600 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
                    @error('password')
                        <span class="text-red-500 text-xs">{{ $message }}</span>
                    @enderror
                </div>

                <div>
                    <label class="text-xs text-gray-500">Confirm Password *</label>
                    <input type="password" name="confirm_password"
                           class="w-full border border-gray-300 rounded-lg px-3 py-2 text-dark-600 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">

                <!-- Country -->
                <div>
                    <label class="text-xs text-gray-500">Country</label>
                    <select name="country" id="country" class="w-full border border-gray-300 rounded-lg px-3 py-2">
                        <option value="">Select Country</option>
                    </select>
                    @error('country')
                        <span class="text-red-500 text-xs">{{ $message }}</span>
                    @enderror
                </div>

                <!-- State -->
                <div>
                    <label class="text-xs text-gray-500">State</label>
                    <select name="state" id="state" class="w-full border border-gray-300 rounded-lg px-3 py-2">
                        <option value="">Select State</option>
                    </select>
                    @error('state')
                        <span class="text-red-500 text-xs">{{ $message }}</span>
                    @enderror
                </div>

                <!-- City -->
                <div>
                    <label class="text-xs text-gray-500">City</label>
                    <select name="city" id="city_dropdown" class="w-full border border-gray-300 rounded-lg px-3 py-2">
                        <option value="">Select City</option>
                        @if(old('city'))
                            <option value="{{ old('city') }}" selected>{{ old('city') }}</option>
                        @endif
                    </select>
                    @error('city')
                        <span class="text-red-500 text-xs">{{ $message }}</span>
                    @enderror
                </div>

                 <!-- District -->
                <div>
                    <label class="text-xs text-gray-500">District</label>
                    <input type="text" name="district" id="district_input" value="{{ old('district') }}"
                           class="w-full border border-gray-300 rounded-lg px-3 py-2"
                           placeholder="Enter District">
                    @error('district')
                        <span class="text-red-500 text-xs">{{ $message }}</span>
                    @enderror
                </div>

               
                

            </div>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">

            <div>
                    <label class="text-xs text-gray-500">Pincode</label>
                    <input name="pincode" value="{{ old('pincode') }}" class="w-full border border-gray-300 rounded-lg px-3 py-2">
                    @error('pincode')
                        <span class="text-red-500 text-xs">{{ $message }}</span>
                    @enderror
                </div>
                
                <div>
                    <label class="text-xs text-gray-500">GST Number</label>
                    <input name="gst_number" placeholder="Ex: 27ABCDE1234F1Z5"
                           value="{{ old('gst_number') }}"
                           oninput="this.value = this.value.toUpperCase()"
                           class="w-full border border-gray-300 rounded-lg px-3 py-2 text-dark-600">
                    @error('gst_number')
                        <span class="text-red-500 text-xs">{{ $message }}</span>
                    @enderror
                </div>

                <!-- <div>
                    <label class="text-xs text-gray-500">GST %</label>
                    <input type="number" step="0.01" name="gst_percentage" value="{{ old('gst_percentage', 0) }}" min="0" max="100"
                           class="w-full border border-gray-300 rounded-lg px-3 py-2">
                </div> -->
                 <!-- Pincode -->
                

            </div>
            <!-- Full Address -->
                <div class="md:col-span-2">
                    <label class="text-xs text-gray-500">Full Address</label>
                    <textarea name="address" class="w-full border border-gray-300 rounded-lg px-3 py-2">{{ old('address') }}</textarea>
                    @error('address')
                        <span class="text-red-500 text-xs">{{ $message }}</span>
                    @enderror
                </div>

            <button class="w-full bg-indigo-600 hover:bg-indigo-700 text-white py-3 rounded-lg font-bold transition">
                Register as Vendor
            </button>

            <p class="text-center text-sm text-gray-600 mt-4">
                Already registered?
                <a href="{{ route('admin.login') }}" class="text-indigo-600 font-semibold">
                    Admin Login
                </a>
            </p>
        </form>

    </div>
</div>
@endsection



