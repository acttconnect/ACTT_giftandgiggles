<div class="w-full bg-white border-b border-gray-100">
    <div class="max-w-[1400px] mx-auto px-4 py-3">
        <nav class="flex items-center flex-wrap gap-2 text-[12px] font-medium text-gray-500">
            
            <a href="{{ route('home') }}" class="flex items-center gap-1.5 hover:text-orange-600 transition-colors duration-200">
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
                </svg>
                <span>Home</span>
            </a>

            <svg class="w-3 h-3 text-gray-300 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd" />
            </svg>

            <a href="{{ route('shop') }}" class="hover:text-orange-600 transition-colors duration-200">
                {{ $page_name ?? 'Shop' }}
            </a>

            @if(isset($product_name))
                <svg class="w-3 h-3 text-gray-300 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd" />
                </svg>

                <span class="text-gray-900 font-semibold truncate max-w-[200px] md:max-w-none">
                    {{ $product_name }}
                </span>
            @endif

        </nav>
    </div>
</div>