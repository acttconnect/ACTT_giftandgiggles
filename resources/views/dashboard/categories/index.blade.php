@extends('layouts.dashboard')
@section('title','Categories')

@section('content')

<div class="flex justify-between items-center mb-6">
    <h1 class="text-2xl font-bold">Categories Management</h1>
    <div class="flex flex-col sm:flex-row items-center gap-3 w-full sm:w-auto">
        <div class="relative w-full sm:w-64">
            <span class="absolute inset-y-0 left-0 pl-3 flex items-center text-gray-400">
                <i class="fas fa-search text-xs"></i>
            </span>
            <input type="text" id="commonTableSearch" placeholder="Search this table..." 
                   class="w-full pl-9 pr-4 py-2 border border-gray-300 rounded-lg text-sm focus:ring-1 focus:ring-indigo-500 outline-none transition-all">
        </div>

          <button onclick="openCreateCategory()" class="w-full sm:w-auto bg-indigo-600 hover:bg-indigo-700 text-white px-4 py-2 rounded-lg text-sm flex items-center justify-center gap-2 shadow-sm">
        + Add Category
    </button>
    </div>
  
</div>

<div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-6">

@foreach($categories as $cat)
<div class="category-card bg-white rounded-2xl shadow-sm hover:shadow-xl transition-all duration-300 border border-gray-100 overflow-hidden group">

    <!-- Image -->
    <div class="relative">
        @if($cat->image)
            <img src="{{ asset($cat->image) }}"
                 class="w-full h-40 object-cover">
                 
        @else
            <div class="w-full h-40 bg-gradient-to-r from-indigo-100 to-purple-100 flex items-center justify-center">
                <span class="text-indigo-600 font-semibold text-lg">
                    {{ strtoupper(substr($cat->name,0,1)) }}
                </span>
            </div>
        @endif

        <div class="absolute top-3 right-3 bg-white/90 px-3 py-1 rounded-full text-xs font-medium shadow">
            {{ $cat->children->count() }} Subs
        </div>
    </div>

    <!-- Content -->
    <div class="p-5">

        <h2 class="font-semibold text-lg text-gray-800 mb-3">
            {{ $cat->name }}
        </h2>

        <!-- Subcategories -->
        <div class="space-y-2 mb-4">
            @forelse($cat->children as $sub)
                <div class="flex items-center justify-between bg-gray-50 px-3 py-2 rounded-lg hover:bg-gray-100 transition">
                    <span class="text-sm text-gray-700">
                        {{ $sub->name }}
                    </span>

                    <div class="flex gap-2 text-xs">
                        <button onclick="editSubCategory({{ $sub->id }}, `{{ $sub->name }}`)"
                                class="text-indigo-600 hover:text-indigo-800">
                            Edit
                        </button>
                        <form method="POST" action="{{ route('categories.destroy',$sub->id) }}">
                            @csrf @method('DELETE')
                            <button class="text-red-500 hover:text-red-700">
                                Delete
                            </button>
                        </form>
                    </div>
                </div>
            @empty
                <p class="text-sm text-gray-400 italic">
                    No subcategories added
                </p>
            @endforelse
        </div>

        <!-- Action Buttons -->
       <div class="flex justify-between items-center pt-3 border-t">

    <!-- Add Sub Button -->
    <button onclick="openSubCreate({{ $cat->id }})"
        class="text-xs bg-green-50 text-green-600 px-2.5 py-1 rounded-md 
               hover:bg-green-100 transition flex items-center gap-1">
        <i class="fa-solid fa-plus text-[10px]"></i>
        Sub
    </button>

    <div class="flex gap-1.5">

        <!-- View Button -->
<button 
    onclick="viewCategory('{{ addslashes($cat->name) }}', '{{ $cat->image ? asset($cat->image) : '' }}')"
    class="text-xs bg-indigo-50 text-indigo-600 px-2.5 py-1 rounded-md 
           hover:bg-indigo-100 transition"
>
    View
</button>

        <!-- Edit -->
        <button onclick="editCategory({{ $cat->id }}, '{{ $cat->name }}')"
            class="text-xs bg-yellow-50 text-yellow-600 px-2.5 py-1 rounded-md 
                   hover:bg-yellow-100 transition">
            Edit
        </button>

        <!-- Delete -->
        <form method="POST" action="{{ route('categories.destroy',$cat->id) }}">
            @csrf @method('DELETE')
            <button
                class="text-xs bg-red-50 text-red-600 px-2.5 py-1 rounded-md 
                       hover:bg-red-100 transition">
                Delete
            </button>
        </form>

    </div>

</div>


    </div>

</div>
@endforeach

</div>

<div id="noResultsMessage" class="text-center text-gray-500 mt-4 hidden">
    No results found
</div>


<div class="mt-6">{{ $categories->links() }}</div>

<div id="createCategoryModal" class="hidden fixed inset-0 bg-black/60 backdrop-blur-sm flex items-center justify-center z-50 p-4">

    <div class="bg-white w-full max-w-md rounded-2xl shadow-2xl p-6 relative animate-fadeIn">

        <h2 class="text-2xl font-semibold text-gray-800 mb-6">
            Create Category
        </h2>

        <form method="POST" action="{{ route('categories.store') }}" enctype="multipart/form-data">
            @csrf

            <!-- Name -->
            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-600 mb-1">
                    Category Name
                </label>
                <input name="name"
                    class="w-full border border-gray-300 rounded-lg p-2.5 focus:ring-2 focus:ring-indigo-500 focus:outline-none"
                    placeholder="Enter category name"
                    required>
            </div>

            <!-- Image Upload -->
            <div class="mb-6">
                <label class="block text-sm font-medium text-gray-600 mb-1">
                    Category Image (Optional)
                </label>
                <input type="file" name="image"
                    class="w-full text-sm border border-gray-300 rounded-lg p-2 file:mr-4 file:py-2 file:px-4
                    file:rounded-lg file:border-0 file:text-sm file:font-semibold
                    file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100">
            </div>

            <!-- Buttons -->
            <div class="flex justify-end gap-3">
                <button type="button" onclick="closeModals()"
                    class="px-4 py-2 rounded-lg bg-gray-100 hover:bg-gray-200 transition">
                    Cancel
                </button>

                <button
                    class="px-5 py-2 rounded-lg bg-indigo-600 text-white hover:bg-indigo-700 transition shadow-md">
                    Save
                </button>
            </div>
        </form>
    </div>
</div>


<div id="editCategoryModal" class="hidden fixed inset-0 bg-black/60 backdrop-blur-sm flex items-center justify-center z-50 p-4">

    <div class="bg-white w-full max-w-md rounded-2xl shadow-2xl p-6">

        <h2 class="text-2xl font-semibold text-gray-800 mb-6">
            Update Category
        </h2>

        <form method="POST" id="editCategoryForm" enctype="multipart/form-data">
            @csrf @method('PUT')

            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-600 mb-1">
                    Category Name
                </label>
                <input id="editCategoryName" name="name"
                    class="w-full border border-gray-300 rounded-lg p-2.5 focus:ring-2 focus:ring-indigo-500 focus:outline-none"
                    required>
            </div>

            <!-- Image Upload -->
            <div class="mb-6">
                <label class="block text-sm font-medium text-gray-600 mb-1">
                    Update Image
                </label>
                <input type="file" name="image"
                    class="w-full text-sm border border-gray-300 rounded-lg p-2 file:mr-4 file:py-2 file:px-4
                    file:rounded-lg file:border-0 file:text-sm file:font-semibold
                    file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100">
            </div>

            <div class="flex justify-end gap-3">
                <button type="button" onclick="closeModals()"
                    class="px-4 py-2 rounded-lg bg-gray-100 hover:bg-gray-200 transition">
                    Cancel
                </button>

                <button
                    class="px-5 py-2 rounded-lg bg-indigo-600 text-white hover:bg-indigo-700 transition shadow-md">
                    Update
                </button>
            </div>
        </form>
    </div>
</div>


<div id="viewCategoryModal" class="hidden fixed inset-0 bg-black/60 backdrop-blur-sm flex items-center justify-center z-50 p-4">

    <div class="bg-white w-full max-w-md rounded-2xl shadow-2xl p-6">

        <h2 class="text-2xl font-semibold text-gray-800 mb-4">
            Category Details
        </h2>

        <div class="space-y-3">
            <p>
                <strong class="text-gray-600">Name:</strong>
                <span id="viewCategoryName" class="text-gray-800"></span>
            </p>

            <img id="viewCategoryImage"
                class="w-full h-40 object-cover rounded-lg border hidden">
        </div>

        <div class="text-right mt-6">
            <button onclick="closeModals()"
                class="px-5 py-2 rounded-lg bg-gray-200 hover:bg-gray-300 transition">
                Close
            </button>
        </div>
    </div>
</div>


<div id="createSubModal"
    class="hidden fixed inset-0 bg-black/60 backdrop-blur-sm flex items-center justify-center z-50 p-4">

    <div class="bg-white w-full max-w-md rounded-2xl shadow-2xl p-6 relative">

        <h2 class="text-2xl font-semibold text-gray-800 mb-6">
            Add Subcategory
        </h2>

        <form method="POST" action="{{ route('categories.store') }}"
              enctype="multipart/form-data">
            @csrf

            <input type="hidden" name="parent_id" id="subParentId">

            <!-- Subcategory Name -->
            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-600 mb-1">
                    Subcategory Name
                </label>
                <input name="name"
                    class="w-full border border-gray-300 rounded-lg p-2.5 
                    focus:ring-2 focus:ring-green-500 focus:outline-none"
                    placeholder="Enter subcategory name"
                    required>
            </div>

            <!-- Image Upload -->
            <div class="mb-6">
                <label class="block text-sm font-medium text-gray-600 mb-1">
                    Subcategory Image (Optional)
                </label>
                <input type="file" name="image"
                    class="w-full text-sm border border-gray-300 rounded-lg p-2
                    file:mr-4 file:py-2 file:px-4
                    file:rounded-lg file:border-0
                    file:text-sm file:font-semibold
                    file:bg-green-50 file:text-green-700
                    hover:file:bg-green-100">
            </div>

            <!-- Buttons -->
            <div class="flex justify-end gap-3">
                <button type="button" onclick="closeModals()"
                    class="px-4 py-2 rounded-lg bg-gray-100 hover:bg-gray-200 transition">
                    Cancel
                </button>

                <button
                    class="px-5 py-2 rounded-lg bg-green-600 text-white hover:bg-green-700 transition shadow-md">
                    Add
                </button>
            </div>

        </form>
    </div>
</div>


<div id="editSubModal"
    class="hidden fixed inset-0 bg-black/60 backdrop-blur-sm flex items-center justify-center z-50 p-4">

    <div class="bg-white w-full max-w-md rounded-2xl shadow-2xl p-6">

        <h2 class="text-2xl font-semibold text-gray-800 mb-6">
            Update Subcategory
        </h2>

        <form method="POST" id="editSubForm"
              enctype="multipart/form-data">
            @csrf @method('PUT')

            <!-- Name -->
            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-600 mb-1">
                    Subcategory Name
                </label>
                <input id="editSubName" name="name"
                    class="w-full border border-gray-300 rounded-lg p-2.5
                    focus:ring-2 focus:ring-indigo-500 focus:outline-none"
                    required>
            </div>

            <!-- Update Image -->
            <div class="mb-6">
                <label class="block text-sm font-medium text-gray-600 mb-1">
                    Update Image (Optional)
                </label>
                <input type="file" name="image"
                    class="w-full text-sm border border-gray-300 rounded-lg p-2
                    file:mr-4 file:py-2 file:px-4
                    file:rounded-lg file:border-0
                    file:text-sm file:font-semibold
                    file:bg-indigo-50 file:text-indigo-700
                    hover:file:bg-indigo-100">
            </div>

            <!-- Buttons -->
            <div class="flex justify-end gap-3">
                <button type="button" onclick="closeModals()"
                    class="px-4 py-2 rounded-lg bg-gray-100 hover:bg-gray-200 transition">
                    Cancel
                </button>

                <button
                    class="px-5 py-2 rounded-lg bg-indigo-600 text-white hover:bg-indigo-700 transition shadow-md">
                    Update
                </button>
            </div>

        </form>
    </div>
</div>


<script>

document.addEventListener("DOMContentLoaded", function () {

    const searchInput = document.getElementById("commonTableSearch");
    const cards = document.querySelectorAll(".category-card");
    const noResultsMsg = document.getElementById("noResultsMessage");

    searchInput.addEventListener("keyup", function () {

        const searchText = this.value.toLowerCase();
        let hasMatch = false;

        cards.forEach(card => {
            const text = card.innerText.toLowerCase();
            if (text.includes(searchText)) {
                card.style.display = "block";
                hasMatch = true;
            } else {
                card.style.display = "none";
            }
        });

        // Show or hide "No results found"
        if (!hasMatch) {
            noResultsMsg.classList.remove("hidden");
        } else {
            noResultsMsg.classList.add("hidden");
        }

    });

});
</script>


@endsection