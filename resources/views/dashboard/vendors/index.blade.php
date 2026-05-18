@extends('layouts.dashboard')

@section('title', 'Vendors Management')

@section('content')

<div class="bg-white shadow rounded-xl p-6">

    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 mb-6">
    <div>
        <h1 class="text-xl font-bold text-gray-800">Vendor Management</h1>
    </div>

    <!-- <div class="flex flex-col sm:flex-row items-center gap-3 w-full sm:w-auto">
        <div class="relative w-full sm:w-64">
            <span class="absolute inset-y-0 left-0 pl-3 flex items-center text-gray-400">
                <i class="fas fa-search text-xs"></i>
            </span>
            <input type="text" id="commonTableSearch" placeholder="Search this table..." 
                    class="w-full pl-9 pr-4 py-2 border border-gray-300 rounded-lg text-sm focus:ring-1 focus:ring-indigo-500 outline-none transition-all">
        </div>

    </div> -->
</div>

    <div class="overflow-x-auto">
        <table id="vendortbl" class="display w-full text-sm">
            <thead class="bg-gray-50 text-gray-600 uppercase text-xs text-left">
                <tr>
                    <th class="p-3 text-left">Name</th>
                    <th class="p-3 text-left">Email</th>
                    <th class="p-3">Phone</th>
                    <th class="p-3">Location</th>
                    <th class="p-3">Address</th>
                    <th class="p-3">GST</th>
                    <th class="p-3">Status</th>
                    <th class="p-3">Actions</th>
                </tr>
            </thead>

            <tbody>
            @foreach($vendors as $vendor)
                <tr class="border-b hover:bg-gray-50">
                    <td class="p-3 font-medium text-left">{{ $vendor->name }}</td>
                    <td class="p-3 text-gray-600 text-left">{{ $vendor->email }}</td>
                    <td class="p-3 text-left">{{ $vendor->phone }}</td>
                   
                    <td class="p-3 text-left text-xs">
                    @if($vendor->city || $vendor->state)
                        <div class="font-medium text-gray-700">
                            {{ $vendor->city ?? '' }}{{ $vendor->city && $vendor->state ? ',' : '' }} {{ $vendor->state ?? '' }}
                        </div>
                    @endif

                    @if($vendor->pincode)
                        <div class="text-gray-500">
                            {{ $vendor->pincode }}
                        </div>
                    @endif

                    @if(!$vendor->city && !$vendor->state && !$vendor->pincode)
                        <span class="text-gray-400">N/A</span>
                    @endif
                </td>

                <td class="p-3 text-left text-xs text-gray-500 max-w-[200px] break-words">
                    {{ $vendor->address ?? 'N/A' }}
                </td>
                    

                    <td class="p-3 text-xs text-left">
                        {{ $vendor->gst_number ?? 'N/A' }}
                    </td>
                    <td class="p-3 text-left">
                        <span class="px-3 py-1 rounded-full text-xs font-medium
                        {{ $vendor->status === 'approved' ? 'bg-green-100 text-green-700' : 
                           ($vendor->status === 'rejected' ? 'bg-red-100 text-red-700' : 'bg-yellow-100 text-yellow-700') }}">
                            {{ ucfirst($vendor->status) }}
                        </span>
                    </td>

                    <td class="flex text-xs px-6 py-4 space-x-2 items-center justify-center">

                        <button
                    onclick="openViewVendorModal(
                    {{ $vendor->id }},
                    '{{ $vendor->name }}',
                    '{{ $vendor->email }}',
                    '{{ $vendor->phone }}',
                    '{{ $vendor->status }}',
                    '{{ $vendor->gst_number }}',
                    '{{ $vendor->gst_percentage }}',
                    '{{ $vendor->business_name }}',
                    '{{ $vendor->business_type }}',
                    '{{ $vendor->city }}',
                    '{{ $vendor->state }}',
                    '{{ $vendor->district }}',
                    '{{ $vendor->pincode }}',
                    '{{ $vendor->address }}',
                    '{{ $vendor->shipping_days }}',
                    '{{ $vendor->delivery_days }}'
                )"
                        class="px-2 py-1 bg-indigo-100 text-indigo-700 rounded">
                    View
                    </button>

                      <button
                        onclick="openEditVendorModal(
                            {{ $vendor->id }},
                            '{{ $vendor->name }}',
                            '{{ $vendor->email }}',
                            '{{ $vendor->phone }}',
                            '{{ $vendor->business_name }}',
                            '{{ $vendor->business_type }}'
                        )"
                        class="px-2 py-1 bg-yellow-100 text-yellow-700 rounded">
                        Edit
                        </button>

                        @if($vendor->status === 'approved')
                            <form action="{{ route('vendors.reject', $vendor) }}" method="POST" style="display:inline" onsubmit="return confirm('Reject vendor?')">
                                @csrf
                                @method('PATCH')
                                <button type="submit" class="px-2 py-1 bg-red-100 text-red-700 rounded">
                                    Reject
                                </button>
                            </form>
                        @else
                            <form action="{{ route('vendors.approve', $vendor) }}" method="POST" style="display:inline" onsubmit="return confirm('Approve vendor?')">
                                @csrf
                                @method('PATCH')
                                <button type="submit" class="px-2 py-1 bg-green-100 text-green-700 rounded">
                                    Approve
                                </button>
                            </form>
                        @endif

                        <form action="{{ route('vendors.destroy',$vendor) }}"
                              method="POST"
                              class="inline"
                              onsubmit="return confirm('Delete vendor?')">
                            @csrf @method('DELETE')
                            <button class="px-2 py-1 bg-gray-100 rounded">
                                Delete
                            </button>
                        </form>
                    </td>
                </tr>
            @endforeach
            </tbody>
        </table>
    </div>
</div>

<div id="viewVendorModal"
     class="hidden fixed inset-0 bg-black/60 flex items-center justify-center z-50">

    <div class="bg-white w-full max-w-3xl rounded-2xl shadow-2xl overflow-hidden">

        <!-- Header -->
        <div class="flex justify-between items-center px-6 py-4 border-b">
            <h3 class="text-xl font-bold text-gray-800">Vendor Profile</h3>
            <button onclick="closeAllVendorModals()" class="text-gray-500">✕</button>
        </div>

        <!-- Tabs -->
<div class="flex gap-2 p-2 bg-gray-100 rounded-xl mx-6 mt-4 shadow-inner">

    <button onclick="openVendorTab('detailsTab', this)" 
        class="tab-btn px-4 py-2 rounded-lg text-sm font-medium transition-all bg-white shadow text-indigo-600">
        Details
    </button>

    <button onclick="openVendorTab('productsTab', this)" 
        class="tab-btn px-4 py-2 rounded-lg text-sm font-medium text-gray-600 hover:bg-white hover:shadow">
        Products
    </button>

    <button onclick="openVendorTab('ordersTab', this)" 
        class="tab-btn px-4 py-2 rounded-lg text-sm font-medium text-gray-600 hover:bg-white hover:shadow">
        Orders
    </button>

</div>

        <!-- Tab Content -->
        <div class="p-6 text-sm bg-gray-50">

            <!-- TAB 1 -->
           <div id="detailsTab" class="tab-content space-y-4">

                <!-- Basic Info -->
                <div class="grid grid-cols-2 gap-4 mb-4">
                    <div><b>Name:</b> <span id="vName"></span></div>
                    <div><b>Status:</b> <span id="vStatus"></span></div>
                    <div><b>Email:</b> <span id="vEmail"></span></div>
                    <div><b>Phone:</b> <span id="vPhone"></span></div>
                </div>

                <hr class="my-4">

                <!-- Business -->
                <div class="grid grid-cols-2 gap-4 mb-4">
                    <div><b>Business:</b> <span id="vBusiness"></span></div>
                    <div><b>Type:</b> <span id="vType"></span></div>
                </div>

                <hr class="my-4">

                <!-- Location -->
                <div class="mb-4">
                    <p class="font-semibold mb-1">Location</p>
                    <p id="vLocation" class="text-gray-600"></p>
                </div>

                <!-- Address -->
                <div class="mb-4">
                    <p class="font-semibold mb-1">Address</p>
                    <p id="vAddress" class="text-gray-600"></p>
                </div>

                <hr class="my-4">

                <!-- GST -->
                <div class="grid grid-cols-2 gap-4 mb-4">
                    <div><b>GST Number:</b> <span id="vGst"></span></div>
                    <!-- <div><b>GST %:</b> <span id="vGstPercent"></span></div> -->
                </div>

                <hr class="my-4">

                <!-- Delivery Info -->
                <!-- <div class="grid grid-cols-2 gap-4">
                    <div><b>Shipping Days:</b> <span id="vShipping"></span></div>
                    <div><b>Delivery Days:</b> <span id="vDelivery"></span></div>
                </div> -->

            </div>

            <!-- Tab2 -->

            <div id="productsTab" class="tab-content hidden">

    <h4 class="font-semibold mb-3">Vendor Products</h4>

    <div class="overflow-y-auto max-h-60">
        <table class="w-full text-xs border">
            <thead class="bg-gray-100">
                <tr>
                    <th class="p-2 text-left">Product</th>
                    <th class="p-2">Price</th>
                    <th class="p-2">Stock</th>
                </tr>
            </thead>
            <tbody id="vendorProducts"></tbody>
        </table>
    </div>

</div>
<!-- Tab3 -->
<div id="ordersTab" class="tab-content hidden">

    <h4 class="font-semibold mb-3">Vendor Orders</h4>

    <div class="overflow-y-auto max-h-60">
        <table class="w-full text-xs border">
            <thead class="bg-gray-100">
    <tr>
        <th class="p-2">Order</th>
        <th class="p-2">Product</th>
        <th class="p-2">Qty</th>
        <th class="p-2">Amount</th>
        <th class="p-2">Payment</th>
        <th class="p-2">Status</th>
    </tr>
</thead>
            <tbody id="vendorOrders"></tbody>
        </table>
    </div>

</div>

        </div>

        <!-- Footer -->
        <div class="text-right px-6 py-4 border-t">
            <button onclick="closeAllVendorModals()"
                class="px-4 py-2 bg-gray-600 text-white rounded-lg">
                Close
            </button>
        </div>

    </div>
</div>

<!--<div id="addVendorModal"-->
<!--     class="hidden fixed inset-0 bg-black/60 flex items-center justify-center z-50">-->

<!--    <div class="bg-white w-full max-w-md rounded-xl p-6">-->
<!--        <h3 class="text-lg font-semibold mb-4">Add Vendor</h3>-->

<!--        <form method="POST" action="{{ route('vendors.store') }}">-->
<!--            @csrf-->

<!--            <input name="name" placeholder="Name"-->
<!--                   class="w-full border rounded-lg p-2 mb-3" required>-->

<!--            <input name="email" type="email" placeholder="Email"-->
<!--                   class="w-full border rounded-lg p-2 mb-3" required>-->

<!--            <input name="phone" placeholder="Phone"-->
<!--                   class="w-full border rounded-lg p-2 mb-3" required>-->

<!--            <input name="password" type="password"-->
<!--                   placeholder="Password"-->
<!--                   class="w-full border rounded-lg p-2 mb-3" required>-->

<!--            <input name="gst_number" placeholder="GST (optional)"-->
<!--                   class="w-full border rounded-lg p-2 mb-4">-->

<!--            <div class="flex justify-end gap-3">-->
<!--                <button type="button"-->
<!--                        onclick="closeAllVendorModals()"-->
<!--                        class="px-4 py-2 border rounded-lg">-->
<!--                    Cancel-->
<!--                </button>-->
<!--                <button class="px-4 py-2 bg-indigo-600 text-white rounded-lg">-->
<!--                    Save-->
<!--                </button>-->
<!--            </div>-->
<!--        </form>-->
<!--    </div>-->
<!--</div>-->

<div id="editVendorModal"
     class="hidden fixed inset-0 bg-black/60 flex items-center justify-center z-50">

    <div class="bg-white w-full max-w-md rounded-xl p-6">
        <h3 class="text-lg font-semibold mb-4">Edit Vendor</h3>

        <form method="POST" id="editVendorForm">
            @csrf
            @method('PUT')

            <!-- Name -->
            <input id="editName" name="name"
                   class="w-full border rounded-lg p-2 mb-3" placeholder="Name" required>

            <!-- Email -->
            <input id="editEmail" name="email"
                   class="w-full border rounded-lg p-2 mb-3" placeholder="Email">

            <!-- Phone -->
            <input id="editPhone" name="phone"
                   class="w-full border rounded-lg p-2 mb-3" placeholder="Phone" required>

            <!-- Business Name -->
            <input id="editBusiness" name="business_name"
                   class="w-full border rounded-lg p-2 mb-3" placeholder="Business Name">

            <!-- Business Type -->
            <div class="mb-3">
    <label class="text-xs text-gray-500">Business Type</label>
    <select id="editType" name="business_type"
        class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-indigo-500">

        <option value="">Select</option>
        <option value="Proprietor">Proprietor</option>
        <option value="Partnership">Partnership</option>
        <option value="LLP">LLP</option>
        <option value="Private Limited">Private Limited</option>
    </select>
</div>

            <div class="flex justify-end gap-3">
                <button type="button"
                        onclick="closeAllVendorModals()"
                        class="px-4 py-2 border rounded-lg">
                    Cancel
                </button>
                <button class="px-4 py-2 bg-indigo-600 text-white rounded-lg">
                    Update
                </button>
            </div>
        </form>
    </div>
</div>



@endsection