@foreach($product->reviews as $review)
<div class="review">
    <strong>{{ $review->name }}</strong> - {{ $review->rating }} ★
    <p>{{ $review->review }}</p>
    <small>{{ $review->created_at->format('d M, Y') }}</small>
    @if($review->images->count())
        <div class="review-images flex gap-2 mt-2">
            @foreach($review->images as $image)
                <img src="{{ asset('storage/' . $image->image) }}" alt="Review Image" class="w-20 h-20 object-cover rounded">
            @endforeach
        </div>
    @endif
</div>
@endforeach