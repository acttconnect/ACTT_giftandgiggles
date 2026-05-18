
@if(method_exists($relatedProducts, 'lastPage') && $relatedProducts->lastPage() > 1)
<div class="mt-12 flex justify-center">
    <div class="flex gap-2">

        {{-- Previous --}}
        <a href="{{ $data->previousPageUrl() ?? '#' }}"
           class="w-10 h-10 border rounded-sm flex items-center justify-center
           {{ $data->onFirstPage() ? 'text-gray-300 cursor-not-allowed' : 'text-gray-600 hover:border-gray-900 hover:text-black' }}">
            <i class="fas fa-chevron-left text-xs"></i>
        </a>

        {{-- Pages --}}
        @for ($i = 1; $i <= $data->lastPage(); $i++)
            @if ($i == $data->currentPage())
                <span class="w-10 h-10 border bg-gray-900 text-white rounded-sm font-bold text-sm flex items-center justify-center">
                    {{ $i }}
                </span>
            @elseif ($i == 1 || $i == $data->lastPage() || abs($i - $data->currentPage()) <= 1)
                <a href="{{ $data->url($i) }}"
                   class="w-10 h-10 border text-gray-600 rounded-sm font-bold text-sm flex items-center justify-center hover:border-gray-900">
                    {{ $i }}
                </a>
            @elseif ($i == 2 || $i == $data->lastPage() - 1)
                <span class="w-10 h-10 flex items-end justify-center text-gray-400 pb-2">...</span>
            @endif
        @endfor

        {{-- Next --}}
        <a href="{{ $data->nextPageUrl() ?? '#' }}"
           class="w-10 h-10 border rounded-sm flex items-center justify-center
           {{ $data->hasMorePages() ? 'text-gray-600 hover:border-gray-900' : 'text-gray-300 cursor-not-allowed' }}">
            <i class="fas fa-chevron-right text-xs"></i>
        </a>

    </div>
</div>
@endif
