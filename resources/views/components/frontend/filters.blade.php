   <aside
      id="filterAside"
      class="w-full lg:w-72 bg-white rounded-2xl border border-gray-100 shadow-md p-5 hidden lg:block"
      style="height:fit-content;"
    >

      <h3 class="text-lg font-bold mb-4 border-b pb-2">Filters</h3>

      <form id="filterForm" action="{{ url()->current() }}" method="GET" class="space-y-5">
       <!-- IMPORTANT FIX -->
    <input type="hidden" name="query" value="{{ request('query') }}">
        <!-- CATEGORY -->
        <div>
          <h4 class="font-semibold text-sm mb-2">Category</h4>
          <div class="space-y-1 max-h-48 overflow-y-auto text-sm">
            <label class="flex items-center gap-2">
              <input type="radio" name="category" value="" {{ request('category') == '' ? 'checked' : '' }}>
              <span>All</span>
            </label>
            @foreach($categories as $category)
              <label class="flex items-center gap-2">
                <input type="radio" name="category" value="{{ $category->id }}" {{ request('category') == $category->id ? 'checked' : '' }}>
                <span>{{ $category->name }}</span>
              </label>
              @foreach($category->children as $child)
                <label class="flex items-center gap-2 ml-4 text-gray-600">
                  <input type="radio" name="category" value="{{ $child->id }}" {{ request('category') == $child->id ? 'checked' : '' }}>
                  <span>{{ $child->name }}</span>
                </label>
              @endforeach
            @endforeach
          </div>
        </div>

        <!-- PRICE -->
        <div>
          <h4 class="font-semibold text-sm mb-2">Price</h4>
          <input type="range" min="100" max="20000" value="{{ request('price') ?? 20000 }}" class="w-full accent-red-600" id="priceRange" name="price">
          <div class="flex justify-between text-xs text-gray-500 mt-2">
            <span>₹100</span>
            <span id="priceValue">₹2000</span>
          </div>
        </div>

        <!-- STOCK -->
<!-- ===== SORT BY ===== -->
<!-- ===== SORT BY (DROPDOWN) ===== -->
<div>
  <h4 class="font-semibold text-sm mb-2">Sort By</h4>
  <select name="sort" class="w-full border-gray-200 rounded-xl p-3 bg-gray-50 text-sm">
    <option value="">Default</option>
    <option value="low_high" {{ request('sort') == 'low_high' ? 'selected' : '' }}>
      Price: Low to High
    </option>
    <option value="high_low" {{ request('sort') == 'high_low' ? 'selected' : '' }}>
      Price: High to Low
    </option>
    <option value="newest" {{ request('sort') == 'newest' ? 'selected' : '' }}>
      Newest First
    </option>
  </select>
</div>

<!-- ===== RATING FILTER ===== -->

<div>
  <h4 class="font-semibold text-sm mb-2">Rating</h4>
  <div class="space-y-1 text-sm">
    <label class="flex items-center gap-2">
      <input type="radio" name="rating" value="" {{ request('rating') == '' ? 'checked' : '' }}>
      <span>All Ratings</span>
    </label>
    @for($i = 5; $i >= 1; $i--)
      <label class="flex items-center gap-2">
        <input type="radio" name="rating" value="{{ $i }}" {{ request('rating') == $i ? 'checked' : '' }}>
        <span class="flex items-center gap-1">
          @for($star=1; $star <= $i; $star++)
            <i class="fas fa-star text-yellow-400 text-[10px]"></i>
          @endfor
        </span>
      </label>
    @endfor
  </div>
</div>

<!-- ===== BUTTONS ===== -->
<div class="flex gap-2 pt-2">
  <button type="submit" class="flex-1 bg-red-600 text-white py-2 rounded-lg text-sm">
    Apply
  </button>
 
  <a href="{{ url()->current() }}?query={{ request('query') }}"
   class="flex-1 text-center border py-2 rounded-lg text-sm">
   Clear
</a>
</div>

      </form>
    </aside>