@extends('layouts.dashboard')
@section('title','Orders Management')

@section('content')

<div class="bg-white rounded-xl shadow p-6">
<div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 mb-6">
    <div>
        <h1 class="text-xl font-bold text-gray-800">Order Management</h1>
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
        <table class="w-full text-sm" id="ordertbl">
           <thead class="bg-gray-100 text-xs uppercase text-gray-600">
        <tr>
            <th class="p-3 text-left">Order</th>
            <th class="p-3 text-left">Product</th>
            @if(Auth::guard('admin')->check())
                <th class="p-3 text-left">Vendor</th>
            @endif
            <th class="p-3 text-left">Customer</th>
            <th class="p-3 text-left">Location</th>
            <th class="p-3">Total</th>
            <th class="p-3">Date</th>
            <th class="p-3 text-center">Status</th>
            <th class="p-3 text-center">Action</th>
        </tr>
        </thead>

            <tbody>
@foreach($orders as $order)

@php
    $item = $order->items->first();
    $product = $item->product ?? null;
    $vendor = $product->vendor ?? null;

    $colors = [
        'pending'    => 'bg-yellow-100 text-yellow-700',
        'processing' => 'bg-blue-100 text-blue-700',
        'delivered'  => 'bg-green-100 text-green-700',
        'cancelled'  => 'bg-red-100 text-red-700',
    ];

    $status = $order->status ?? 'pending';
@endphp

<tr class="border-b hover:bg-gray-50">

    <!-- ORDER -->
    <td class="p-3 font-semibold text-indigo-600">
        #ORD-{{ $order->id }}
    </td>

    <!-- PRODUCT -->
    <td class="p-3">
        @if($product)
            <div class="flex items-center gap-2">
                <img src="{{ asset($product->image) }}"
                     class="w-10 h-10 rounded object-cover">
                <div>
                    <div class="font-medium text-sm">{{ $product->name }}</div>
                    <div class="text-xs text-gray-500">
                        Qty: {{ $item->quantity }}
                    </div>
                </div>
            </div>
        @else
            <span class="text-gray-400 text-sm">N/A</span>
        @endif
    </td>

    @if(Auth::guard('admin')->check())
<td class="p-3 text-sm">
    {{ $vendor->business_name ?? 'N/A' }}
    <div class="text-xs text-gray-500">
        {{ $vendor->city ?? '' }}
    </div>
</td>
@endif

    <!-- CUSTOMER -->
    <td class="p-3">
        <div class="font-medium">{{ $order->name }}</div>
        <div class="text-xs text-gray-500">{{ $order->phone }}</div>
    </td>

    <!-- LOCATION -->
    <td class="p-3 text-xs text-gray-600">
        @if($order->city || $order->state || $order->pincode)
            {{ $order->city ?? '' }}
            {{ $order->state ? ', '.$order->state : '' }} <br>
            {{ $order->pincode ?? '' }}
        @else
            {{ $order->address ?? 'Not available' }}
        @endif
    </td>

    <!-- TOTAL -->
    <td class="p-3 font-semibold">
         ₹{{ number_format($order->total ?? 0, 2) }}
    </td>

    <!-- DATE -->
    <td class="p-3 text-gray-500">
        {{ $order->created_at->format('d M Y') }}
    </td>

    <!-- STATUS -->
    <td class="p-3 text-center">
        <span class="px-3 py-1 rounded-full text-xs font-semibold {{ $colors[$status] }}">
            {{ ucfirst($status) }}
        </span>
    </td>

    <!-- ACTION -->
    <td class="p-3 text-center">
        <div class="flex justify-center gap-2">
            <button onclick='viewOrderDetails({!! $order->toJson() !!})'
                    class="px-3 py-1 text-xs bg-indigo-100 text-indigo-700 rounded">
                View
            </button>

            @if(Auth::guard('admin')->check() || Auth::guard('vendor')->check())
                <button onclick='openStatusModal(@json($order))'
                        class="px-3 py-1 text-xs bg-yellow-100 text-yellow-700 rounded">
                    Status
                </button>
            @endif
        </div>
    </td>

</tr>

@endforeach
</tbody>
        </table>
    </div>

    <div class="mt-6">
        {{ $orders->links() }}
    </div>
</div>

{{-- VIEW ITEMS MODAL --}}
<div id="viewOrderModal" class="hidden fixed inset-0 bg-black/70 z-50 flex items-center justify-center">
    <div class="bg-white w-full max-w-lg rounded-xl shadow flex flex-col max-h-[85vh]">

        <div class="p-4 border-b flex justify-between bg-gray-50">
            <h3 class="font-bold">Order Items</h3>
            <button onclick="closeOrderModals()" class="text-2xl">&times;</button>
        </div>

        <div id="orderItemsContainer" class="p-6 overflow-y-auto space-y-4"></div>
    </div>
</div>

{{-- STATUS MODAL --}}
<div id="statusModal" class="hidden fixed inset-0 bg-black/60 z-50 flex items-center justify-center">
    <div class="bg-white w-80 rounded-xl p-6">
        <h3 class="font-bold mb-4">Update Status</h3>

        <form id="statusForm" method="POST">
            @csrf
            @method('PUT')

            <select name="status" id="order_status" class="w-full border rounded p-2 mb-4">
                <option value="pending">Pending</option>
                <option value="processing">Processing</option>
                <option value="delivered">Delivered</option>
                <option value="cancelled">Cancelled</option>
            </select>

            <div class="flex justify-end gap-2">
                <button type="button" onclick="closeOrderModals()">Cancel</button>
                <button class="bg-indigo-600 text-white px-4 py-2 rounded">Update</button>
            </div>
        </form>
    </div>
</div>
<script>
 
    window.authUserId = {{ auth()->id() ?? '0' }};
    window.authUserRole = "{{ auth()->user()->role ?? '' }}";
</script>

@endsection
