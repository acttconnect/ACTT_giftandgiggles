@extends('layouts.dashboard')
@section('title','Product Sales Report')

@section('content')

<div class="bg-white rounded-xl shadow p-6">

    <!-- HEADER -->
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 mb-6">
        <div class="mb-4 text-right font-bold text-lg">
            Total Sales: ₹{{ number_format($sales->sum('price')) }}
        </div>
        <div>
            @if(auth()->guard('admin')->check())
                <h1 class="text-xl font-bold text-gray-800">Admin Report (All Sales)</h1>
            @else
                <h1 class="text-xl font-bold text-gray-800">Vendor Report (Your Sales)</h1>
            @endif
        </div>
    </div>

    <!-- TABLE -->
    <div class="overflow-x-auto">
        <table class="w-full text-sm" id="productreport">

            <thead class="bg-gray-100 text-xs uppercase text-gray-600">
                <tr>
                    <th class="p-3 text-left">Product</th>

                    @if(auth()->guard('admin')->check())
                        <th class="p-3 text-left">Vendor</th>
                    @endif

                    <th class="p-3 text-left">Customer</th>
                    <th class="p-3 text-left">Location</th>
                    <th class="p-3 text-center">Qty</th>
                    <th class="p-3 text-right">Price</th>
                </tr>
            </thead>

            <tbody>
                @foreach($sales as $item)

                <tr class="border-b hover:bg-gray-50">

                    <!-- PRODUCT -->
                    <td class="p-3">
                        <div class="flex items-center gap-3">
                            <img src="{{ asset($item->product->image ?? 'default.png') }}"
                                 class="w-10 h-10 rounded object-cover">

                            <div>
                                <div class="font-medium text-gray-800">
                                    {{ $item->product->name ?? '-' }}
                                </div>
                            </div>
                        </div>
                    </td>

                    <!-- VENDOR (ADMIN ONLY) -->
                    @if(auth()->guard('admin')->check())
                        <td class="p-3 text-sm">
                            {{ $item->product->vendor->business_name ?? '-' }}
                            <div class="text-xs text-gray-500">
                                {{ $item->product->vendor->city ?? '' }}
                            </div>
                        </td>
                    @endif

                    <!-- CUSTOMER -->
                    <td class="p-3">
                        <div class="font-medium">
                            {{ $item->order->user->name ?? '-' }}
                        </div>
                        <div class="text-xs text-gray-500">
                            {{ $item->order->user->email ?? '' }}
                        </div>
                    </td>

                    <!-- LOCATION -->
                    <td class="p-3 text-xs text-gray-600">
                        {{ $item->order->user->city ?? '-' }},
                        {{ $item->order->user->state ?? '' }}
                    </td>

                    <!-- QTY -->
                    <td class="p-3 text-center">
                        {{ $item->quantity }}
                    </td>

                    <!-- PRICE -->
                    <td class="p-3 text-right font-semibold text-indigo-600">
                        ₹{{ number_format($item->price * $item->quantity) }}
                    </td>

                </tr>

                @endforeach
            </tbody>

        </table>
    </div>

</div>

@endsection