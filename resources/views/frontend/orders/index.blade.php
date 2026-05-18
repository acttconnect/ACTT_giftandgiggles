@extends('layouts.frontend')
@section('title', 'My Orders - Gifts & Giggles')

@section('content')

@include('components.frontend.breadcrumb', ['page_name' => 'My Orders'])

<div class="bg-gray-50 min-h-screen py-8">
    <div class="max-w-6xl mx-auto px-4">

        @forelse($orders as $order)

        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 mb-6">

            {{-- HEADER --}}
            <div class="flex flex-col md:flex-row md:items-center md:justify-between mb-6 gap-3">
                <div>
                    <h2 class="text-lg font-bold text-gray-800">
                        Order #{{ $order->id }}
                    </h2>
                    <p class="text-xs text-gray-500">
                        Placed on {{ $order->created_at->format('d M Y') }}
                    </p>
                </div>

                {{-- STATUS BADGE --}}
                <span class="px-4 py-1 text-xs font-semibold rounded-full
                    @if($order->status == 'pending') bg-yellow-100 text-yellow-700
                    @elseif($order->status == 'processing') bg-blue-100 text-blue-700
                    @elseif($order->status == 'delivered') bg-green-100 text-green-700
                    @else bg-red-100 text-red-700
                    @endif">
                    {{ ucfirst($order->status) }}
                </span>
            </div>

            {{-- SHIPPING ADDRESS --}}
            <div class="bg-gray-50 rounded-xl p-4 mb-6">
                <div class="font-semibold text-sm">
                    {{ $order->name }}
                    <span class="text-gray-500 font-normal ml-2">
                        +91 {{ $order->phone }}
                    </span>
                </div>
                <div class="text-sm text-gray-600 mt-1">
                    {{ $order->address }}
                </div>
            </div>

            {{-- ITEMS --}}
            <div class="space-y-6">
                @foreach($order->items as $item)
                 @php 
        $product = $item->product; 
        $alreadyReviewed = $product->reviews()
            ->where('user_id', auth()->id())
            ->where('order_id', $order->id)
            ->exists();
    @endphp
                <div class="flex flex-col sm:flex-row gap-4 border-b pb-6 last:border-b-0">

                    <div class="w-24 h-24 bg-gray-100 rounded-lg flex items-center justify-center">
                        <img src="{{ asset($product->image) }}"
                             class="max-h-full max-w-full object-contain">
                    </div>

                    <div class="flex-1">
                        <h4 class="text-sm font-semibold text-gray-800 line-clamp-2">
                            {{ $product->name }}
                        </h4>

                        <p class="text-xs text-gray-500 mt-1">
                            Qty: {{ $item->quantity }}
                        </p>

                        <div class="mt-2">
                            <span class="text-base font-bold text-gray-900">
                                ₹{{ number_format($order->total, 2) }}
                            </span>
                        </div>

                        {{-- REVIEW BUTTON & FORM --}}
                        @if($order->status === 'delivered')
                            @if(!$alreadyReviewed)
                              

                            <button 
                                type="button"
                                class="px-3 py-1.5 mt-2 text-sm font-medium bg-blue-500 text-white rounded hover:bg-blue-600 transition"
                                onclick="toggleReviewForm('{{ $product->id }}-{{ $order->id }}')">
                                Add a Review
                            </button>

                            <div id="review-form-{{ $product->id }}-{{ $order->id }}" class="mt-2 hidden">
                                @include('frontend.shop.review_form', [
                                    'product' => $product,
                                    'order' => $order
                                ])
                            </div>
                            @else
                                <p class="text-sm text-gray-500 mt-2">You have already reviewed this product.</p>
                            @endif
                        @endif

                    </div>
                </div>
                @endforeach

            </div>

            {{-- ACTION BUTTONS --}}
            <div class="flex flex-wrap gap-3 mt-6">

                <button 
                    onclick="openTrackingModal({{ $order->id }})"
                    class="px-5 py-2.5 text-sm font-medium bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition shadow-sm">
                    Track Order
                </button>

                <a href="{{ route('orders.invoice', $order->id) }}"
                   class="px-5 py-2.5 text-sm font-medium bg-gray-900 text-white rounded-lg hover:bg-black transition shadow-sm">
                    Download Invoice
                </a>

            </div>

        </div>

        @empty

        <div class="text-center py-20 text-gray-400">
            <i class="fas fa-box-open text-4xl mb-4"></i>
            <p>You have no orders yet.</p>
        </div>

        @endforelse

    </div>
</div>

{{-- TRACKING MODAL --}}
<div id="trackingModal" class="fixed inset-0 bg-black/60 hidden items-center justify-center z-50 p-4">

    <div class="bg-white w-full max-w-2xl rounded-2xl shadow-2xl p-6 relative animate-fadeIn">

        <button onclick="closeTrackingModal()" 
                class="absolute top-4 right-5 text-gray-400 hover:text-black text-2xl">
            &times;
        </button>

        <h2 class="text-lg font-bold mb-6 text-gray-800">
            Order Tracking
        </h2>

        <div id="trackingContent"></div>

    </div>
</div>

<script>
function openTrackingModal(orderId) {
    fetch(`/orders/${orderId}/tracking`)
        .then(res => res.text())
        .then(html => {
            document.getElementById('trackingContent').innerHTML = html;
            document.getElementById('trackingModal').classList.remove('hidden');
            document.getElementById('trackingModal').classList.add('flex');
        });
}

function closeTrackingModal() {
    document.getElementById('trackingModal').classList.add('hidden');
    document.getElementById('trackingModal').classList.remove('flex');
}

function toggleReviewForm(id) {
    const formDiv = document.getElementById(`review-form-${id}`);
    formDiv.classList.toggle('hidden');
}
</script>

@endsection