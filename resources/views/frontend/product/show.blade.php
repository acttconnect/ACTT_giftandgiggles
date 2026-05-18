@extends('layouts.frontend')

@section('title', $product->name)

@section('content')
@include('components.frontend.breadcrumb', [
    'page_name' => 'All Products',
    'product_name' => $product->name
])

<style>
#mainImage {
    cursor: zoom-in;
    transition: transform 0.25s ease-out, opacity 0.3s ease;
}
</style>

<section class="max-w-7xl mx-auto px-4 pt-6">
  <div class="grid grid-cols-1 lg:grid-cols-2 gap-16 bg-white p-6 pt-10">

    {{-- LEFT : IMAGES --}}
<div class="flex gap-4">

    <!-- THUMBNAILS -->
    <div class="flex flex-col gap-2">

        {{-- MAIN IMAGE --}}
        <button class="thumbnail-btn border rounded p-1 border-black"
            data-image="{{ asset($product->image) }}">
            <img src="{{ asset($product->image) }}" class="w-16 h-16 object-contain">
        </button>

        {{-- OTHER IMAGES --}}
        @foreach($product->productImages as $img)
            <button class="thumbnail-btn border rounded p-1"
                data-image="{{ asset($img->image) }}">
                <img src="{{ asset($img->image) }}" class="w-16 h-16 object-contain">
            </button>
        @endforeach

    </div>

    <!-- MAIN IMAGE -->
    <div class="relative w-[400px] h-[400px] overflow-hidden border rounded-lg">

        <img id="mainImage"
            src="{{ asset($product->image) }}"
            class="w-full h-full object-contain transition-all duration-300 ease-out">

    </div>

</div>

    {{-- RIGHT : DETAILS (UNCHANGED) --}}
    <div>
      <div class="text-xs text-green-600 font-semibold mb-2 flex items-center gap-1">
        <i class="fa-solid fa-circle-check"></i>
        Arrives in 2–4 BUSINESS DAYS · Local warehouse
      </div>

      <h1 class="text-2xl md:text-3xl font-extrabold mb-2">
        {{ $product->name }}
      </h1>

      @php $rating = round($avgRating ?? 0); @endphp
      <div class="flex items-center gap-2 mb-4">
        <div class="flex text-yellow-400 text-sm">
          {!! str_repeat('★', $rating) !!}
          {!! str_repeat('☆', 5-$rating) !!}
        </div>
        <span class="text-sm text-gray-600">{{ $rating }}.0</span>
        <span class="text-xs text-gray-400">({{ $product->reviews->count() }} reviews)</span>
      </div>

      <div class="flex items-end gap-3 mb-5">
        <span class="text-3xl font-black text-red-600">
          ₹{{ number_format($product->price) }}
        </span>
        <span class="text-sm line-through text-gray-400">₹{{ number_format($product->actual_price) }}</span>
        <span class="text-xs text-green-600 font-bold">{{ $product->discount }}% OFF</span>
      </div>

      {{-- VARIANTS (SIZE & COLOR) --}}
  
@if($product->productvariants && $product->productvariants->isNotEmpty())


@php
    $sizes = $product->productvariants->pluck('size')->unique();
    $colors = $product->productvariants->pluck('color')->unique();
@endphp

{{-- SIZE --}}
<div class="mb-4">
    <h4 class="text-sm font-semibold mb-2">Select Size</h4>
    <div class="flex gap-2">
        @foreach($sizes as $size)
            

            <button type="button"
            class="size-btn px-3 py-1 border rounded-full text-sm"
            data-size="{{ $size }}">
            {{ $size }}
        </button>
        @endforeach
    </div>
</div>

{{-- COLOR --}}
<div class="mb-4">
    <h4 class="text-sm font-semibold mb-2">Select Color</h4>
    <div class="flex gap-2">
        @foreach($colors as $color)
           <button type="button"
          class="color-btn w-6 h-6 rounded-full border"
          data-color="{{ $color }}"
          style="background-color: {{ $color }};">
      </button>
        @endforeach
    </div>
</div>

@endif


      <ul class="text-sm text-gray-700 space-y-2 mb-6">
        <li>✔ Premium quality material</li>
        <li>✔ Lightweight & comfortable</li>
        <li>✔ Perfect for gifting</li>
        <li>✔ Trending on Temu</li>
      </ul>

      <div class="flex gap-3 mb-6">

    {{-- Add to Cart --}}
    <form action="{{ route('cart.add', $product->id) }}" method="POST" class="flex-1">
        @csrf
        <input type="hidden" name="size" class="selected-size">
        <input type="hidden" name="color" class="selected-color">
        <button
            type="submit"
            @if($product->stock <= 0) disabled @endif
            class="w-full h-12 border rounded-full font-semibold hover:bg-gray-100 flex items-center justify-center
            {{ $product->stock <= 0 ? 'opacity-50 cursor-not-allowed' : '' }}">
            Add to Cart
        </button>
    </form>

    {{-- Buy Now --}}
    <form action="{{ route('buy.now', $product->id) }}" method="POST" class="flex-1">
        @csrf
        @if(isset($isBuyNow) && $isBuyNow)
          <input type="hidden" name="buy_now" value="1">
      @endif
        <input type="hidden" name="size" class="selected-size">
        <input type="hidden" name="color" class="selected-color">
        <button
            type="submit"
            @if($product->stock <= 0) disabled @endif
            class="w-full h-12 bg-blue-500 text-white rounded-full font-bold
            {{ $product->stock <= 0 ? 'opacity-50 cursor-not-allowed' : '' }}">
            Buy Now
        </button>
    </form>

</div>

{{-- Stock message --}}
@if($product->stock <= 0)
    <p class="text-red-600 text-sm font-semibold mb-4">Sorry, this product is out of stock.</p>
@endif

      <div class="grid grid-cols-2 gap-3 text-xs text-gray-600">
        <div class="flex items-center gap-2"><i class="fa-solid fa-lock"></i> Secure payments</div>
        <div class="flex items-center gap-2"><i class="fa-solid fa-rotate-left"></i> Easy returns</div>
        <div class="flex items-center gap-2"><i class="fa-solid fa-truck"></i> Delivery guarantee</div>
        <div class="flex items-center gap-2"><i class="fa-solid fa-shield"></i> Quality checked</div>
      </div>

      <div class="mt-5">
    <a href="{{ route('view.shop') }}"
       class="w-full flex items-center justify-center gap-2 border rounded-full h-12 font-semibold hover:bg-black hover:text-white transition">
        
        <i class="fa-solid fa-store"></i>
        View Shop
    </a>
</div>
    </div>

  </div>
</section>


<section class="max-w-7xl mx-auto px-4 ">

  <div class="bg-white border border-gray-100  p-6 sm:p-10 space-y-10">



    <!-- DESCRIPTION -->

    <div>

      <h3 class="text-base font-extrabold text-gray-900 mb-3 flex items-center gap-2">

        <i class="fa-solid fa-align-left text-gray-400"></i>

        Product description

      </h3>

      <p class="text-sm text-gray-600 leading-relaxed max-w-4xl">

        {{ $product->description }}

      </p>

    </div>



    <!-- KEY HIGHLIGHTS -->

    <div>

      <h3 class="text-base font-extrabold text-gray-900 mb-4 flex items-center gap-2">

        <i class="fa-solid fa-star text-yellow-400"></i>

        Key highlights

      </h3>



      <ul class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4 text-sm">

        <li class="flex items-start gap-3">

          <i class="fa-solid fa-circle-check text-green-600 mt-1"></i>

          <span class="text-gray-700">Premium quality material for long-lasting use</span>

        </li>

        <li class="flex items-start gap-3">

          <i class="fa-solid fa-circle-check text-green-600 mt-1"></i>

          <span class="text-gray-700">Lightweight and comfortable for daily usage</span>

        </li>

        <li class="flex items-start gap-3">

          <i class="fa-solid fa-circle-check text-green-600 mt-1"></i>

          <span class="text-gray-700">Ideal for gifting on special occasions</span>

        </li>

        <li class="flex items-start gap-3">

          <i class="fa-solid fa-circle-check text-green-600 mt-1"></i>

          <span class="text-gray-700">Trendy design inspired by top-selling items</span>

        </li>

        <li class="flex items-start gap-3">

          <i class="fa-solid fa-circle-check text-green-600 mt-1"></i>

          <span class="text-gray-700">Carefully packaged to avoid any damage</span>

        </li>

        <li class="flex items-start gap-3">

          <i class="fa-solid fa-circle-check text-green-600 mt-1"></i>

          <span class="text-gray-700">Best value for money in its category</span>

        </li>

      </ul>

    </div>



    <!-- PRODUCT DETAILS -->

    <div>

      <h3 class="text-base font-extrabold text-gray-900 mb-4 flex items-center gap-2">

        <i class="fa-solid fa-list-ul text-gray-400"></i>

        Product details

      </h3>



      <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6 text-sm">



        <div class="flex justify-between border-b pb-2">

          <span class="text-gray-500">Category</span>

          <span class="font-medium text-gray-800">

            {{ $product->category->name }}

          </span>

        </div>



        <div class="flex justify-between border-b pb-2">

          <span class="text-gray-500">Material</span>

          <span class="font-medium text-gray-800">Premium</span>

        </div>



        <div class="flex justify-between border-b pb-2">

          <span class="text-gray-500">Style</span>

          <span class="font-medium text-gray-800">Modern</span>

        </div>



        <div class="flex justify-between border-b pb-2">

          <span class="text-gray-500">Origin</span>

          <span class="font-medium text-gray-800">Local warehouse</span>

        </div>



        <div class="flex justify-between border-b pb-2">

          <span class="text-gray-500">Occasion</span>

          <span class="font-medium text-gray-800">Gift / Casual</span>

        </div>



        <div class="flex justify-between border-b pb-2">

          <span class="text-gray-500">Package includes</span>

          <span class="font-medium text-gray-800">1 × Product</span>

        </div>



        <div class="flex justify-between border-b pb-2">

          <span class="text-gray-500">Care instructions</span>

          <span class="font-medium text-gray-800">Handle with care</span>

        </div>



        <div class="flex justify-between border-b pb-2">

          <span class="text-gray-500">Warranty</span>

          <span class="font-medium text-gray-800">No warranty</span>

        </div>



        <div class="flex justify-between border-b pb-2">

          <span class="text-gray-500">Return policy</span>

          <span class="font-medium text-gray-800">7-day easy returns</span>

        </div>



      </div>

    </div>

    {{-- Existing Reviews --}}
<div class="bg-white p-6 rounded-xl shadow-sm">

  <!-- Title -->
  <h3 class="text-lg font-bold mb-6">Customer Reviews ({{ $product->reviews->count() }})</h3>

  <!-- Summary Cards -->
  <div class="flex flex-col md:flex-row gap-5 mb-8">

    <!-- Overall Rating -->
    <div class="flex-1 bg-gray-50 p-5 rounded-xl shadow-sm text-center">
      <h4 class="font-semibold text-gray-700 mb-2">Overall Rating</h4>
      @php $avgRating = round($product->reviews->avg('rating'),1); @endphp
      <h2 class="text-3xl font-black mb-1">{{ $avgRating }} / 5</h2>
      <div class="flex justify-center text-yellow-400 text-xl mb-1">
        {!! str_repeat('★', round($avgRating)) !!}
        {!! str_repeat('☆', 5-round($avgRating)) !!}
      </div>
      <p class="text-gray-500 text-sm">{{ $product->reviews->count() }} reviews</p>
    </div>

    <!-- Rating Breakdown -->
    <div class="flex-1 bg-gray-50 p-5 rounded-xl shadow-sm">
      <h4 class="font-semibold text-gray-700 mb-3">Rating Breakdown</h4>
      @for($i=5; $i>=1; $i--)
        @php
          $count = $product->reviews->where('rating', $i)->count();
          $width = $product->reviews->count() ? ($count / $product->reviews->count()) * 100 : 0;
        @endphp
        <div class="flex items-center gap-2 mb-2 text-sm">
          <span>{{ $i }} ★</span>
          <div class="flex-1 bg-gray-200 h-2 rounded">
            <div class="bg-green-500 h-2 rounded" style="width: {{ $width }}%"></div>
          </div>
          <span class="text-gray-500">{{ $count }}</span>
        </div>
      @endfor
    </div>

    <!-- Most Helpful Review -->
    @php
$helpful = $product->reviews
    ->sortByDesc(function($review){
        return $review->rating . '_' . $review->created_at;
    })
    ->first();
@endphp
    @if($helpful)
      <div class="flex-1 bg-gray-50 p-5 rounded-xl shadow-sm">
        <h4 class="font-semibold text-gray-700 mb-2">Most Helpful Review</h4>
        <p class="font-medium text-gray-800">{{ $helpful->user->name ?? 'Anonymous' }}</p>
        <div class="text-yellow-400 mb-1">
          {!! str_repeat('★', $helpful->rating) !!}
          {!! str_repeat('☆', 5-$helpful->rating) !!}
        </div>
        <p class="text-gray-600 text-sm line-clamp-3">{{ $helpful->review }}</p>
      </div>
    @endif

  </div>

  <!-- Individual Reviews -->
  <div class="space-y-6">
@foreach($product->reviews->sortByDesc('created_at') as $review)

<div class="bg-white border rounded-xl p-5 shadow-sm hover:shadow-md transition">

    {{-- HEADER --}}
    <div class="flex justify-between items-start mb-3">
        <div>
            <p class="font-semibold text-gray-800">
                {{ $review->user->name ?? 'Anonymous' }}
            </p>

            {{-- ORDER + DATE --}}
            <div class="text-xs text-gray-400 flex gap-3 mt-1">
                <span>{{ $review->created_at->format('d M Y') }}</span>
            </div>
        </div>

        {{-- VERIFIED --}}
        <span class="text-xs bg-green-100 text-green-600 px-2 py-1 rounded">
            Verified Purchase
        </span>
    </div>

    {{-- RATING --}}
    <div class="text-yellow-400 text-lg mb-2">
        {!! str_repeat('★', $review->rating) !!}
        {!! str_repeat('☆', 5-$review->rating) !!}
    </div>

    {{-- REVIEW --}}
    <p class="text-gray-700 text-sm mb-3 leading-relaxed">
        {{ $review->review }}
    </p>

    {{-- MEDIA --}}
    @if($review->images->count() || $review->video)
    <div class="flex gap-3 flex-wrap">

        {{-- IMAGES --}}
        @foreach($review->images as $img)
            <img src="{{ asset($img->image) }}"
                 class="w-20 h-20 object-cover rounded-lg border hover:scale-105 transition cursor-pointer">
        @endforeach

        {{-- VIDEO --}}
        @if($review->video)
            <video controls class="w-32 h-20 rounded-lg border">
                <source src="{{ asset($review->video) }}">
            </video>
        @endif

    </div>
    @endif

</div>

@endforeach
</div>

  <!-- Load More -->
  @if($product->reviews->count() > 5)
    <div class="mt-6 text-center">
      <button class="px-5 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 transition">
        Load More
      </button>
    </div>
  @endif

</div>


  </div>

</section>



<section class="max-w-7xl mx-auto px-4 py-5">

  <div class="grid grid-cols-1 lg:grid-cols-3 gap-12">



    <!-- LEFT : SUMMARY + FORM -->

  

  



</div>





    </div>



  </div>

</section>







@if($relatedProducts->count())

<section class="max-w-7xl mx-auto px-4 pb-20">

  <h2 class="text-2xl font-black mb-8">More Like This</h2>



  <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-5 gap-4">



    @foreach($relatedProducts as $product)

   <div class="bg-white rounded-2xl border border-gray-100 shadow-sm hover:shadow-lg transition overflow-hidden group relative">



      <!-- BADGES -->

      <div class="absolute top-2 left-2 z-10 flex flex-col gap-1">

        <!-- <span class="bg-red-500 text-white text-[9px] font-black px-2 py-0.5 rounded">

          VALENTINE

        </span>

        <span class="bg-green-600 text-white text-[9px] font-black px-2 py-0.5 rounded">

          Star seller

        </span> -->

      </div>



      <!-- IMAGE -->

      <div class="relative aspect-square bg-gray-50 flex items-center justify-center overflow-hidden">

        <img

          src="{{ asset('/'.$product->image) }}"

          class="max-h-full max-w-full object-contain transition-transform duration-500 group-hover:scale-110"

        >

      </div>



      <!-- CONTENT -->

      <div class="p-3">



        <!-- TITLE -->

        <h3 class="text-xs font-semibold text-gray-800 leading-tight line-clamp-2 mb-1">

          {{ $product->name }}

        </h3>



        <!-- RATING -->

        <div class="flex items-center gap-1 text-[10px] mb-1">

          <div class="flex text-yellow-400">

            @php $rating = $product->averageRating(); @endphp

            @for($i=1; $i<=5; $i++)

              <i class="{{ $i <= $rating ? 'fas' : 'far' }} fa-star"></i>

            @endfor

          </div>

          <span class="text-gray-400 font-bold">

            {{ number_format($rating,1) }}

          </span>

        </div>



        <!-- PRICE -->

        <div class="flex items-center gap-2">

          <span class="text-red-600 font-black text-sm">

            ₹{{ number_format($product->price) }}

          </span>

          @if($product->old_price)

            <span class="line-through text-[10px] text-gray-400">

              ₹{{ number_format($product->old_price) }}

            </span>

          @endif

        </div>



        <!-- DELIVERY TEXT -->

        <!-- <p class="text-[10px] text-green-600 font-bold mt-1">

          Arrives in 2+ business days

        </p> -->



      </div>



      <!-- CART ICON -->

      <form action="{{ route('cart.add', $product->id) }}" method="POST"

            class="absolute bottom-3 right-3">

        @csrf

        <button

          class="w-9 h-9 rounded-full bg-white border shadow flex items-center justify-center

                 hover:bg-black hover:text-white transition"

        >

          <i class="fas fa-shopping-cart text-xs"></i>

        </button>

      </form>



      <!-- FULL CARD LINK -->

      <a href="{{ route('product.show', $product->id) }}" class="absolute inset-0"></a>



    </div>

    @endforeach



  </div>

  @include('components.frontend.pagination', ['data' => $relatedProducts])

</section>
@endif


<script>
    // ================= IMAGE GALLERY =================
    document.querySelectorAll('.thumbnail-btn').forEach(button => {
        button.addEventListener('click', () => {
            document.querySelectorAll('.thumbnail-btn').forEach(btn => btn.classList.remove('border-black', 'active-thumbnail'));
            button.classList.add('border-black', 'active-thumbnail');

            const newSrc = button.getAttribute('data-image');
            document.getElementById('main-product-image').src = newSrc;
        });
    });

    // ================= VARIANT CHECK =================
    const hasVariants = @json($product->productvariants && $product->productvariants->isNotEmpty());

    let selectedSize = null;
    let selectedColor = null;

    // ================= SIZE SELECT =================
    document.querySelectorAll('.size-btn').forEach(btn => {
        btn.addEventListener('click', () => {
            selectedSize = btn.dataset.size;

            document.querySelectorAll('.size-btn').forEach(b => b.classList.remove('bg-black','text-white'));
            btn.classList.add('bg-black','text-white');

            document.querySelectorAll('input[name="size"]').forEach(input => {
                input.value = selectedSize;
            });
        });
    });

    // ================= COLOR SELECT =================
    document.querySelectorAll('.color-btn').forEach(btn => {
        btn.addEventListener('click', () => {
            selectedColor = btn.dataset.color;

            document.querySelectorAll('.color-btn').forEach(b => b.classList.remove('ring-2','ring-black'));
            btn.classList.add('ring-2','ring-black');

            document.querySelectorAll('input[name="color"]').forEach(input => {
                input.value = selectedColor;
            });
        });
    });

    // ================= DEFAULT EMPTY =================
    document.querySelectorAll('.selected-size').forEach(input => {
        input.value = selectedSize;
    });

    document.querySelectorAll('.selected-color').forEach(input => {
        input.value = selectedColor;
    });

    // ================= FORM VALIDATION =================
    document.querySelectorAll('form').forEach(form => {
        form.addEventListener('submit', function(e) {

            // 👉 Agar variants hi nahi hai to normal submit hone do
            if (!hasVariants) return;

            const sizeInput = form.querySelector('input[name="size"]');
            const colorInput = form.querySelector('input[name="color"]');

            // 👉 Size check
            if (sizeInput && !sizeInput.value) {
                e.preventDefault();
                alert('Please select size');
                return;
            }

            // 👉 Color check
            if (colorInput && !colorInput.value) {
                e.preventDefault();
                alert('Please select color');
                return;
            }

        });
    });

// ================= MAIN IMAGE =================
const mainImage = document.getElementById('mainImage');

// ================= THUMBNAIL HOVER =================
document.querySelectorAll('.thumbnail-btn').forEach(btn => {

    btn.addEventListener('mouseenter', function () {

        let newImg = this.getAttribute('data-image');

        // fade effect
        mainImage.style.opacity = 0;

        setTimeout(() => {
            mainImage.src = newImg;
            mainImage.style.opacity = 1;
        }, 200);

        // active border
        document.querySelectorAll('.thumbnail-btn').forEach(b => {
            b.classList.remove('border-black');
        });

        this.classList.add('border-black');
    });
});


// ================= ZOOM (SMOOTH) =================
let zoomScale = 1.8;

mainImage.addEventListener('mousemove', function (e) {

    const rect = this.getBoundingClientRect();

    let x = (e.clientX - rect.left) / rect.width;
    let y = (e.clientY - rect.top) / rect.height;

    // limit values
    x = Math.max(0, Math.min(1, x));
    y = Math.max(0, Math.min(1, y));

    this.style.transformOrigin = `${x * 100}% ${y * 100}%`;
    this.style.transform = `scale(${zoomScale})`;
});

mainImage.addEventListener('mouseenter', function () {
    this.style.transition = "transform 0.25s ease-out";
});

mainImage.addEventListener('mouseleave', function () {
    this.style.transform = "scale(1)";
    this.style.transition = "transform 0.35s ease-out";
});
</script>


@endsection




