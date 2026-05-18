@extends('layouts.frontend')

@section('title', 'Search Results - Gifts & Giggles')

@section('content')

@include('components.frontend.breadcrumb', ['page_name' => 'Search Results'])

<div style="max-width:1400px;margin:auto;padding:12px 12px 24px 12px;">

  <h1 class="text-xl font-semibold mb-4 text-gray-800">
    Search results for: <span class="text-indigo-600">{{ $query }}</span>
  </h1>

  <div class="flex flex-col lg:flex-row gap-6">

    {{-- FILTER --}}
    <aside class="w-full lg:w-72">
      @include('components.frontend.filters')
    </aside>

    {{-- PRODUCTS --}}
    <main class="flex-1">

      <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 xl:grid-cols-5 gap-3 sm:gap-4">

        @forelse($products as $product)

          @php
            $isOutOfStock = $product->status === 'inactive' || $product->stock <= 0;
            $lowStock = $product->stock > 0 && $product->stock <= 10;
            $rating = $product->averageRating();
          @endphp

          <div class="bg-white rounded-2xl border border-gray-100 shadow-sm
                      hover:shadow-xl hover:-translate-y-1 transition-all duration-300
                      overflow-hidden group relative">

            {{-- BADGES --}}
            <div class="absolute top-2 left-2 z-10 flex flex-col gap-1">

              @if($product->discount > 0)
                <span class="bg-green-600 text-white text-[10px] font-black px-2 py-0.5 rounded">
                  {{ $product->discount }}% OFF
                </span>
              @endif

              @if($lowStock)
                <span class="bg-red-500 text-white text-[10px] font-black px-2 py-0.5 rounded">
                  Only {{ $product->stock }} left
                </span>
              @endif

              @if($isOutOfStock)
                <span class="bg-gray-800 text-white text-[10px] font-black px-2 py-0.5 rounded">
                  Out of Stock
                </span>
              @endif

            </div>

            {{-- IMAGE --}}
            <div class="relative aspect-square bg-gray-50 flex items-center justify-center overflow-hidden p-2">
              <img
                src="{{ $product->image ? asset($product->image) : 'https://via.placeholder.com/200' }}"
                class="h-full w-full object-contain transition-transform duration-500 {{ $isOutOfStock ? 'opacity-40' : 'group-hover:scale-110' }}"
              >
            </div>

            {{-- CONTENT --}}
            <div class="p-2 sm:p-3">

              {{-- NAME --}}
              <h3 class="text-[11px] sm:text-xs font-semibold text-gray-800 leading-tight line-clamp-2 mb-1">
                {{ $product->name }}
              </h3>

              {{-- ⭐ RATING --}}
              <div class="flex items-center gap-1 text-[10px] mb-1">
                <div class="flex text-yellow-400">
                  @for($i=1; $i<=5; $i++)
                    <i class="{{ $i <= $rating ? 'fas' : 'far' }} fa-star"></i>
                  @endfor
                </div>
                <span class="text-gray-400 font-bold">
                  {{ number_format($rating,1) }}
                </span>
              </div>

              {{-- PRICE --}}
              <div class="flex items-center gap-2">
                <span class="text-red-600 font-black text-[13px] sm:text-sm">
                  ₹{{ number_format($product->price) }}
                </span>

                @if($product->actual_price > $product->price)
                  <span class="line-through text-[10px] text-gray-400">
                    ₹{{ number_format($product->actual_price) }}
                  </span>
                @endif
              </div>

            </div>

            {{-- CART --}}
            @if(!$isOutOfStock)
              <form action="{{ route('cart.add', $product->id) }}" method="POST"
                    class="absolute bottom-3 right-3 z-10">
                @csrf
                <button class="w-8 h-8 sm:w-9 sm:h-9 rounded-full bg-white border shadow flex items-center justify-center hover:bg-red-600 hover:text-white transition">
                  <i class="fas fa-shopping-cart text-xs"></i>
                </button>
              </form>
            @else
              <div class="absolute bottom-3 right-3 w-8 h-8 sm:w-9 sm:h-9 rounded-full bg-gray-300 text-gray-500 flex items-center justify-center cursor-not-allowed">
                <i class="fas fa-ban text-xs"></i>
              </div>
            @endif

            <a href="{{ route('product.show', $product->id) }}" class="absolute inset-0"></a>

          </div>

        @empty

          <div class="col-span-full py-20 text-center">
            <p class="text-gray-500">No products found for "<b>{{ $query }}</b>"</p>
            <a href="{{ route('shop') }}"
               class="mt-4 inline-block bg-indigo-600 text-white px-5 py-2 rounded-full">
               Go Back
            </a>
          </div>

        @endforelse

      </div>

      {{-- PAGINATION --}}
      <div class="mt-6">
        {{ $products->links() }}
      </div>

    </main>

  </div>
</div>

<style>
body { background-color: #f4f4f4; }

.line-clamp-2 {
  display: -webkit-box;
  -webkit-line-clamp: 2;
  -webkit-box-orient: vertical;
  overflow: hidden;
}
</style>
<script>
// AUTO SUBMIT FOR FILTERS
const filterForm = document.getElementById('filterForm');

if(filterForm){
  // Existing input change listener
  filterForm.querySelectorAll('input').forEach(input => {
    input.addEventListener('change', () => {
      filterForm.submit();
    });
  });

  // NEW: select (sort by) listener
  filterForm.querySelectorAll('select').forEach(select => {
    select.addEventListener('change', () => {
      filterForm.submit();
    });
  });
}

  const priceRange = document.getElementById('priceRange');
  const priceValue = document.getElementById('priceValue');

  function updatePrice() {
    priceValue.innerText = '₹' + priceRange.value;
  }
  updatePrice();

  priceRange.addEventListener('input', updatePrice);

  if(priceRange){
    updatePrice();
    priceRange.addEventListener('input', updatePrice);
  }
</script>

@endsection