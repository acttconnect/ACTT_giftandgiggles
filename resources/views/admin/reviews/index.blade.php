@extends('layouts.dashboard')

@section('title', 'Product Reviews')

@section('content')

<div class="bg-white rounded-xl shadow p-6">

    {{-- HEADER --}}
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-xl font-bold text-gray-800">Product Reviews</h1>
    </div>

    {{-- TABLE --}}
    <div class="overflow-x-auto">
        <table class="w-full text-sm border border-gray-200 rounded-lg overflow-hidden">
            
            {{-- TABLE HEAD --}}
            <thead class="bg-gray-100 text-xs uppercase text-gray-600">
                <tr>
                    <th>Ord ID</th>
                    <th>#Product ID</th>
                    <th>Product</th>

                    @if(auth()->user()->role === 'admin')
                        <th>Vendor</th>
                    @endif

                    <th>Customer</th>
                    <th>Rating</th>
                    <th>Review</th>
                    <th>Media</th>
                    <th>Action</th>
                </tr>

                
            </thead>

            {{-- TABLE BODY --}}
            <tbody>
            @forelse($reviews as $review)

                <tr class="border-b hover:bg-gray-50 transition">

                <td class="p-3 text-center">
                    #{{ $review->order_id }}
                </td>

                    {{-- PRODUCT ID --}}
                    <td class="p-3 font-semibold text-gray-700">
                        #{{ $review->product_id }}
                    </td>

                    {{-- PRODUCT --}}
                    <td class="p-3 font-medium text-gray-800">
                        {{ $review->product->name ?? '-' }}
                    </td>

                    @if(auth()->user()->role === 'admin')
                        <td class="p-3">
                            {{ $review->product->vendor->name ?? '-' }}
                        </td>
                    @endif

                    {{-- CUSTOMER --}}
                    <td class="p-3">
                        <div class="font-medium text-gray-700">
                            {{ $review->name }}
                        </div>
                    </td>

                    {{-- RATING --}}
                    <td class="p-3 text-center">
                        <div class="flex justify-center items-center gap-1 text-yellow-500 text-lg">
                            @for($i = 1; $i <= 5; $i++)
                                @if($i <= $review->rating)
                                    ★
                                @else
                                    ☆
                                @endif
                            @endfor
                        </div>
                    </td>

                    {{-- REVIEW --}}
                    <td class="p-3 text-gray-600 max-w-sm">
                        <div class="line-clamp-3">
                            {{ $review->review }}
                        </div>
                    </td>

                    {{-- MEDIA --}}
                    <td class="p-3">
                        <div class="flex gap-2 flex-wrap justify-center">

                            {{-- IMAGES --}}
                            @if($review->images && $review->images->count())
                                @foreach($review->images as $img)
                                    <img src="{{ asset($img->image) }}"
                                        class="w-16 h-16 object-cover rounded-lg border shadow-sm hover:scale-105 transition">
                                @endforeach
                            @endif

                            {{-- VIDEO --}}
                            @if(!empty($review->video))
                                <video class="w-20 h-16 rounded-lg border shadow-sm" controls>
                                    <source src="{{ asset($review->video) }}">
                                </video>
                            @endif

                            {{-- NO MEDIA --}}
                            @if(($review->images->count() == 0) && empty($review->video))
                                <span class="text-xs text-gray-400">No Media</span>
                            @endif

                        </div>
                    </td>

                    {{-- ACTION --}}
                    <td class="p-3 text-center">
                        <form action="{{ route('reviews.destroy', $review->id) }}" method="POST">
                            @csrf
                            @method('DELETE')

                            <button 
                                onclick="return confirm('Delete this review?')"
                                class="px-3 py-1 text-xs bg-red-100 text-red-600 rounded hover:bg-red-200 transition">
                                Delete
                            </button>
                        </form>
                    </td>

                </tr>

            @empty

                <tr>
                    <td colspan="7" class="text-center py-6 text-gray-400">
                        No reviews found
                    </td>
                </tr>

            @endforelse
            </tbody>

        </table>
    </div>

</div>

@endsection