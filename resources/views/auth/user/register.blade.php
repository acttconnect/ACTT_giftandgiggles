@extends('layouts.frontend')
@section('title', 'Join the Fun | Gifts & Giggles')

<style>
    header, footer, nav { display: none !important; }
</style>

@section('content')
<section class="min-h-screen flex items-center justify-center bg-gray-100 py-6 px-4">
    <div class="max-w-2xl w-full bg-white rounded-3xl shadow-xl p-8 border border-gray-100">
        
        <div class="text-center mb-8">
            <h2 class="text-3xl font-extrabold uppercase tracking-tight text-gray-900">Create Account</h2>
            <p class="text-xs text-gray-500 mt-1">Join the premium gifting community</p>
        </div>

        <form action="{{ route('user.register.submit') }}" method="POST" class="space-y-5">
        @csrf

        <!-- Basic Info -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
                <input type="text" name="name" value="{{ old('name') }}" placeholder="Full Name"
                    class="w-full border-2 border-gray-200 rounded-lg px-4 py-3">
            </div>

            <div>
                <input type="email" name="email" value="{{ old('email') }}" placeholder="Email"
                    class="w-full border-2 border-gray-200 rounded-lg px-4 py-3">
            </div>

            <div>
                <input type="text" name="phone" value="{{ old('phone') }}" placeholder="Phone Number"
                    class="w-full border-2 border-gray-200 rounded-lg px-4 py-3">
            </div>
        </div>

        <!-- Password -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <input type="password" name="password" placeholder="Password"
                class="w-full border-2 border-gray-200 rounded-lg px-4 py-3">
            <input type="password" name="password_confirmation" placeholder="Confirm Password"
                class="w-full border-2 border-gray-200 rounded-lg px-4 py-3">
        </div>

        <!-- Location -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">

            <select name="country" id="country" class="w-full border rounded-lg px-3 py-2">
                <option value="">Select Country</option>
            </select>

            <select name="state" id="state" class="w-full border rounded-lg px-3 py-2">
                <option value="">Select State</option>
            </select>

            <select name="city" id="city_dropdown" class="w-full border rounded-lg px-3 py-2">
                <option value="">Select City</option>
            </select>

            <input type="text" name="district" value="{{ old('district') }}" placeholder="District"
                class="w-full border rounded-lg px-3 py-2">

            <input type="text" name="pincode" value="{{ old('pincode') }}" placeholder="Pincode"
                class="w-full border rounded-lg px-3 py-2">

        </div>

        <!-- Address -->
        <textarea name="address" placeholder="Full Address"
            class="w-full border rounded-lg px-3 py-2">{{ old('address') }}</textarea>

        <button type="submit"
            class="w-full bg-blue-500 text-white py-3 rounded-lg font-bold">
            Register
        </button>

        </form>

        <div class="text-center mt-6">
            <a href="{{ route('login') }}" class="text-blue-500 text-sm">Already have account? Login</a>
        </div>

    </div>
</section>

<!-- LOCATION JS -->
<script>
document.addEventListener("DOMContentLoaded", function () {
    const countryDropdown = document.getElementById('country');
    const stateDropdown = document.getElementById('state');
    const cityDropdown = document.getElementById('city_dropdown');

    fetch('{{ asset("json/world.json") }}')
        .then(res => res.json())
        .then(data => {

            data.forEach(country => {
                countryDropdown.innerHTML += `<option value="${country.name}">${country.name}</option>`;
            });

            countryDropdown.addEventListener('change', function () {
                stateDropdown.innerHTML = '<option value="">Select State</option>';
                cityDropdown.innerHTML = '<option value="">Select City</option>';

                const selectedCountry = data.find(c => c.name === this.value);
                if(selectedCountry){
                    selectedCountry.states.forEach(state => {
                        stateDropdown.innerHTML += `<option value="${state.name}">${state.name}</option>`;
                    });
                }
            });

            stateDropdown.addEventListener('change', function () {
                cityDropdown.innerHTML = '<option value="">Select City</option>';

                const selectedCountry = data.find(c => c.name === countryDropdown.value);
                const selectedState = selectedCountry.states.find(s => s.name === this.value);

                if(selectedState){
                    selectedState.cities.forEach(city => {
                        cityDropdown.innerHTML += `<option value="${city.name}">${city.name}</option>`;
                    });
                }
            });

        });
});
</script>

@endsection