@extends('layouts.dashboard')

@section('title','Blogs')

@section('content')

<div class="bg-white rounded-2xl shadow border">

    <!-- HEADER -->
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 px-6 py-4 border-b">
      
    <div>
        <h1 class="text-xl font-bold text-gray-800">Blogs</h1>
    </div>

    <div class="flex flex-col sm:flex-row items-center gap-3 w-full sm:w-auto">
        <div class="relative w-full sm:w-64">
            <span class="absolute inset-y-0 left-0 pl-3 flex items-center text-gray-400">
                <i class="fas fa-search text-xs"></i>
            </span>
            <input type="text" id="commonTableSearch" placeholder="Search this table..." 
                   class="w-full pl-9 pr-4 py-2 border border-gray-300 rounded-lg text-sm focus:ring-1 focus:ring-indigo-500 outline-none transition-all">
        </div>

         <button onclick="openAddBlog()"
            class="w-full sm:w-auto bg-indigo-600 hover:bg-indigo-700 text-white px-4 py-2 rounded-lg text-sm flex items-center justify-center gap-2 shadow-sm">
            + Add Blog
        </button>
    </div>
</div>

    <!-- TABLE -->
    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead class="bg-gray-50 text-xs uppercase text-gray-600">
                <tr>
                    <th class="px-6 py-3 text-left">Title</th>
                    <th class="px-6 py-3 text-center">Status</th>
                    <th class="px-6 py-3 text-center">Created</th>
                    <th class="px-6 py-3 text-center">Action</th>
                </tr>
            </thead>

            <tbody class="divide-y">
                @foreach($blogs as $blog)
                <tr class="hover:bg-gray-50">
                    <td class="px-6 py-4 font-medium">{{ $blog->title }}</td>

                    <td class="px-6 py-4 text-center">
                        <span class="px-3 py-1 rounded-full text-xs font-semibold
                            {{ $blog->status === 'published'
                                ? 'bg-green-100 text-green-700'
                                : 'bg-yellow-100 text-yellow-700' }}">
                            {{ ucfirst($blog->status) }}
                        </span>
                    </td>

                    <td class="px-6 py-4 text-center text-gray-500">
                        {{ $blog->created_at->format('d M Y') }}
                    </td>

                    <td class="px-6 py-4 text-center">
                        <div class="flex justify-center gap-2 text-xs">

                            <button onclick='openViewBlog(@json($blog))'
                                class="px-2 py-1 bg-indigo-100 text-indigo-700 rounded">
                                View
                            </button>

                            <button onclick='openEditBlog(@json($blog))'
                                class="px-2 py-1 bg-yellow-100 text-yellow-700 rounded">
                                Edit
                            </button>

                            <form method="POST" action="{{ route('blogs.destroy',$blog) }}">
                                @csrf @method('DELETE')
                                <button onclick="return confirm('Delete blog?')"
                                    class="px-2 py-1 bg-red-100 text-red-700 rounded">
                                    Delete
                                </button>
                            </form>

                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>


<!-- ================= VIEW BLOG MODAL ================= -->
<div id="viewBlogModal"
 class="hidden fixed inset-0 bg-black/70 z-50 flex items-center justify-center">

<div class="bg-white w-full max-w-3xl rounded-2xl shadow flex flex-col max-h-[85vh]">

    <div class="flex justify-between items-center px-6 py-4 border-b bg-gray-50">
        <h3 class="font-semibold text-lg" id="viewTitle"></h3>
        <button onclick="closeBlogModals()" class="text-2xl">&times;</button>
    </div>

    <div class="p-6 overflow-y-auto text-sm leading-relaxed" id="viewContent"></div>

</div>
</div>


<!-- ================= ADD BLOG MODAL ================= -->
<div id="addBlogModal"
 class="hidden fixed inset-0 bg-black/70 z-50 flex items-center justify-center">

<div class="bg-white w-full max-w-3xl rounded-2xl shadow flex flex-col max-h-[90vh]">

    <div class="px-6 py-4 border-b bg-gray-50">
        <h3 class="font-semibold text-lg">Add Blog</h3>
    </div>

    <form method="POST" action="{{ route('blogs.store') }}"
          enctype="multipart/form-data"
          class="p-6 overflow-y-auto text-sm space-y-3">
        @csrf

        <input name="title" placeholder="Title"
               class="w-full border rounded-lg p-2">

        <textarea name="short_description" rows="2"
                  placeholder="Short description"
                  class="w-full border rounded-lg p-2"></textarea>

        <textarea name="content" rows="6"
                  placeholder="Content"
                  class="w-full border rounded-lg p-2"></textarea>

        <select name="status" class="w-full border rounded-lg p-2">
            <option value="draft">Draft</option>
            <option value="published">Published</option>
        </select>

        <input type="file" name="image" class="w-full">

        <div class="flex justify-end gap-2 pt-4">
            <button type="button" onclick="closeBlogModals()"
                    class="px-4 py-2 border rounded">
                Cancel
            </button>
            <button class="px-4 py-2 bg-indigo-600 text-white rounded">
                Save
            </button>
        </div>
    </form>

</div>
</div>
<div id="editBlogModal"
 class="hidden fixed inset-0 bg-black/70 z-50 flex items-center justify-center">

<div class="bg-white w-full max-w-3xl rounded-2xl shadow flex flex-col max-h-[90vh]">

    <div class="px-6 py-4 border-b bg-gray-50">
        <h3 class="font-semibold text-lg">Edit Blog</h3>
    </div>

    <form id="editBlogForm" method="POST" enctype="multipart/form-data"
          class="p-6 overflow-y-auto text-sm space-y-3">
        @csrf @method('PUT')

        <input id="edit_title" name="title"
               class="w-full border rounded-lg p-2">

        <textarea id="edit_short" name="short_description"
                  rows="2"
                  class="w-full border rounded-lg p-2"></textarea>

        <textarea id="edit_content" name="content"
                  rows="6"
                  class="w-full border rounded-lg p-2"></textarea>

        <select id="edit_status" name="status"
                class="w-full border rounded-lg p-2">
            <option value="draft">Draft</option>
            <option value="published">Published</option>
        </select>

        <img id="edit_image_preview"
             class="w-full h-48 object-contain border rounded-lg bg-gray-50">

        <input type="file" name="image" class="w-full">

        <div class="flex justify-end gap-2 pt-4">
            <button type="button" onclick="closeBlogModals()"
                    class="px-4 py-2 border rounded">
                Cancel
            </button>
            <button class="px-4 py-2 bg-indigo-600 text-white rounded">
                Update
            </button>
        </div>
    </form>

</div>
</div>





@endsection
