@extends('layouts.frontend')

@section('title', $category->name . ' - Gifts & Giggles')

@section('content') 

@include('components.frontend.breadcrumb', ['page_name' => $category->name])

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6">

    <!-- CATEGORY NAME (PILL STYLE) -->
    <div class="mb-6">
        <span class="inline-block bg-blue-50 text-blue-700 text-sm font-medium px-4 py-1 rounded-full border border-blue-100">
            {{ $category->name }}
        </span>
    </div>

    <!-- SUBCATEGORIES -->
    @if($category->children->count())

        <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-6 gap-4">

            @foreach($category->children as $sub)
                <a href="{{ route('subcategory.show', $sub->id) }}">

                    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm
                                hover:shadow-xl hover:-translate-y-1 transition-all duration-300
                                overflow-hidden group">

                        <!-- IMAGE -->
                        <div class="aspect-square bg-gray-50 flex items-center justify-center p-3">
                            <img src="{{ $sub->image ? asset($sub->image) : ($category->image ? asset($category->image) : 'https://via.placeholder.com/200') }}"
                                 class="h-full w-full object-contain group-hover:scale-110 transition-transform duration-500">
                        </div>

                        <!-- NAME -->
                        <div class="p-2 text-center">
                            <span class="text-[11px] sm:text-xs font-medium text-gray-800 line-clamp-1">
                                {{ $sub->name }}
                            </span>
                        </div>

                    </div>

                </a>
            @endforeach

        </div>

    @else

        <!-- EMPTY STATE -->
        <div class="flex flex-col items-center justify-center py-10 border border-dashed border-gray-300 rounded-xl bg-gray-50">

            <p class="text-gray-500 text-sm mb-4 text-center">
                No subcategories found for this category.
            </p>

            <div class="flex gap-3">
                <a href="{{ route('home') }}"
                   class="px-4 py-2 bg-blue-600 text-white rounded-md text-sm hover:bg-blue-700 transition">
                   Go to Home
                </a>

                <a href="{{ route('shop') }}"
                   class="px-4 py-2 bg-gray-200 text-gray-800 rounded-md text-sm hover:bg-gray-300 transition">
                   Browse Categories
                </a>
            </div>

        </div>

    @endif

</div>

@endsection