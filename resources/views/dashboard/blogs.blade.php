@extends('layouts.dashboard')

@section('title', 'Blogs Management')

@section('content')

<!-- HEADER -->
<div class="flex justify-between items-center mb-6">
    <h1 class="text-2xl font-bold text-gray-800">Blogs Management</h1>

    <a href="{{ route('blogs.create') }}"
       class="bg-indigo-600 text-white px-4 py-2 rounded-lg hover:bg-indigo-700">
        <i class="fas fa-plus mr-2"></i>Create Post
    </a>
</div>

<!-- STATS -->
<div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-6">

    <div class="bg-white rounded-xl shadow p-6 flex items-center">
        <div class="w-14 h-14 bg-blue-100 rounded-lg flex items-center justify-center text-blue-600 mr-4">
            <i class="fas fa-newspaper text-xl"></i>
        </div>
        <div>
            <p class="text-2xl font-bold">{{ $totalBlogs }}</p>
            <p class="text-gray-500 text-sm">Total Blogs</p>
        </div>
    </div>

    <div class="bg-white rounded-xl shadow p-6 flex items-center">
        <div class="w-14 h-14 bg-green-100 rounded-lg flex items-center justify-center text-green-600 mr-4">
            <i class="fas fa-check-circle text-xl"></i>
        </div>
        <div>
            <p class="text-2xl font-bold">{{ $publishedBlogs }}</p>
            <p class="text-gray-500 text-sm">Published</p>
        </div>
    </div>

    <div class="bg-white rounded-xl shadow p-6 flex items-center">
        <div class="w-14 h-14 bg-yellow-100 rounded-lg flex items-center justify-center text-yellow-600 mr-4">
            <i class="fas fa-clock text-xl"></i>
        </div>
        <div>
            <p class="text-2xl font-bold">{{ $draftBlogs }}</p>
            <p class="text-gray-500 text-sm">Drafts</p>
        </div>
    </div>

</div>

<!-- BLOGS TABLE -->
<div class="bg-white rounded-xl shadow overflow-hidden">
    <table class="w-full">
        <thead class="bg-gray-100 text-gray-600 text-sm">
            <tr>
                <th class="p-4 text-left">Image</th>
                <th class="p-4 text-left">Title</th>
                <th class="p-4">Status</th>
                <th class="p-4">Created</th>
                <th class="p-4 text-center">Action</th>
            </tr>
        </thead>

        <tbody>
        @forelse($blogs as $blog)
            <tr class="border-t hover:bg-gray-50">
                <td class="p-4">
                    @if($blog->image)
                        <img src="{{ asset('storage/'.$blog->image) }}"
                             class="w-16 h-12 object-cover rounded">
                    @else
                        <span class="text-gray-400">No Image</span>
                    @endif
                </td>

                <td class="p-4 font-medium">
                    {{ $blog->title }}
                </td>

                <td class="p-4">
                    <span class="px-3 py-1 rounded-full text-sm
                        {{ $blog->status === 'published'
                            ? 'bg-green-100 text-green-700'
                            : 'bg-yellow-100 text-yellow-700' }}">
                        {{ ucfirst($blog->status) }}
                    </span>
                </td>

                <td class="p-4 text-sm text-gray-500">
                    {{ $blog->created_at->format('d M Y') }}
                </td>

               <td class="p-4 text-center space-x-3">
                    <button
                        onclick="openViewModal(@json($blog))"
                        class="text-blue-600 hover:underline">
                        View
                    </button>

                    <button
                        onclick="openEditModal(@json($blog))"
                        class="text-green-600 hover:underline">
                        Edit
                    </button>

                    <form action="{{ route('blogs.destroy',$blog) }}"
                        method="POST"
                        class="inline"
                        onsubmit="return confirm('Delete this blog?')">
                        @csrf
                        @method('DELETE')
                        <button class="text-red-600 hover:underline">
                            Delete
                        </button>
                    </form>
                </td>

            </tr>
        @empty
            <tr>
                <td colspan="5" class="p-6 text-center text-gray-500">
                    No blogs found
                </td>
            </tr>
        @endforelse
        </tbody>
    </table>
</div> 
<div id="viewBlogModal"
     class="hidden fixed inset-0 bg-black/50 flex items-center justify-center z-50">

    <div class="bg-white w-full max-w-2xl rounded-lg p-6">
        <div class="flex justify-between mb-4">
            <h2 class="text-xl font-bold">Blog Details</h2>
            <button onclick="closeModals()">✖</button>
        </div>

        <img id="viewImage" class="w-full h-48 object-cover rounded mb-4">

        <h3 id="viewTitle" class="text-lg font-semibold mb-2"></h3>

        <p id="viewShortDesc" class="text-gray-600 mb-3"></p>

        <div id="viewContent" class="text-gray-800"></div>

        <div class="mt-4">
            <span id="viewStatus"
                  class="px-3 py-1 rounded-full text-sm"></span>
        </div>
    </div>
</div>
<div id="editBlogModal"
     class="hidden fixed inset-0 bg-black/50 flex items-center justify-center z-50">

    <div class="bg-white w-full max-w-xl rounded-lg p-6">

        <div class="flex justify-between mb-4">
            <h2 class="text-xl font-bold">Edit Blog</h2>
            <button onclick="closeModals()">✖</button>
        </div>

        <form id="editBlogForm" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <input type="hidden" id="editId">

            <div class="mb-3">
                <label class="text-sm">Title</label>
                <input id="editTitle" name="title"
                       class="w-full border p-2 rounded">
            </div>

            <div class="mb-3">
                <label class="text-sm">Short Description</label>
                <textarea id="editShortDesc" name="short_description"
                          class="w-full border p-2 rounded"></textarea>
            </div>

            <div class="mb-3">
                <label class="text-sm">Content</label>
                <textarea id="editContent" name="content"
                          class="w-full border p-2 rounded h-32"></textarea>
            </div>

            <div class="mb-3">
                <label class="text-sm">Status</label>
                <select id="editStatus" name="status"
                        class="w-full border p-2 rounded">
                    <option value="draft">Draft</option>
                    <option value="published">Published</option>
                </select>
            </div>

            <div class="mb-4">
                <label class="text-sm">Change Image</label>
                <input type="file" name="image">
            </div>

            <div class="text-right">
                <button class="bg-indigo-600 text-white px-4 py-2 rounded">
                    Update
                </button>
            </div>
        </form>
    </div>
</div>
<script>
function closeModals() {
    document.querySelectorAll('[id$="BlogModal"]').forEach(m => {
        m.classList.add('hidden')
    })
}

function openViewModal(blog) {
    document.getElementById('viewTitle').innerText = blog.title
    document.getElementById('viewShortDesc').innerText = blog.short_description ?? ''
    document.getElementById('viewContent').innerHTML = blog.content
    document.getElementById('viewImage').src = blog.image
        ? `/storage/${blog.image}`
        : ''

    const status = document.getElementById('viewStatus')
    status.innerText = blog.status
    status.className = blog.status === 'published'
        ? 'bg-green-100 text-green-700 px-3 py-1 rounded-full'
        : 'bg-yellow-100 text-yellow-700 px-3 py-1 rounded-full'

    document.getElementById('viewBlogModal').classList.remove('hidden')
}

function openEditModal(blog) {
    document.getElementById('editTitle').value = blog.title
    document.getElementById('editShortDesc').value = blog.short_description ?? ''
    document.getElementById('editContent').value = blog.content
    document.getElementById('editStatus').value = blog.status

    document.getElementById('editBlogForm').action = `/blogs/${blog.id}`

    document.getElementById('editBlogModal').classList.remove('hidden')
}
</script>


@endsection
