<header class="sticky top-0 z-40 bg-white border-b border-gray-200">
    <div class="px-6 py-3 flex items-center justify-between">
        <div class="flex items-center flex-1">
            <button id="mobile-menu-button" class="text-gray-500 lg:hidden mr-4">
                <i class="fas fa-bars text-xl"></i>
            </button>

            <!--<div class="relative w-full max-w-sm">-->
            <!--    <span class="absolute inset-y-0 left-0 pl-3 flex items-center">-->
            <!--        <i class="fas fa-search text-gray-400"></i>-->
            <!--    </span>-->
            <!--    <input id="globalSearch" -->
            <!--           autocomplete="off" -->
            <!--           class="w-full pl-10 pr-4 py-2 rounded-full border border-gray-300 bg-gray-50 focus:bg-white focus:border-indigo-400 focus:ring-1 focus:ring-indigo-400 text-sm outline-none transition" -->
            <!--           type="text" -->
            <!--           placeholder="Search products, categories...">-->
                
            <!--    <div id="search-results" class="absolute left-0 right-0 mt-2 bg-white border border-gray-200 rounded-xl shadow-lg hidden z-50 max-h-96 overflow-y-auto">-->
            <!--    </div>-->
            <!--</div>-->
        </div>

        <div class="flex items-center gap-4">

            <a href="{{ route('profile.edit') }}">
            <div class="flex items-center gap-2">
                <div class="w-9 h-9 bg-indigo-100 text-indigo-700 rounded-full flex items-center justify-center font-bold text-sm ring-2 ring-indigo-50">
                    {{ strtoupper(substr(Auth::user()->name ?? 'A', 0, 1)) }}
                </div>
                <span class="text-sm font-medium text-gray-700 hidden md:block">
                    {{ Auth::user()->name ?? 'Admin' }}
                </span>
            </div>
            </a>
        </div>
    </div>
</header>



