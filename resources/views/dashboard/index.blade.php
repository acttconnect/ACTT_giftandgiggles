@extends('layouts.dashboard')

@section('title', 'Dashboard')

@section('content')
<div class="mb-8 flex flex-col md:flex-row md:items-center justify-between gap-4">
    <div>
        <h1 class="text-3xl font-extrabold text-gray-900 tracking-tight">
            {{ auth()->user()->role === 'admin' ? 'Admin Overview' : 'Vendor Dashboard' }}
        </h1>
        <p class="text-gray-500 mt-1 text-sm sm:text-base">
            Welcome back, {{ auth()->user()->name }}! Here's what's happening today.
        </p>
    </div>

    <!-- ................... -->
     @if(auth()->user()->role === 'vendor')
     <div class="relative ml-auto">
    <button id="notificationBtn" class="relative">
        <i class="fas fa-bell text-xl text-gray-600"></i>

        <span class="absolute -top-1 -right-1 bg-red-500 text-white text-xs px-1.5 rounded-full">
            {{ $unreadCount }}
        </span>
    </button>

    <div id="notificationDropdown" class="hidden absolute right-0 mt-2 w-80 bg-white shadow-lg rounded-xl border z-50">

        <div class="p-4 border-b font-bold">Notifications</div>

        <div class="max-h-80 overflow-y-auto">
            @forelse($notifications ?? [] as $notif)
    <div class="p-3 border-b hover:bg-gray-50 cursor-pointer flex items-start gap-2
    {{ $notif->is_read ? 'opacity-60' : 'bg-gray-100' }}"
    onclick="markRead(event, {{ $notif->id }})">

    <!-- ✅ GREEN DOT -->
   @if(!$notif->is_read)
    <span class="notif-dot mt-1 w-2 h-2 bg-green-500 rounded-full"></span>
@else
    <span class="mt-1 w-2 h-2"></span>
@endif

    <div>
        <p class="text-sm font-semibold">
            {{ $notif->notification->title }}
        </p>

        <p class="text-xs text-gray-500">
            {{ $notif->notification->message }}
        </p>
    </div>
</div>
@empty
    <div class="p-4 text-center text-gray-400">No notifications</div>
@endforelse
        </div>

    </div>
</div>
@endif
     <!-- ..................... -->
    <!--<div class="flex gap-3">-->
    <!--    <button class="bg-white border border-gray-200 text-gray-700 px-4 py-2 rounded-lg text-sm font-semibold shadow-sm hover:bg-gray-50 transition">-->
    <!--        <i class="fas fa-download mr-2 text-gray-400"></i> Export Report-->
    <!--    </button>-->
    <!--</div>-->
</div>

<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-10">
    @if(auth()->user()->role === 'admin')
        <div class="bg-white rounded-2xl border border-gray-100 p-6 shadow-sm hover:shadow-md transition-all group">
            <div class="flex items-center justify-between mb-4">
                <div class="p-3 rounded-xl bg-indigo-50 text-indigo-600 group-hover:bg-indigo-600 group-hover:text-white transition-colors">
                    <i class="fas fa-user-friends text-xl"></i>
                </div>
                <span class="text-green-500 text-xs font-bold bg-green-50 px-2 py-1 rounded-lg">+12%</span>
            </div>
            <p class="text-sm font-medium text-gray-500">Total Customers</p>
            <p class="text-2xl font-bold text-gray-900 mt-1">{{ number_format($totalUsers) }}</p>
        </div>
        
        <div class="bg-white rounded-2xl border border-gray-100 p-6 shadow-sm hover:shadow-md transition-all group">
            <div class="flex items-center justify-between mb-4">
                <div class="p-3 rounded-xl bg-emerald-50 text-emerald-600 group-hover:bg-emerald-600 group-hover:text-white transition-colors">
                    <i class="fas fa-store text-xl"></i>
                </div>
            </div>
            <p class="text-sm font-medium text-gray-500">Total Vendors</p>
            <p class="text-2xl font-bold text-gray-900 mt-1">{{ number_format($totalVendors) }}</p>
        </div>
    @else
        <div class="bg-white rounded-2xl border border-gray-100 p-6 shadow-sm hover:shadow-md transition-all group">
            <div class="flex items-center justify-between mb-4">
                <div class="p-3 rounded-xl bg-blue-50 text-blue-600 group-hover:bg-blue-600 group-hover:text-white transition-colors">
                    <i class="fas fa-box text-xl"></i>
                </div>
            </div>
            <p class="text-sm font-medium text-gray-500">My Total Products</p>
            <p class="text-2xl font-bold text-gray-900 mt-1">{{ number_format($totalProducts) }}</p>
        </div>

        <div class="bg-white rounded-2xl border border-gray-100 p-6 shadow-sm hover:shadow-md transition-all group">
            <div class="flex items-center justify-between mb-4">
                <div class="p-3 rounded-xl bg-purple-50 text-purple-600 group-hover:bg-purple-600 group-hover:text-white transition-colors">
                    <i class="fas fa-check-circle text-xl"></i>
                </div>
            </div>
            <p class="text-sm font-medium text-gray-500">Shop Status</p>
            <p class="text-2xl font-bold text-green-600 mt-1">Active</p>
        </div>
    @endif

    <div class="bg-white rounded-2xl border border-gray-100 p-6 shadow-sm hover:shadow-md transition-all group">
        <div class="flex items-center justify-between mb-4">
            <div class="p-3 rounded-xl bg-amber-50 text-amber-600 group-hover:bg-amber-600 group-hover:text-white transition-colors">
                <i class="fas fa-shopping-cart text-xl"></i>
            </div>
        </div>
        <p class="text-sm font-medium text-gray-500">Pending Orders</p>
        <p class="text-2xl font-bold text-gray-900 mt-1">{{ $pendingOrders }}</p>
    </div>

    <div class="bg-white rounded-2xl border border-gray-100 p-6 shadow-sm hover:shadow-md transition-all group">
        <div class="flex items-center justify-between mb-4">
            <div class="p-3 rounded-xl bg-rose-50 text-rose-600 group-hover:bg-rose-600 group-hover:text-white transition-colors">
                <i class="fas fa-rupee-sign text-xl"></i>
            </div>
        </div>
        <p class="text-sm font-medium text-gray-500">{{ auth()->user()->role === 'admin' ? 'Total Platform Revenue' : 'My Total Earnings' }}</p>
        @if($user->role === 'admin')
        <p class="text-2xl font-bold text-gray-900 mt-1">₹{{ number_format($totalRevenue, 2) }}</p>
        @elseif($user->role === 'vendor')
        <p class="text-2xl font-bold text-gray-900 mt-1">₹{{ number_format($vendorOrderTotal, 2) }}</p>
        @endif
       
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
    
    <div class="{{ auth()->user()->role === 'admin' ? 'lg:col-span-2' : 'lg:col-span-3' }} bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">
        <div class="p-6 border-b border-gray-50 flex justify-between items-center">
            <h2 class="text-lg font-bold text-gray-800">Recent Orders</h2>
            <a href="{{ route('orders') }}" class="text-indigo-600 text-sm font-semibold hover:underline">View All</a>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-4 py-3 text-xs font-bold">Order</th>
                        <th class="px-4 py-3 text-xs font-bold">Product</th>
                        @if(auth()->user()->role === 'admin')
                        <th class="px-4 py-3 text-xs font-bold">Vendor</th>
                        @endif
                        <th class="px-4 py-3 text-xs font-bold">Customer</th>
                        <th class="px-4 py-3 text-xs font-bold">Location</th>
                        <th class="px-4 py-3 text-xs font-bold">Status</th>
                    </tr>
                    </thead>
              <tbody class="divide-y divide-gray-50">
@forelse($recentOrders as $order)

@php
    $item = $order->items->first(); 
    $product = $item->product ?? null;
    $vendor = $product->vendor ?? null;
@endphp

<tr class="hover:bg-gray-50 transition">

    <!-- ORDER -->
    <td class="px-4 py-3 font-semibold text-gray-700">
        #ORD-{{ $order->id }}
    </td>

    <!-- PRODUCT -->
    <td class="px-4 py-3">
        @if($product)
            <div class="flex items-center gap-2">
                <img src="{{ asset($product->image) }}"
                     class="w-10 h-10 rounded object-cover">
                <div>
                    <p class="text-sm font-semibold">{{ $product->name }}</p>
                    <p class="text-xs text-gray-500">
                        Qty: {{ $item->quantity }}
                    </p>
                </div>
            </div>
        @else
            <span class="text-gray-400 text-sm">N/A</span>
        @endif
    </td>

    @if(auth()->user()->role === 'admin')
    <td class="px-4 py-3 text-sm">
        {{ $vendor->business_name ?? 'N/A' }}
        <p class="text-xs text-gray-500">
            {{ $vendor->city ?? '' }}
        </p>
    </td>
    @endif

    <!-- CUSTOMER -->
    <td class="px-4 py-3">
        <p class="text-sm font-medium text-gray-900">
            {{ $order->user->name ?? 'Guest' }}
        </p>
        <p class="text-xs text-gray-500">
            {{ $order->phone }}
        </p>
    </td>

    <!-- LOCATION -->
   <td class="px-4 py-3 text-xs text-gray-600">

    @if($order->address)
        {{ $order->address }}
    @else
        <span class="text-gray-400 italic">Not available</span>
    @endif

</td>

    <!-- STATUS -->
    <td class="px-4 py-3 text-sm">
        <span class="px-2.5 py-1 rounded-full text-xs font-bold
                                {{ $order->status == 'delivered' ? 'bg-green-100 text-green-700' : 'bg-amber-100 text-amber-700' }}">
                                {{ strtoupper($order->status) }}
                            </span>
    </td>

    

</tr>

@empty
<tr>
    <td colspan="7" class="px-6 py-10 text-center text-gray-400">
        No recent orders found.
    </td>
</tr>
@endforelse
</tbody>
            </table>
        </div>
    </div>

    @if(auth()->user()->role === 'admin')
    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm flex flex-col">
        <div class="p-6 border-b border-gray-50">
            <h2 class="text-lg font-bold text-gray-800">Vendor Requests</h2>
        </div>
        <div class="p-6 space-y-6 flex-1">
            @forelse($vendorRequests as $request)
            <div class="flex items-center justify-between group">
                <div class="flex items-center gap-3">
                    <div class="h-10 w-10 rounded-full bg-indigo-100 flex items-center justify-center text-indigo-700 font-bold">
                        {{ substr($request->name, 0, 1) }}
                    </div>
                    <div>
                        <p class="text-sm font-bold text-gray-800">{{ $request->name }}</p>
                        <p class="text-xs text-gray-500">{{ $request->email }}</p>
                    </div>
                </div>
                <a href="{{ route('vendors') }}" class="p-2 text-gray-400 hover:text-indigo-600 transition">
                    <i class="fas fa-chevron-right"></i>
                </a>
            </div>
            @empty
            <div class="text-center py-10">
                <i class="fas fa-envelope-open text-gray-200 text-4xl mb-2"></i>
                <p class="text-gray-400 text-sm">No new requests.</p>
            </div>
            @endforelse
        </div>
        @if(count($vendorRequests) > 0)
        <div class="p-4 border-t border-gray-50 text-center">
            <a href="{{ route('vendors') }}" class="text-sm font-bold text-indigo-600 hover:text-indigo-800">Manage Requests</a>
        </div>
        @endif
    </div>
    @endif
</div>
@endsection
<script>


</script>