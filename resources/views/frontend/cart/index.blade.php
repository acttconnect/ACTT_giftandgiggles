@extends('layouts.frontend')

@section('title','Cart')

@section('content')

@include('components.frontend.breadcrumb', ['page_name' => 'My Cart'])

<div class="max-w-7xl mx-auto px-4 py-6">

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

    {{-- LEFT : CART ITEMS --}}
    <div class="lg:col-span-2 space-y-4">

        {{-- FREE SHIPPING --}}
        <div class="bg-green-50 text-green-700 text-sm px-4 py-2 rounded-lg flex items-center gap-2">
            <i class="fa-solid fa-circle-check"></i>
            Free shipping on all items in your cart
        </div>

        @forelse($cartItems as $item)
        <div class="border rounded-xl p-4 flex gap-4 items-start bg-white shadow-sm">

            {{-- IMAGE --}}
            <div class="w-24 h-24 bg-gray-50 rounded-lg flex items-center justify-center">
                <img src="{{ asset($item->image) }}"
                     class="max-h-full max-w-full object-contain"
                     alt="{{ $item->name }}">
            </div>

            {{-- INFO --}}
            <div class="flex-1">
                <h3 class="text-sm font-semibold mb-1">
                    {{ $item->name }}
                </h3>

                {{-- PRICE --}}
                <div class="flex items-center gap-2">
                    <span class="text-orange-600 font-bold text-lg">
                        ₹{{ number_format($item->price,2) }}
                    </span>

                    @if($item->actual_price > $item->price)
                        <span class="line-through text-xs text-gray-400">
                            ₹{{ number_format($item->actual_price,2) }}
                        </span>
                    @endif
                </div>

                <p class="text-xs text-gray-500 mt-1">
                    Total: ₹{{ number_format($item->price * $item->quantity,2) }}
                </p>
            </div>

            {{-- QTY + REMOVE --}}
            <div class="flex flex-col items-end gap-2">

                <select
                    class="border rounded px-2 py-1 text-sm"
                    onchange="updateQty({{ $item->id }}, this.value)">

                    @for($i = 1; $i <= 10; $i++)
                        <option value="{{ $i }}"
                            {{ $item->quantity == $i ? 'selected' : '' }}>
                            Qty {{ $i }}
                        </option>
                    @endfor

                </select>

                <form action="{{ route('cart.remove',$item->id) }}" method="POST">
                    @csrf
                    @method('DELETE')
                    <button class="text-xs text-gray-400 hover:text-red-500">
                        <i class="fa-solid fa-trash"></i>
                    </button>
                </form>

            </div>

        </div>
        @empty
            <p class="text-gray-400 text-sm">Your cart is empty.</p>
        @endforelse

    </div>


    {{-- RIGHT : ORDER SUMMARY --}}
<div class="bg-white border rounded-xl p-6 h-fit shadow-sm">

    <h3 class="font-bold mb-5 text-lg">Order Summary</h3>

    <div class="space-y-3 text-sm">

        {{-- Item MRP --}}
        <div class="flex justify-between text-gray-600">
            <span>Item MRP:</span>
            <span>₹{{ number_format($totalActual,2) }}</span>
        </div>

        {{-- Discount --}}
        @if($totalDiscount > 0)
        <div class="flex justify-between text-green-600 font-semibold">
            <span>Total Discount:</span>
            <span>- ₹{{ number_format($totalDiscount,2) }}</span>
        </div>
        @endif

        {{-- Subtotal --}}
        <div class="flex justify-between text-gray-700">
            <span>Subtotal:</span>
            <span>₹{{ number_format($subtotal,2) }}</span>
        </div>

        {{-- Shipping (ADD THIS LIKE CHECKOUT) --}}
        @php
            $shipping = 0;
        @endphp

        <div class="flex justify-between text-gray-700">
            <span>Shipping:</span>
            <span class="text-green-600">
                {{ $shipping == 0 ? 'Free' : '₹'.number_format($shipping,2) }}
            </span>
        </div>

        {{-- GST (ADD THIS LIKE CHECKOUT) --}}
        @php
            $gstPercent = 0;
            $gstAmount = 0;

            if(isset($cartItems) && count($cartItems) > 0){
                $product = $cartItems->first()->product ?? null;

                if($product && $product->gst_percentage){
                    $gstPercent = $product->gst_percentage;
                    $gstAmount = ($subtotal * $gstPercent) / 100;
                }
            }
        @endphp

        @if($gstPercent > 0)
        <div class="flex justify-between text-gray-700">
            <span>GST ({{ $gstPercent }}%)</span>
            <span>₹{{ number_format($gstAmount,2) }}</span>
        </div>
        @endif

    </div>

    <div class="border-t my-4"></div>

    {{-- TOTAL --}}
    <div class="flex justify-between font-bold text-lg">
        <span>Total Payable:</span>
        <span class="text-orange-600">
            ₹{{ number_format($subtotal + $shipping + $gstAmount,2) }}
        </span>
    </div>

    {{-- SAVE MESSAGE --}}
    @if($totalDiscount > 0)
    <div class="mt-4 bg-green-50 text-green-700 text-sm p-3 rounded-lg font-semibold">
        You saved ₹{{ number_format($totalDiscount,2) }} on this order!
    </div>
    @endif

    {{-- TRUST MESSAGE --}}
    <div class="mt-5 bg-green-50 border border-green-300 text-green-700 text-xs p-3 rounded-lg">
        <i class="fa-solid fa-circle-check"></i>
        Your order is covered by our Price Match Guarantee.
    </div>

    {{-- CHECKOUT BUTTON --}}
    <a href="{{ route('checkout') }}"
       class="mt-6 w-full text-white py-3 rounded-full font-bold bg-blue-500 hover:bg-blue-600 text-center block transition">
        Checkout ({{ count($cartItems) }})
    </a>

</div>


</div>

{{-- JS FOR QTY --}}
<script>
function updateQty(id, qty) {
    fetch("{{ route('cart.update') }}", {
        method: "POST",
        headers: {
            "Content-Type": "application/json",
            "X-CSRF-TOKEN": "{{ csrf_token() }}"
        },
        body: JSON.stringify({ id: id, qty: qty })
    })
    .then(res => res.json())
    .then(data => {

        if(data.success){
            location.reload();
        }else{
            alert(data.message);
        }

    })
    .catch(err => {
        alert("Something went wrong");
    });
}
</script>

@endsection
