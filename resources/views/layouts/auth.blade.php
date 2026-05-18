<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Authentication') - E-Commerce</title>
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        .bg-auth {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        }
        .card-hover {
            transition: all 0.3s ease;
        }
        .card-hover:hover {
            transform: translateY(-5px);
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1);
        }
        .input-focus:focus {
            border-color: #667eea;
            box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
        }
    </style>
</head>
<body class="bg-auth min-h-screen flex items-center justify-center p-4">
    @yield('content')
    
    <script>
        // Toggle password visibility
        function togglePassword(inputId) {
            const input = document.getElementById(inputId);
            const icon = input.nextElementSibling.querySelector('i');
            if (input.type === 'password') {
                input.type = 'text';
                icon.classList.remove('fa-eye');
                icon.classList.add('fa-eye-slash');
            } else {
                input.type = 'password';
                icon.classList.remove('fa-eye-slash');
                icon.classList.add('fa-eye');
            }
        }

        // Form validation
        document.addEventListener('DOMContentLoaded', function() {
            const forms = document.querySelectorAll('form');
            forms.forEach(form => {
                form.addEventListener('submit', function(e) {
                    const password = this.querySelector('input[type="password"]');
                    const confirmPassword = this.querySelector('input[name="password_confirmation"]');
                    
                    if (password && confirmPassword && password.value !== confirmPassword.value) {
                        e.preventDefault();
                        alert('Passwords do not match!');
                        return false;
                    }
                    
                    // Show loading state
                    const submitBtn = this.querySelector('button[type="submit"]');
                    if (submitBtn) {
                        submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i> Processing...';
                        submitBtn.disabled = true;
                    }
                });
            });

            // Role selection for vendor registration
            const roleRadios = document.querySelectorAll('input[name="role"]');
            const businessFields = document.getElementById('business-fields');
            
            if (roleRadios.length > 0 && businessFields) {
                roleRadios.forEach(radio => {
                    radio.addEventListener('change', function() {
                        if (this.value === 'business') {
                            businessFields.classList.remove('hidden');
                        } else {
                            businessFields.classList.add('hidden');
                        }
                    });
                });
            }
        });

        //////////////////////////////
        document.addEventListener("DOMContentLoaded", function () {
    const countryDropdown = document.getElementById('country');
    const stateDropdown = document.getElementById('state');
    const cityDropdown = document.getElementById('city_dropdown');

    fetch('{{ asset("json/world.json") }}')
        .then(res => res.json())
        .then(data => {
            const oldCountry = "{{ old('country') }}";
            const oldState = "{{ old('state') }}";
            const oldCity = "{{ old('city') }}";

            // Populate countries
            data.forEach(country => {
                countryDropdown.innerHTML += `<option value="${country.name}" ${country.name === oldCountry ? 'selected' : ''}>${country.name}</option>`;
            });

            // Populate old states
            if(oldCountry){
                const selectedCountry = data.find(c => c.name === oldCountry);
                if(selectedCountry){
                    selectedCountry.states.forEach(state => {
                        stateDropdown.innerHTML += `<option value="${state.name}" ${state.name === oldState ? 'selected' : ''}>${state.name}</option>`;
                    });
                }
            }

            // Populate old cities
            if(oldCountry && oldState){
                const selectedCountry = data.find(c => c.name === oldCountry);
                if(selectedCountry){
                    const selectedState = selectedCountry.states.find(s => s.name === oldState);
                    if(selectedState){
                        selectedState.cities.forEach(city => {
                            cityDropdown.innerHTML += `<option value="${city.name}" ${city.name === oldCity ? 'selected' : ''}>${city.name}</option>`;
                        });
                    }
                }
            }

            // On country change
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

            // On state change
            stateDropdown.addEventListener('change', function () {
                cityDropdown.innerHTML = '<option value="">Select City</option>';
                const selectedCountry = data.find(c => c.name === countryDropdown.value);
                if(selectedCountry){
                    const selectedState = selectedCountry.states.find(s => s.name === this.value);
                    if(selectedState){
                        selectedState.cities.forEach(city => {
                            cityDropdown.innerHTML += `<option value="${city.name}">${city.name}</option>`;
                        });
                    }
                }
            });
        })
        .catch(err => console.error(err));
});
    </script>
</body>
</html>