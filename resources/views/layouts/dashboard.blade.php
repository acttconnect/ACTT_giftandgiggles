<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'E-Commerce Admin')</title>
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <link rel="stylesheet" href="{{ asset('assets/backend/css/app.css') }}">

    <!-- Datatables -->
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/jquery.dataTables.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/buttons/2.4.1/css/buttons.dataTables.min.css">
    <style>
        .page-section { display: none; }
        .page-section.active { display: block; animation: fadeIn 0.5s; }
        @keyframes fadeIn { from { opacity: 0; } to { opacity: 1; } }
        .sidebar-link.active { background: rgba(255,255,255,0.1); color: white; }
        .card-hover:hover { transform: translateY(-5px); box-shadow: 0 10px 25px rgba(0,0,0,0.1); }

        /* =========================
   DataTable Tailwind Style
========================= */

/* Wrapper spacing */
.dataTables_wrapper {
    padding-top: 10px;
    font-family: inherit;
}

/* 🔍 Search Box */
.dataTables_filter {
    float: right;
    margin-bottom: 10px;
}

.dataTables_filter label {
    font-size: 14px;
    color: #374151;
}

.dataTables_filter input {
    border: 1px solid #d1d5db;
    padding: 6px 10px;
    border-radius: 8px;
    outline: none;
    margin-left: 5px;
    transition: 0.2s ease;
}

.dataTables_filter input:focus {
    border-color: #6366f1;
    box-shadow: 0 0 0 1px #6366f1;
}

/* 🔽 Length Dropdown */
.dataTables_length {
    margin-bottom: 10px;
}

.dataTables_length label {
    font-size: 14px;
    color: #374151;
}

.dataTables_length select {
    border: 1px solid #d1d5db;
    padding: 5px 8px;
    border-radius: 6px;
    outline: none;
    margin: 0 5px;
}

/* 🔘 Buttons */
.dt-buttons {
    margin-bottom: 12px;
}

button.dt-button {
    background: #6366f1 !important;
    color: #fff !important;
    border: none !important;
    padding: 6px 12px !important;
    margin-right: 6px !important;
    border-radius: 6px !important;
    font-size: 13px !important;
    transition: 0.2s ease;
}

button.dt-button:hover {
    background: #4f46e5 !important;
}

/* 📊 Table */
table.dataTable {
    border-collapse: collapse !important;
}

table.dataTable thead th {
    background-color: #f9fafb;
    color: #374151;
    font-weight: 600;
    padding: 10px;
    border-bottom: 1px solid #e5e7eb;
}

table.dataTable tbody td {
    padding: 10px;
    border-bottom: 1px solid #f3f4f6;
}

table.dataTable tbody tr:hover {
    background-color: #f9fafb;
}

/* 📄 Info text */
.dataTables_info {
    font-size: 13px;
    color: #6b7280;
    margin-top: 10px;
}

/* 📑 Pagination */
.dataTables_paginate {
    margin-top: 10px;
    text-align: right;
}

.dataTables_paginate .paginate_button {
    padding: 5px 10px !important;
    border-radius: 6px !important;
    border: 1px solid #e5e7eb !important;
    margin: 0 2px;
    background: #fff !important;
    color: #374151 !important;
    cursor: pointer;
}

.dataTables_paginate .paginate_button:hover {
    background: #f3f4f6 !important;
}

.dataTables_paginate .paginate_button.current {
    background: #6366f1 !important;
    color: #fff !important;
    border: none !important;
}

/* ❌ Disable button */
.dataTables_paginate .paginate_button.disabled {
    opacity: 0.5;
    cursor: not-allowed;
}

/* 🔄 Processing */
.dataTables_processing {
    background: #fff;
    border: 1px solid #e5e7eb;
    padding: 10px;
    border-radius: 6px;
}
    </style>
</head>
<body class="bg-gray-100">
    <!-- Page Loader -->
<div id="pageLoader"
     class="fixed inset-0 bg-white flex items-center justify-center z-[9999] transition-opacity duration-500">

    <div class="flex flex-col items-center gap-4">

        <!-- Spinner -->
        <div class="w-14 h-14 border-4 border-indigo-200 border-t-indigo-600 rounded-full animate-spin"></div>

        <!-- Text -->
        <span class="text-indigo-600 font-semibold tracking-wide">
            Loading...
        </span>

    </div>
</div>

    <div id="sidebarOverlay"
     class="fixed inset-0 bg-black/50 z-40 hidden transition-opacity duration-300">
    </div>
    <div class="flex h-screen overflow-hidden">
        @include('components.backend.sidebar')
        <div class="flex flex-col flex-1 overflow-hidden" id="mainWrapper">

            @include('components.backend.header')
            <main class="flex-1 overflow-y-auto p-6">
                @yield('content')
            </main>
            @include('components.backend.footer')
        </div>
    </div>
    @if(session('success'))
        <div id="toast"
            class="fixed top-5 right-5 bg-green-600 text-white px-5 py-3 rounded-lg shadow-lg z-50
                    flex items-center gap-3
                    animate-slide-in">
            <i class="fas fa-check-circle"></i>
            <span>{{ session('success') }}</span>
        </div>
        @endif 
        
                
        {{-- ERROR TOAST --}}
        @if(session('error'))
        <div id="toast-error"
            class="fixed top-5 right-5 bg-red-600 text-white px-5 py-3 rounded-lg shadow-lg z-50
                   flex items-center gap-3 animate-slide-in">
            <i class="fas fa-times-circle"></i>
            <span>{{ session('error') }}</span>
        </div>
        @endif
        
        
        {{-- VALIDATION ERRORS --}}
        @if ($errors->any())
        <div id="toast-validation"
            class="fixed top-5 right-5 bg-red-500 text-white px-5 py-3 rounded-lg shadow-lg z-50
                   flex flex-col gap-1 animate-slide-in max-w-sm">
            <div class="flex items-center gap-2 mb-1">
                <i class="fas fa-exclamation-circle"></i>
                <span class="font-semibold">Please fix the following:</span>
            </div>
        
            @foreach ($errors->all() as $error)
                <span class="text-sm">• {{ $error }}</span>
            @endforeach
        </div>
        @endif

             <!-- ✅ 1. jQuery FIRST -->
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

<!-- ✅ 2. app.js (ab safe hai) -->
<script src="{{ asset('assets/backend/js/app.js') }}"></script>

<!-- ✅ 3. DataTables -->
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>

<!-- ✅ 4. Buttons -->
<script src="https://cdn.datatables.net/buttons/2.4.1/js/dataTables.buttons.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.4.1/js/buttons.html5.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.4.1/js/buttons.print.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.4.1/js/buttons.flash.min.js"></script>

<!-- ✅ 5. Export libs -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.10.1/jszip.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.2.7/pdfmake.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.2.7/vfs_fonts.js"></script>
            
            <script>
        window.addEventListener("load", function () {
            const loader = document.getElementById("pageLoader");
        
            setTimeout(() => {
                loader.classList.add("opacity-0");
        
                setTimeout(() => {
                    loader.style.display = "none";
                }, 500);
        
            }, 500); // optional small delay
        });

        // Vendor
       
$(document).ready(function() {

    console.log("DataTable start");

    let table = $('#vendortbl').DataTable({
        dom: 'Bfrtip',
        buttons: ['copy', 'csv', 'excel', 'pdf', 'print']
    });

    $('#commonTableSearch').on('keyup', function () {
        table.search(this.value).draw();
    });

});

// Customer 

$(document).ready(function() {

    console.log("DataTable start");

    let table = $('#customertbl').DataTable({
        dom: 'Bfrtip',
        buttons: ['copy', 'csv', 'excel', 'pdf', 'print']
    });

    $('#commonTableSearch').on('keyup', function () {
        table.search(this.value).draw();
    });

});

// Product
$(document).ready(function() {

    console.log("DataTable start");

    let table = $('#producttbl').DataTable({
        dom: 'Bfrtip',
        buttons: ['copy', 'csv', 'excel', 'pdf', 'print']
    });

    $('#commonTableSearch').on('keyup', function () {
        table.search(this.value).draw();
    });

});

// Order
$(document).ready(function() {

    console.log("DataTable start");

    let table = $('#ordertbl').DataTable({
        dom: 'Bfrtip',
        buttons: ['copy', 'csv', 'excel', 'pdf', 'print']
    });

    $('#commonTableSearch').on('keyup', function () {
        table.search(this.value).draw();
    });

});

//prductreport

$(document).ready(function() {

    console.log("DataTable start");

    let table = $('#productreport').DataTable({
        dom: 'Bfrtip',
        buttons: ['copy', 'csv', 'excel', 'pdf', 'print']
    });

    $('#commonTableSearch').on('keyup', function () {
        table.search(this.value).draw();
    });

});
///////////////////////////////
document.addEventListener('DOMContentLoaded', function () {

    document.getElementById('notificationBtn').addEventListener('click', function () {
        document.getElementById('notificationDropdown').classList.toggle('hidden');
    });

});

function markRead(e, id) {

    e.preventDefault();
    e.stopPropagation();

    fetch(`/dashboard/mark-notification-read/${id}`, {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': '{{ csrf_token() }}',
            'Content-Type': 'application/json'
        }
    })
    .then(res => res.json())
    .then(data => {
        if (data.success) {

            let item = e.currentTarget;

            // bg remove
            item.classList.remove('bg-gray-100');

            // halka text
            item.classList.add('opacity-60');

            // green dot remove instantly
            let dot = item.querySelector('.notif-dot');
            if (dot) {
                dot.remove();
            }

            // count reduce
            let countEl = document.querySelector('#notificationBtn span');
            let count = parseInt(countEl.innerText);

            if (count > 0) {
                countEl.innerText = count - 1;
            }
        }
    })
    .catch(err => console.log(err));
}

////
// location 
@if(isset($user))
document.addEventListener("DOMContentLoaded", function () {
    const countryDropdown = document.getElementById('country');
    const stateDropdown = document.getElementById('state');
    const cityDropdown = document.getElementById('city_dropdown');

    fetch('{{ asset("json/world.json") }}')
        .then(res => res.json())
        .then(data => {

            // ✅ EDIT MODE VALUES
            const oldCountry = "{{ old('country', $user->country) }}";
            const oldState = "{{ old('state', $user->state) }}";
            const oldCity = "{{ old('city', $user->city) }}";

            // Populate countries
            data.forEach(country => {
                countryDropdown.innerHTML += `<option value="${country.name}" ${country.name === oldCountry ? 'selected' : ''}>${country.name}</option>`;
            });

            // Populate states (edit case)
            if(oldCountry){
                const selectedCountry = data.find(c => c.name === oldCountry);
                if(selectedCountry){
                    selectedCountry.states.forEach(state => {
                        stateDropdown.innerHTML += `<option value="${state.name}" ${state.name === oldState ? 'selected' : ''}>${state.name}</option>`;
                    });
                }
            }

            // Populate cities (edit case)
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
@endif

</script>

</body>
</html>