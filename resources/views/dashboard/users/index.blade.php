@extends('layouts.dashboard')

@section('title', 'Customers')

@section('content')

<div class="bg-white shadow rounded-lg ">

    <!-- Table Header -->
    <div class="overflow-x-auto">
    <div class="p-3 text-sm border-b ">
        <div class="flex gape-3  justify-space-around ">


      <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-4">
    <h2 class="text-lg font-semibold text-gray-800">Customers List</h2>
    
    <!-- <div class="flex items-center gap-0">
        <input type="text" id="commonTableSearch" placeholder="Search this table..." 
               class="border border-gray-300 rounded-lg px-4 py-2 text-sm w-64 focus:ring-1 focus:ring-indigo-500 outline-none transition-all">
       
    </div> -->
</div>
    </div>
    <table class="min-w-full divide-y divide-gray-200 overflow-x-auto" id="customertbl">
        <thead class="bg-gray-50">
        <tr>
                    <th class="px-6 py-3 text-xs font-semibold text-gray-500 uppercase">Name</th>
                    <th class="px-6 py-3 text-xs font-semibold text-gray-500 uppercase">Email</th>
                    <th class="px-6 py-3 text-xs font-semibold text-gray-500 uppercase">Location</th>
                    <th class="px-6 py-3 text-xs font-semibold text-gray-500 uppercase">Status</th>
                    <th class="px-6 py-3 text-center text-xs font-semibold text-gray-500 uppercase">Action</th>
                </tr>
        </thead>

         <tbody class="bg-white divide-y divide-gray-100">
                @forelse($users as $user)
                <tr class="hover:bg-gray-50">

                    <td class="p-3 text-sm font-medium text-gray-800">
                        {{ $user->name }}
                    </td>

                    <td class="p-3 text-sm text-gray-600">
                        {{ $user->email }}
                    </td>

                    <!-- LOCATION -->
                    <td class="p-3 text-sm text-gray-600 text-center">
                        @php
                        $location = collect([
                            $user->city,
                            $user->state,
                            $user->country
                        ])->filter()->implode(', ');
                    @endphp

                    {{ $location ?: '-' }}
                    </td>

                    <!-- STATUS -->
                    <td class="p-3 text-sm">
                        @if($user->status === 'active')
                            <span class="px-3 py-1 text-xs bg-green-100 text-green-700 rounded-full">Active</span>
                        @else
                            <span class="px-3 py-1 text-xs bg-red-100 text-red-700 rounded-full">Blocked</span>
                        @endif
                    </td>

                    <!-- ACTION -->
                    <td class="p-3 text-center text-sm">
                        <div class="flex justify-center gap-2 text-xs">

                            <!-- VIEW -->
                            <button
                                onclick="openUserModal(
                                    '{{ $user->name }}',
                                    '{{ $user->email }}',
                                    '{{ $user->status }}',
                                    '{{ $user->phone }}',
                                    '{{ $user->country }}',
                                    '{{ $user->state }}',
                                    '{{ $user->district }}',
                                    '{{ $user->city }}',
                                    '{{ $user->pincode }}',
                                    '{{ $user->address }}'
                                )"
                                class="px-2 py-1 bg-indigo-100 text-indigo-700 rounded">
                                View
                            </button>

                            @if($user->role !== 'admin')

                                @if($user->status === 'active')
                                    <a href="{{ route('users.block', $user) }}"
                                        class="px-2 py-1 bg-red-100 text-red-700 rounded">
                                        Block
                                    </a>
                                @else
                                    <a href="{{ route('users.unblock', $user) }}"
                                        class="px-2 py-1 bg-green-100 text-green-700 rounded">
                                        Unblock
                                    </a>
                                @endif

                                <form action="{{ route('users.destroy', $user) }}"
                                    method="POST"
                                    onsubmit="return confirm('Delete this user?')">
                                    @csrf
                                    @method('DELETE')
                                    <button class="px-2 py-1 bg-gray-100 text-gray-700 rounded">
                                        Delete
                                    </button>
                                </form>

                            @else
                                <span class="text-gray-400 italic">Locked</span>
                            @endif

                        </div>
                    </td>

                </tr>
                @empty
                <tr>
                    <td colspan="5" class="p-6 text-center text-gray-500">
                        No customers found.
                    </td>
                </tr>
                @endforelse
            </tbody>
    </table>
</div>


<!-- EDIT USER MODAL -->
<div id="editUserModal"
     class="hidden fixed inset-0 bg-black/50 flex items-center justify-center z-50">

    <div class="bg-white rounded-xl w-full max-w-md p-6">

        <h3 class="text-lg font-semibold mb-4 text-gray-800">
            Edit Customer
        </h3>

        <form method="POST" id="editUserForm">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label class="text-sm text-gray-600">Name</label>
                <input id="editUserName" name="name"
                       class="w-full border rounded-lg p-2 mt-1" required>
            </div>

            <div class="mb-3">
                <label class="text-sm text-gray-600">Email</label>
                <input id="editUserEmail" name="email" type="email"
                       class="w-full border rounded-lg p-2 mt-1" required>
            </div>

            

            <div class="flex justify-end gap-3">
                <button type="button"
                        onclick="closeEditUserModal()"
                        class="px-4 py-2 border rounded-lg">
                    Cancel
                </button>

                <button class="px-4 py-2 bg-indigo-600 text-white rounded-lg">
                    Update
                </button>
            </div>
        </form>
    </div>
</div>

<!-- USER VIEW MODAL -->

<div id="userViewModal"
     class="hidden fixed inset-0 bg-black/50 flex items-center justify-center z-50">

    <div class="bg-white rounded-xl w-full max-w-md p-6">

        <h3 class="text-lg font-semibold mb-4 text-gray-800">
            Customer Details
        </h3>

        <div class="space-y-3 text-sm text-gray-700">
            <p><strong>Name:</strong> <span id="modalUserName"></span></p>
            <p><strong>Email:</strong> <span id="modalUserEmail"></span></p>
            <p><strong>Phone:</strong> <span id="modalUserPhone"></span></p>

<p><strong>Location:</strong> 
    <span id="modalUserLocation"></span>
</p>

<p><strong>Address:</strong> 
    <span id="modalUserAddress"></span>
</p>

            <p><strong>Status:</strong>
                <span id="modalUserStatus"
                      class="px-2 py-1 rounded text-xs"></span>
            </p>
        </div>

        <div class="mt-6 text-right">
            <button onclick="closeUserModal()"
                    class="px-4 py-2 bg-gray-600 text-white rounded hover:bg-gray-700">
                Close
            </button>
        </div>
    </div>
    </div>
</div>




@endsection
