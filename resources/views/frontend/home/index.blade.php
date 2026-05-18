@extends('layouts.frontend')

@section('title', 'Premium Gift Store | Home')

@section('content')
<style>
    .category-section {
        background: #fff;
        padding: 30px;
        border-radius: 12px;
        position: relative;
        max-width: 1250px;
        width: 100%;
        box-shadow: 0 2px 10px rgba(0, 0, 0, 0.03);
        margin: 0 auto;
    }

    /* Header with title and arrows */
    .category-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 24px;
    }

    .category-title {
        font-size: 28px;
        font-weight: 600;
        color: #222;
        position: relative;
    }

    .category-title:after {
        content: '';
        position: absolute;
        bottom: -8px;
        left: 0;
        width: 60px;
        height: 3px;
        background: #000;
        border-radius: 2px;
    }

    /* Arrow buttons in header */
    .header-arrows {
        display: flex;
        gap: 12px;
        align-items: center;
    }

    .header-btn {
        width: 44px;
        height: 44px;
        border-radius: 50%;
        border: 1px solid #e0e0e0;
        background: #fff;
        color: #000;
        cursor: pointer;
        font-size: 24px;
        font-weight: 500;
        display: flex;
        align-items: center;
        justify-content: center;
        transition: all 0.25s ease;
        box-shadow: 0 2px 6px rgba(0, 0, 0, 0.05);
    }

    .header-btn:hover {
        background: #000;
        color: #fff;
        border-color: #000;
        transform: scale(1.05);
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
    }

    .header-btn:active {
        transform: scale(0.95);
    }

    .header-btn.disabled {
        opacity: 0.4;
        cursor: not-allowed;
        pointer-events: none;
        background: #f5f5f5;
        color: #999;
        border-color: #ddd;
    }

    /* Slider wrapper */
    .slider-wrapper {
        position: relative;
        overflow: hidden;
        width: 100%;
        border-radius: 8px;
    }

    .category-slider {
        display: flex;
        gap: 24px;
        transition: transform 0.5s cubic-bezier(0.25, 0.46, 0.45, 0.94);
        will-change: transform;
    }

    /* FIXED: All cards SAME SIZE with fixed dimensions */
    .category-card {
        min-width: 200px;
        width: 200px;
        /* Fixed width */
        height: 260px;
        /* Fixed height */
        border-radius: 10px;
        overflow: hidden;
        position: relative;
        flex-shrink: 0;
        box-shadow: 0 8px 18px rgba(0, 0, 0, 0.08);
        background: #f8f8f8;
        transition: all 0.3s ease;
        cursor: pointer;
    }

    /* FIXED: All images SAME SIZE - perfect fit */
    .category-card img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        /* This makes all images same size without distortion */
        object-position: center;
        /* Center the image */
        display: block;
        transition: transform 0.6s ease;
    }

    .category-card:hover {
        transform: translateY(-6px);
        box-shadow: 0 15px 30px rgba(0, 0, 0, 0.15);
    }

    .category-card:hover img {
        transform: scale(1.08);
    }

    .category-card span {
        position: absolute;
        top: 12px;
        /* ✅ TOP par aa jayega */
        left: 12px;
        /* ✅ Left side corner */
        transform: none;
        /* ❌ Center wala transform hata diya */
        background: rgba(0, 0, 0, 0.8);
        color: #fff;
        padding: 5px 12px;
        border-radius: 20px;
        font-size: 11px;
        font-weight: 600;
        white-space: nowrap;
        letter-spacing: 0.3px;
        backdrop-filter: blur(5px);
        border: 1px solid rgba(255, 255, 255, 0.3);
        transition: all 0.3s ease;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.2);
    }


    .category-card:hover span {
        background: #000;
        padding: 5px 12px;
        box-shadow: 0 6px 16px rgba(0, 0, 0, 0.3);
    }

    /* Dots indicator */
    .slider-dots {
        display: flex;
        justify-content: center;
        align-items: center;
        gap: 10px;
        margin-top: 30px;
    }

    .dot {
        width: 8px;
        height: 8px;
        border-radius: 50%;
        background: #ddd;
        cursor: pointer;
        transition: all 0.3s ease;
    }

    .dot.active {
        width: 28px;
        border-radius: 12px;
        background: #000;
    }

    /* Showing all products text */
    .products-count {
        display: flex;
        justify-content: flex-end;
        margin-top: 20px;
        font-size: 14px;
        color: #666;
        font-weight: 500;
        letter-spacing: 0.3px;
    }

    .products-count span {
        background: #f5f5f5;
        padding: 6px 16px;
        border-radius: 30px;
        color: #333;
    }

    /* Responsive */
    @media (max-width: 768px) {
        .category-section {
            padding: 20px;
        }

        .category-title {
            font-size: 24px;
        }

        .category-card {
            min-width: 160px;
            width: 160px;
            /* Fixed width for mobile */
            height: 210px;
            /* Fixed height for mobile */
        }

        .header-btn {
            width: 40px;
            height: 40px;
            font-size: 22px;
        }
    }

    @media (max-width: 480px) {
        .category-header {
            flex-direction: column;
            align-items: flex-start;
            gap: 15px;
        }

        .header-arrows {
            align-self: flex-end;
        }

        .category-card {
            min-width: 140px;
            width: 140px;
            /* Fixed width for small mobile */
            height: 190px;
            /* Fixed height for small mobile */
        }

        .category-card span {
            font-size: 13px;
            padding: 8px 16px;
        }
    }

    /* EXTRA FIX: Agar koi bhi image load nahi hoti to bhi same size */
    .category-card img[alt] {
        background-color: #f0f0f0;
    }
</style>
<div class="main flex flex-col gap-2 bg-[#f9fafb]">
    <section class="relative group">
        <div class="relative overflow-hidden h-[200px] sm:h-[300px] lg:h-[420px] bg-gray-100">

            <div id="mainSlider" class="relative w-full h-full">
                <div class="slide active">
                    <img src="/assets/frontend/images/12/Banner_Destop_image_jpg.webp" class="w-full h-full object-cover">
                </div>
                <div class="slide">
                    <img src="/assets/frontend/images/12/diwali_banner_copy.webp" class="w-full h-full object-cover">
                </div>
                <div class="slide">
                    <img src="/assets/frontend/images/12/diwali_banner_copy.webp" class="w-full h-full object-cover">
                </div>
                <div class="slide">
                    <img src="/assets/frontend/images/12/diwali_banner_copy.webp" class="w-full h-full object-cover">
                </div>
            </div>

            <!-- <div class="absolute bottom-6 left-1/2 -translate-x-1/2 flex gap-2 z-30">
            <div class="slider-dot active"></div>
            <div class="slider-dot"></div>
        </div> -->

            <!--<button onclick="prevSlide()" class="absolute left-4 top-1/2 -translate-y-1/2 bg-white text-gray-900 w-10 h-10 sm:w-12 sm:h-12 rounded-2xl shadow-2xl z-30 flex items-center justify-center opacity-0 group-hover:opacity-100 transition-all duration-300">-->
            <!--    <i class="fas fa-chevron-left"></i>-->
            <!--</button>-->
            <!--<button onclick="nextSlide()" class="absolute right-4 top-1/2 -translate-y-1/2 bg-white text-gray-900 w-10 h-10 sm:w-12 sm:h-12 rounded-2xl shadow-2xl z-30 flex items-center justify-center opacity-0 group-hover:opacity-100 transition-all duration-300">-->
            <!--    <i class="fas fa-chevron-right"></i>-->
            <!--</button>-->
        </div>



    </section>
    <section class="max-w-7xl mx-auto px-4 py-8">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

            <!-- LEFT : LIGHTNING DEALS -->
            <div>
                <div class="flex items-center justify-between mb-4">
                    <h2 class="text-xl font-bold text-orange-500 flex items-center gap-2">

                        LIGHTNING DEALS
                    </h2>
                    <a href="{{ route('deals', 'lightning') }}" class="text-sm text-gray-500">
                        See More →
                    </a>
                </div>

                <div class="grid grid-cols-2 gap-4 ">
                    <!-- Card -->
                    <div class="border rounded-lg overflow-hidden relative card-animated card-float">
                        <img src="/assets/frontend/images/banners/n68FI2XQzvOpM5jprX4E6xqNBJq7VA7P6KYeDFMxOhgzMn3IAu1HEn-hdzSNo81G-tyDVV3XAMk6shx9FARHttfSNXO08j-xcBy0W9NgufE.jfif"
                            class="w-full h-48 object-cover">

                        <!-- <div class="p-3">
                        <div class="flex items-center gap-2">
                            <span class="text-orange-500 font-bold">₹2,199</span>
                            <del class="text-gray-400 text-sm">₹3,299</del>
                        </div>
                        
                          <div class="flex items-center gap-1 text-yellow-400 text-sm mt-1">
                        ★ ★ ★ ★ ★
                        <span class="text-gray-500">(231)</span>
                             </div>
                     
                    </div> -->
                    </div>

                    <!-- Card -->
                    <div class="border rounded-lg overflow-hidden relative card-animated card-float">
                        <img src="/assets/frontend/images/banners/TShXRPzgh0iK_XAOE5LDFp9xusEjJ7gzVkLvJvQBBukjfDc-TM_ds5q9UUrrNMqMTx54LNAZum0oWEA5w3C1ROy6cWwUA1287pJ76EPkLdQ.jfif"
                            class="w-full h-48 object-cover">
                        <!-- <div class="p-3">
                        <div class="flex items-center gap-2">
                            <span class="text-orange-500 font-bold">₹699</span>
                            <del class="text-gray-400 text-sm">₹1,799</del>
                        </div>
                        <div class="flex items-center gap-1 text-yellow-400 text-sm mt-1">
                            ★ ★ ★ ★ ★
                            <span class="text-gray-500">(231)</span> </div>
                    </div> -->
                    </div>
                </div>
            </div>

            <!-- RIGHT : UNBEATABLE DEALS -->
            <div>
                <div class="flex items-center justify-between mb-4">
                    <h2 class="text-xl font-bold text-red-500 flex items-center gap-2">

                        UNBEATABLE DEALS
                    </h2>
                    <a href="{{ route('deals', 'unbeatable') }}" class="text-sm text-gray-500">
                        See More →
                    </a>
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <!-- Card -->
                    <div class="border rounded-lg overflow-hidden relative card-animated card-float">
                        <img src="/assets/frontend/images/banners/V-0BphNohVUaTquIfxpxgldlGQIc11PhUE2BIt3tCbMYyiY-P7I2C7lrYYO9k_unfm5L9gCf5H9u97ofpkmSgWZStsTL1xbJGIF4hRPNJBo.jfif"
                            class="w-full h-48 object-cover">
                        <!-- <div class="p-3">
                        <div class="flex items-center gap-2">
                            <span class="text-red-500 font-bold">₹1,599</span>
                            <del class="text-gray-400 text-sm">₹2,999</del>
                            <span class="text-xs border border-red-500 text-red-500 px-2 rounded">
                                -46%
                            </span>
                        </div>
                        <div class="flex items-center gap-1 text-yellow-400 text-sm mt-1">
                            ★ ★ ★ ★ ★
                            <span class="text-gray-500">(231)</span>
                        </div>
                    </div> -->
                    </div>

                    <!-- Card -->
                    <div class="border rounded-lg overflow-hidden relative card-animated card-float">
                        <img src="/assets/frontend/images/banners/gywO7vUSY4tCBnZcPSOfpBj0N0U-tlJXYzWv3rKIpne8OtD9B8BdVG8lrJHIEAGsyWXMqqowH7ZoXSLuqDWHahrSy6lHgU48xfZmwDXl1-M.jfif"
                            class="w-full h-48 object-cover">
                        <!-- <div class="p-3">
                        <div class="flex items-center gap-2">
                            <span class="text-red-500 font-bold">₹2,899</span>
                            <del class="text-gray-400 text-sm">₹5,499</del>
                            <span class="text-xs border border-red-500 text-red-500 px-2 rounded">
                                -48%
                            </span>
                        </div>
                        <div class="flex items-center gap-1 text-yellow-400 text-sm mt-1">
                            ★ ★ ★ ★ ★
                            <span class="text-gray-500">(16,880)</span>
                        </div>
                    </div> -->
                    </div>
                </div>
            </div>

        </div>
    </section>

    <!-- ================= BANNERS SECTION ================= -->
    <section class="max-w-7xl mx-auto px-4 py-6">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">

            {{-- Top 3 small banners --}}
            <a href="{{ route('shop') }}" class="block scale-hover">
                <img src="{{ asset('assets/frontend/images/banners/Gemini_Generated_Image_1i9fji1i9fji1i9f.png') }}"
                    class="w-full h-full object-cover rounded-lg">
            </a>

            <a href="{{ route('shop') }}" class="block scale-hover">
                <img src="{{ asset('assets/frontend/images/banners/Gemini_Generated_Image_8kxpg38kxpg38kxp.png') }}"
                    class="w-full h-full object-cover rounded-lg">
            </a>


            <div class="md:col-span-1 ">
                {{-- 🎯 TODAY'S PICKS CARD --}}
                <div class="bg-red-700 rounded-lg p-3 flex flex-col gap-3 h-[320px]">

                    {{-- Header --}}
                    <div class="flex items-center justify-between px-1">
                        <h3 class="text-white text-sm font-bold flex items-center gap-1 ">
                            FEATURED PRODUCTS
                            <span class="text-xs"></span>
                        </h3>
                    </div>

                    {{-- Products Grid --}}
                    <div class="grid grid-cols-2 gap-2 h-full" style="margin-top:-10px;">
                        @foreach($randomProducts as $product)
                        <a href="{{ route('product.show', $product->id) }}"
                            class="bg-white rounded-md overflow-hidden transition p-4">

                            <img src="{{ asset($product->image) }}"
                                class="w-full h-25 object-cover">

                            <div class="p-2">
                                <p class="text-xs font-semibold text-gray-800 line-clamp-2">
                                    {{ $product->name }}
                                </p>
                                <p class="text-sm font-bold text-red-600 mt-1">
                                    ₹{{ $product->price }}
                                </p>
                            </div>

                        </a>
                        @endforeach
                    </div>

                </div>



            </div>
            {{-- 🔥 HOT BANNER (FULL WIDTH – 3 columns) --}}
            <a href="{{ route('shop') }}" class="block md:col-span-3 scale-hover">
                <img src="{{ asset('assets/frontend/images/banners/hotdeals.jpeg') }}"
                    class="w-full h-full object-cover rounded-lg">
            </a>



            </a>

    </section>




    <!--<section class="max-w-7xl mx-auto w-full px-4 py-6 mt-6">-->

    <!-- TITLE + BUTTONS -->
    <!--  <div class="flex items-center justify-between mb-6">-->
    <!--    <div class="text-center w-full md:w-auto md:text-left">-->
    <!--      <h3 class="text-lg font-extrabold tracking-tight">-->
    <!--        <span class="text-rose-500"><i class="fa-solid fa-heart text-pink-500"></i>-->
    <!-- — VALENTINE — <i class="fa-solid fa-heart text-pink-500"></i>-->
    <!--</span>-->
    <!--      </h3>-->
    <!--      <p class="text-xl font-black uppercase tracking-tight mt-1">-->
    <!--        Explore Your Interests-->
    <!--      </p>-->
    <!--    </div>-->

    <!-- SLIDE BUTTONS (Desktop only) -->
    <!--    <div class="hidden md:flex gap-2">-->
    <!--      <button-->
    <!--        onclick="scrollLeftFn('interest-slider')"-->
    <!--        class="w-10 h-10 rounded-full bg-gray-100 text-gray-500-->
    <!--               flex items-center justify-center-->
    <!--               hover:bg-black hover:text-white transition"-->
    <!--      >-->
    <!--        <i class="fa-solid fa-chevron-left text-xs"></i>-->
    <!--      </button>-->

    <!--      <button-->
    <!--        onclick="scrollRightFn('interest-slider')"-->
    <!--        class="w-10 h-10 rounded-full bg-gray-100 text-gray-500-->
    <!--               flex items-center justify-center-->
    <!--               hover:bg-black hover:text-white transition"-->
    <!--      >-->
    <!--        <i class="fa-solid fa-chevron-right text-xs"></i>-->
    <!--      </button>-->
    <!--    </div>-->
    <!--  </div>-->

    <!-- HORIZONTAL PILLS SLIDER -->
    <!--  <div-->
    <!--    id="interest-slider"-->
    <!--    class="flex items-center gap-4 overflow-x-auto scrollbar-hide scroll-smooth px-1"-->
    <!--  >-->



    <!--    @foreach($categories as $cat)-->
    <!--      <a-->
    <!--        href="{{ route('shop', ['category' => $cat->id]) }}"-->
    <!--        class="shrink-0 px-6 py-3  border border-gray-300-->
    <!--               text-sm font-semibold rounded-lg text-gray-700 whitespace-nowrap-->
    <!--               hover:border-black hover:text-black transition-->
    <!--               hover:shadow-md hover:scale-[1.01]"-->
    <!--      >-->
    <!--        {{ $cat->name }}-->
    <!--      </a>-->
    <!--    @endforeach-->

    <!--  </div>-->

    <!--</section>-->


    <section class="category-section">
        <!-- Header with title and arrows on the right side -->
        <div class="category-header">
            <div class="category-title">Shop Our Top Categories</div>

            <!-- Arrow buttons in header at the right side -->
            <div class="header-arrows">
                <button class="header-btn" id="prevBtn">&#8249;</button>
                <button class="header-btn" id="nextBtn">&#8250;</button>
            </div>
        </div>

        <!-- Slider wrapper -->
        <div class="slider-wrapper">
            <div class="category-slider" id="categorySlider">
                @foreach($topCategories as $category)
                <a href="{{ route('category.show', $category->id) }}" class="category-card">
                    <img src="{{ $category->image ? asset($category->image) : 'https://via.placeholder.com/400' }}"
                        alt="{{ $category->name }}">
                    <span>{{ $category->name }}</span>
                </a>
                @endforeach
            </div>
        </div>

    </section>

    <!-- PRODUCTS SECTION -->
    <section class="max-w-7xl mx-auto w-full px-4 py-6">

        <!-- SECTION TITLE -->
        <div class="flex items-center justify-between mb-4">
            <span class="text-sm text-gray-400 font-bold">
                Showing all products
            </span>

            <!-- SCROLL BUTTONS -->
            <div class="flex items-center gap-2 hidden md:block">
                <button onclick="scrollLeftFn('productScroll')"
                    class="w-8 h-8 rounded-full border bg-white shadow
                       hover:bg-black hover:text-white transition">
                    <i class="fas fa-chevron-left text-xs"></i>
                </button>

                <button onclick="scrollRightFn('productScroll')"
                    class="w-8 h-8 rounded-full border bg-white shadow
                       hover:bg-black hover:text-white transition">
                    <i class="fas fa-chevron-right text-xs"></i>
                </button>
            </div>
        </div>

        <!-- PRODUCTS HORIZONTAL SCROLL -->
        <div id="productScroll"
            class="flex gap-3 overflow-x-auto pb-3 snap-x snap-mandatory scrollbar-hide">

            @foreach($products as $product)
            @php
            $isOutOfStock = $product->status === 'inactive' || $product->stock <= 0;
                $lowStock=$product->stock > 0 && $product->stock <= 10;
                    @endphp

                    <div class="w-[180px] h-[290px] bg-white rounded-2xl border border-gray-100 shadow-sm hover:shadow-lg transition overflow-hidden group relative flex flex-col flex-shrink-0">

                    <div class="h-[170px] flex-grow-0 flex-shrink-0 bg-gray-50 flex items-center justify-center overflow-hidden">
                        <img
                            src="{{ asset('/'.$product->image) }}"
                            class="max-h-full max-w-full object-contain transition-transform duration-500 {{ $isOutOfStock ? 'opacity-40' : 'group-hover:scale-110' }}">

                        @if($isOutOfStock)
                        <span class="absolute top-2 left-2 bg-gray-800 text-white text-[10px] font-black px-2 py-0.5 rounded z-10">
                            Out of Stock
                        </span>
                        @elseif($lowStock)
                        <span class="absolute top-2 left-2 bg-red-500 text-white text-[10px] font-black px-2 py-0.5 rounded z-10">
                            Only {{ $product->stock }} left
                        </span>
                        @endif
                    </div>

                    <div class="p-3 flex flex-col flex-grow">
                        <h3 class="text-xs font-semibold text-gray-800 leading-tight line-clamp-2 mb-1 h-8">
                            {{ $product->name }}
                        </h3>
                        <div class="flex items-center gap-1 text-[10px] mb-2">
                            <div class="flex text-yellow-400">
                                @php $rating = $product->averageRating(); @endphp
                                @for($i = 1; $i <= 5; $i++)
                                    <i class="{{ $i <= $rating ? 'fas' : 'far' }} fa-star"></i>
                                    @endfor
                            </div>
                            <span class="text-gray-400 font-bold">{{ number_format($rating,1) }}</span>
                        </div>

                        <div class="flex items-center gap-2 mt-auto">
                            <span class="text-orange-600 font-black text-sm">₹{{ number_format($product->price) }}</span>
                            @if($product->old_price)
                            <span class="line-through text-[10px] text-gray-400">₹{{ number_format($product->old_price) }}</span>
                            @endif
                        </div>
                    </div>

                    @if(!$isOutOfStock)
                    <form action="{{ route('cart.add', $product->id) }}" method="POST" class="absolute bottom-3 right-3 z-10">
                        @csrf
                        <button class="w-9 h-9 rounded-full bg-white border shadow flex items-center justify-center hover:bg-black hover:text-white transition">
                            <i class="fas fa-shopping-cart text-xs"></i>
                        </button>
                    </form>
                    @else
                    <div class="absolute bottom-3 right-3 w-9 h-9 rounded-full bg-gray-300 text-gray-500 flex items-center justify-center cursor-not-allowed">
                        <i class="fas fa-ban text-xs"></i>
                    </div>
                    @endif

                    <a href="{{ route('product.show', $product->id) }}" class="absolute inset-0 z-0"></a>
        </div>
        @endforeach

</div>
<!-- SEE MORE BUTTON -->
<div class="flex justify-center mt-6">
    @if(auth()->guard('vendor')->check() || auth()->guard('admin')->check())

    <a href="{{ route('products.index') }}"
        class="px-6 py-2 rounded-full border border-gray-300
              text-sm font-semibold text-gray-700
              bg-white shadow-sm
              hover:bg-black hover:text-white hover:border-black
              transition duration-300">
        See More →
    </a>
    @else


    <a href="{{ route('shop') }}"
        class="px-6 py-2 rounded-full border border-gray-300
                text-sm font-semibold text-gray-700
                bg-white shadow-sm
                hover:bg-black hover:text-white hover:border-black
                transition duration-300">
        See More →
    </a>
    @endif



</div>

</section>




</div>
@push('scripts')

<script src="{{ asset('assets/frontend/js/home.js') }}"></script>

<script>
    document.addEventListener('DOMContentLoaded', function () {

    const slider = document.getElementById("categorySlider");
    const prevBtn = document.getElementById("prevBtn");
    const nextBtn = document.getElementById("nextBtn");
    const dotsContainer = document.getElementById("sliderDots");

    let currentIndex = 0;
    let cardWidth = 0;
    let gap = 24;
    let totalCards = slider.children.length;
    let maxIndex = totalCards - 1;

    // 🔥 AUTO SLIDER
    let autoSlideInterval;
    let autoDelay = 3000;

    function startAutoSlide() {
        stopAutoSlide();

        autoSlideInterval = setInterval(() => {

            if (currentIndex < maxIndex) {
                currentIndex++;
            } else {
                currentIndex = 0; // 🔁 LOOP
            }

            updateSliderPosition();
            updateActiveDot();

        }, autoDelay);
    }

    function stopAutoSlide() {
        clearInterval(autoSlideInterval);
    }

    // INIT
    setTimeout(initSlider, 100);
    window.addEventListener('load', initSlider);

    function initSlider() {
        calculateDimensions();
        createDots();
        updateSliderPosition();
        updateActiveDot();
        startAutoSlide();
    }

    function calculateDimensions() {
        const card = document.querySelector(".category-card");

        if (card) {
            cardWidth = card.offsetWidth;
            totalCards = slider.children.length;
            maxIndex = totalCards - 1;

            if (currentIndex > maxIndex) currentIndex = maxIndex;
            if (currentIndex < 0) currentIndex = 0;
        }
    }

    function createDots() {
        dotsContainer.innerHTML = '';

        for (let i = 0; i < totalCards; i++) {
            const dot = document.createElement('span');
            dot.classList.add('dot');

            if (i === 0) dot.classList.add('active');

            dot.addEventListener('click', function () {
                currentIndex = i;

                updateSliderPosition();
                updateActiveDot();
                startAutoSlide();
            });

            dotsContainer.appendChild(dot);
        }
    }

    function updateSliderPosition() {
        const moveAmount = currentIndex * (cardWidth + gap);
        slider.style.transform = `translateX(-${moveAmount}px)`;
    }

    function updateActiveDot() {
        const dots = document.querySelectorAll('.dot');

        dots.forEach((dot, index) => {
            dot.classList.toggle('active', index === currentIndex);
        });
    }

    // 🔥 NEXT BUTTON
    nextBtn.onclick = function (e) {
        e.preventDefault();

        if (currentIndex < maxIndex) {
            currentIndex++;
        } else {
            currentIndex = 0;
        }

        updateSliderPosition();
        updateActiveDot();
        startAutoSlide();
    };

    // 🔥 PREV BUTTON
    prevBtn.onclick = function (e) {
        e.preventDefault();

        if (currentIndex > 0) {
            currentIndex--;
        } else {
            currentIndex = maxIndex;
        }

        updateSliderPosition();
        updateActiveDot();
        startAutoSlide();
    };

    // 🔥 HOVER PAUSE
    slider.addEventListener("mouseenter", stopAutoSlide);
    slider.addEventListener("mouseleave", startAutoSlide);

    // 🔥 TOUCH SWIPE
    let touchStartX = 0;
    let touchEndX = 0;

    slider.addEventListener('touchstart', (e) => {
        touchStartX = e.changedTouches[0].screenX;
    }, { passive: true });

    slider.addEventListener('touchend', (e) => {
        touchEndX = e.changedTouches[0].screenX;

        const diff = touchStartX - touchEndX;

        if (Math.abs(diff) > 50) {
            if (diff > 0) {
                currentIndex = (currentIndex < maxIndex) ? currentIndex + 1 : 0;
            } else {
                currentIndex = (currentIndex > 0) ? currentIndex - 1 : maxIndex;
            }

            updateSliderPosition();
            updateActiveDot();
            startAutoSlide();
        }
    }, { passive: true });

    // 🔥 RESIZE FIX
    let resizeTimer;

    window.addEventListener("resize", function () {
        clearTimeout(resizeTimer);

        resizeTimer = setTimeout(function () {
            calculateDimensions();
            updateSliderPosition();
        }, 250);
    });

});
</script>

<script>
    document.addEventListener("DOMContentLoaded", function () {

    const scrollContainer = document.getElementById("productScroll");

    let autoScrollInterval;
    let scrollAmount = 200; // ek step (card width approx)
    let autoDelay = 2500;

    function startAutoScroll() {
        stopAutoScroll();

        autoScrollInterval = setInterval(() => {

            // 👉 check end
            if (scrollContainer.scrollLeft + scrollContainer.clientWidth >= scrollContainer.scrollWidth - 5) {
                // 🔁 back to start
                scrollContainer.scrollTo({
                    left: 0,
                    behavior: "smooth"
                });
            } else {
                // 👉 move right
                scrollContainer.scrollBy({
                    left: scrollAmount,
                    behavior: "smooth"
                });
            }

        }, autoDelay);
    }

    function stopAutoScroll() {
        clearInterval(autoScrollInterval);
    }

    // 🔥 START AUTO
    startAutoScroll();

    // 🔥 HOVER PAUSE
    scrollContainer.addEventListener("mouseenter", stopAutoScroll);
    scrollContainer.addEventListener("mouseleave", startAutoScroll);

});
</script>

@endpush
@endsection