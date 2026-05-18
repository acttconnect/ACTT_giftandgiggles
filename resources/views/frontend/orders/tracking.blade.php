@php
    $steps = [
        'pending' => 1,
        'processing' => 2,
        'shipped' => 3,
        'delivered' => 4
    ];

    $current = $steps[$order->status] ?? 0;
@endphp

<div class="space-y-6">

    {{-- ORDER ID --}}
    <p class="text-sm text-gray-700">
        <strong>Order ID:</strong> #{{ $order->id }}
    </p>

    {{-- CANCELLED --}}
    @if($order->status == 'cancelled')

        <div class="bg-red-100 text-red-600 p-4 rounded-lg font-semibold">
            This order has been cancelled.
        </div>

    @else

    {{-- PROGRESS BAR --}}
    <div class="relative flex justify-between items-center mt-8">

        {{-- BACK LINE --}}
        <div class="absolute top-4 left-0 w-full h-1 bg-gray-200"></div>

        @foreach(['Confirmed','Processing','Shipped','Delivered'] as $index => $label)

            <div class="flex flex-col items-center relative z-10 flex-1">

                <div class="w-8 h-8 rounded-full flex items-center justify-center text-white font-bold
                    {{ ($index+1) <= $current ? 'bg-orange-500' : 'bg-gray-300' }}">

                    {{ ($index+1) <= $current ? '✓' : '' }}

                </div>

                <span class="text-xs mt-2 text-gray-600">{{ $label }}</span>

            </div>

        @endforeach

    </div>

    {{-- SHIPPING INFO --}}
    <div class="bg-gray-100 p-4 rounded-lg text-sm mt-6">

        <p>
            <strong>Shipping Time:</strong> 
            {{ $shippingDays }} days
        </p>

        <p>
            <strong>Expected Delivery:</strong> 
            {{ $deliveryDate->format('d M Y') }}
        </p>

    </div>

    {{-- ORDER DATE --}}
    <div class="text-sm text-gray-600">
        Order Placed On: {{ $order->created_at->format('d M Y') }}
    </div>

    @endif

</div>