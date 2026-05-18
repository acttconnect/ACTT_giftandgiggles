@extends('layouts.dashboard')

@section('content')

<div class="max-w-xl mx-auto bg-white p-6 rounded shadow">

    <h2 class="text-xl font-bold mb-4">Send Notification</h2>

  <form action="{{ route('admin.notifications.send') }}" method="POST">
    @csrf

    {{-- Title --}}
    <div class="mb-3">
        <label>Title</label>
        <input type="text" name="title" class="w-full border p-2">
        @error('title')
            <p class="text-red-500 text-sm">{{ $message }}</p>
        @enderror
    </div>

    {{-- Message --}}
    <div class="mb-3">
        <label>Message</label>
        <textarea name="message" class="w-full border p-2"></textarea>
        @error('message')
            <p class="text-red-500 text-sm">{{ $message }}</p>
        @enderror
    </div>

    {{-- Type --}}
    <div class="mb-3">
        <label>Type</label>
        <select name="type" class="w-full border p-2">
            <option value="order">Order</option>
            <option value="discount">Discount</option>
            <option value="promotion">Promotion</option>
            <option value="approval">Approval</option>
            <option value="general">General</option>
        </select>
    </div>

    {{-- Target --}}
    <div class="mb-3">
        <label>Send To</label>
        <select name="target_type" class="w-full border p-2">
            <option value="">select</option>
            <option value="user">Only Users</option>
            <option value="vendor">Only Vendors</option>
        </select>
    </div>

    <button class="bg-indigo-600 text-white px-4 py-2 rounded">
        Send Notification
    </button>
</form>
</div>

@endsection