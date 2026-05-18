@extends('layouts.frontend')
@section('title','Checkout - Gifts & Giggles')

@section('content')

@include('components.frontend.breadcrumb', [
    'page_name' => 'Checkout'
])

@if(session('error'))
    <div class="bg-red-100 text-red-700 p-3 rounded">
        {{ session('error') }}
    </div>
@endif

<div class="bg-[#F9FAFB] min-h-screen py-10">
    <div class="max-w-6xl mx-auto px-4">

        <form action="{{ route('checkout.place') }}" method="POST">
            @csrf
            <!--<input type="hidden" name="buy_now" value="1">-->
            @if(isset($isBuyNow) && $isBuyNow)
    <input type="hidden" name="buy_now" value="1">
@endif

            <div class="flex flex-col lg:flex-row gap-8">

                <!-- LEFT SECTION -->
                <div class="flex-1 space-y-6">

                    <!-- Shipping Address -->
                    <div class="bg-white rounded-2xl shadow-sm p-6">
                        <h2 class="text-xl font-bold mb-6">Shipping Address</h2>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">

                            <div>
                                <label class="block text-sm font-semibold mb-2">
                                    Full Name *
                                </label>
                                <input type="text" name="name"
                                       value="{{ old('name') }}"
                                       class="w-full border border-gray-300 rounded-xl px-4 py-3 focus:ring-2 focus:ring-blue-500">
                            </div>

                            <div>
                                <label class="block text-sm font-semibold mb-2">
                                    Phone Number *
                                </label>
                                <input type="text" name="phone"
                                       value="{{ old('phone') }}"
                                       class="w-full border border-gray-300 rounded-xl px-4 py-3 focus:ring-2 focus:ring-blue-500">
                            </div>

                        </div>

                        <div class="mt-4">
                            <label class="block text-sm font-semibold mb-2">
                                Complete Address *
                            </label>
                            <textarea name="address" rows="3"
                                class="w-full border border-gray-300 rounded-xl px-4 py-3 focus:ring-2 focus:ring-blue-500">{{ old('address') }}</textarea>
                        </div>
                    </div>

                    <!-- Payment Method -->
                    <div class="bg-white rounded-2xl shadow-sm p-6">
                        <h2 class="text-xl font-bold mb-6">Payment Method</h2>

                        <div class="space-y-4">

                            <label class="flex items-center gap-3 p-4 border rounded-xl cursor-pointer bg-blue-50 border-blue-500">
                                <input type="radio" name="payment_method" value="cod" checked
                                       class="accent-blue-600">
                                <span class="font-semibold">Cash on Delivery (COD)</span>
                            </label>

                            <label class="flex items-center gap-3 p-4 border rounded-xl cursor-pointer border-gray-200">
                                <input type="radio" name="payment_method" value="online"
                                       class="accent-blue-600">
                                <span class="font-semibold">Online Payment (UPI / Card)</span>
                            </label>

                        </div>
                    </div>

                </div>


                <!-- RIGHT SECTION -->
                <div class="w-full lg:w-96">

                    <div class="bg-white rounded-2xl shadow-lg p-6 sticky top-6">

                        <!-- PRODUCT SUMMARY -->
                        <div class="mb-6 space-y-4">
                            <!--@foreach($cartItems as $item)-->
                            <!--<div class="flex gap-3 items-center border-b pb-4">-->

                            <!--    <div class="w-16 h-16 bg-gray-100 rounded-lg flex items-center justify-center">-->
                            <!--        <img src="{{ asset('storage/'.$item->product_image) }}"-->
                            <!--             class="max-h-full object-contain">-->
                            <!--    </div>-->

                            <!--    <div class="flex-1">-->
                            <!--        <p class="text-sm font-semibold">-->
                            <!--            {{ $item->product_name }}-->
                            <!--        </p>-->
                            <!--        <p class="text-xs text-gray-500">-->
                            <!--            Qty: {{ $item->quantity }}-->
                            <!--        </p>-->
                            <!--    </div>-->

                            <!--    <div class="text-sm font-semibold text-gray-700">-->
                            <!--        ₹{{ number_format($item->price * $item->quantity,2) }}-->
                            <!--    </div>-->

                            <!--</div>-->
                            <!--@endforeach-->
                        </div>

                        @php
                        $gstPercent = 0;
                        $gstAmount = 0;
                        $subtotalWithGst = $subtotal;

                        if(isset($cartItems) && count($cartItems) > 0) {
                            // Get GST from product (BuyNow or Cart)
                            $product = $cartItems->first()->product ?? null;

                            if($product && $product->gst_percentage) {
                                $gstPercent = $product->gst_percentage;

                                $gstAmount = ($subtotal * $gstPercent) / 100;

                                $subtotalWithGst = $subtotal + $gstAmount;
                            }
                        }
                    @endphp

                        <h2 class="text-lg font-bold mb-6">Order Summary</h2>

                        @php
                            $discount = $totalDiscount ?? 0;
                        @endphp

                        <div class="space-y-3 text-sm">

                            <div class="flex justify-between text-gray-600">
                                <span>Item MRP</span>
                                <span>₹{{ number_format($subtotal + $discount,2) }}</span>
                            </div>

                            @if($discount > 0)
                            <div class="flex justify-between text-green-600 font-semibold">
                                <span>Total Discount</span>
                                <span>- ₹{{ number_format($discount,2) }}</span>
                            </div>
                            @endif

                            <div class="flex justify-between text-gray-600">
                                <span>Subtotal</span>
                                <span>₹{{ number_format($subtotal,2) }}</span>
                            </div>

                            <div class="flex justify-between text-gray-600">
                                <span>Shipping</span>
                                <span>
                                    {{ $shipping == 0 ? 'Free' : '₹'.number_format($shipping,2) }}
                                </span>
                            </div>

                            @if($gstPercent > 0)
                        <div class="flex justify-between text-gray-600">
                            <span>GST ({{ $gstPercent }}%)</span>
                            <span>₹{{ number_format($gstAmount,2) }}</span>
                        </div>
                        @endif

                        </div>

                        <div class="border-t my-6"></div>

                        

                        <div class="flex justify-between text-xl font-bold">
                        <span>Total Payable</span>
                        <span class="text-orange-500">
                            ₹{{ number_format($subtotalWithGst + $shipping,2) }}
                        </span>
                    </div>

                        @if($discount > 0)
                        <div class="mt-4 bg-green-50 text-green-700 p-3 rounded-xl text-sm font-semibold">
                            You saved ₹{{ number_format($discount,2) }} on this order!
                        </div>
                        @endif

                        <button type="submit"
                            class="w-full mt-6 bg-blue-600 hover:bg-blue-700 text-white py-4 rounded-full font-bold text-lg shadow-md">
                            Place Order
                        </button>

                        <div class="flex items-center gap-2 mt-4 text-green-700 text-sm font-semibold">
                            <i class="fas fa-shield-alt"></i>
                            <span>Secure Checkout</span>
                        </div>

                    </div>
                </div>

            </div>
        </form>

    </div>
</div>

@endsection
