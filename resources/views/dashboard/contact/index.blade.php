@extends('layouts.dashboard')
@section('title', 'Inbox')

@section('content')

<div class="mb-4 flex gap-2">
    <a href="{{ route('contact') }}" class="px-4 py-2 bg-gray-200 rounded">
        All
    </a>

    <a href="{{ route('contact', ['filter' => 'unread']) }}"
       class="px-4 py-2 bg-indigo-500 text-white rounded">
        Unread ({{ $stats['unread'] }})
    </a>
</div>

{{-- MESSAGE LIST --}}
<div class="space-y-2">
    @foreach($messages as $msg)
        <div class="border p-4 rounded {{ $msg->is_read ? 'bg-white' : 'bg-blue-50' }}">
            <div class="flex justify-between items-center">
                <div>
                    <h4 class="font-bold">{{ $msg->name }}</h4>
                    <p class="text-sm text-gray-600">{{ $msg->subject }}</p>
                </div>

                <button
                    onclick='showDetails(@json($msg))'
                    class="bg-indigo-600 text-white px-3 py-1 rounded text-sm">
                    View & Action
                </button>
            </div>
        </div>
    @endforeach
</div>

{{-- MODAL --}}
<div id="simpleModal"
     class="hidden fixed inset-0 bg-black/60 flex items-center justify-center z-50">

    <div class="bg-white p-6 rounded-lg w-full max-w-md">
        <h2 id="m-subject" class="text-xl font-bold mb-2"></h2>

        <p class="font-semibold">
            From: <span id="m-name"></span>
        </p>

        <p id="m-email" class="text-sm text-gray-500 mb-2"></p>

        <p id="m-text"
           class="my-4 text-gray-700 bg-gray-100 p-3 rounded text-sm">
        </p>

        <div class="flex flex-col gap-2">
            <a id="m-reply"
               href="#"
               class="w-full bg-blue-600 text-white text-center py-2 rounded font-bold">
                Reply via Email
            </a>

            

            <form id="readForm" method="POST" action="">
    @csrf
    @method('PUT')
    <button type="submit"
            class="bg-green-600 text-white px-3 py-1 rounded text-sm">
        Mark as Read
    </button>
</form>

            <button onclick="closeModal()"
                    class="w-full text-gray-500 py-1">
                Close
            </button>
        </div>
    </div>
</div>

{{-- JS --}}
<script>
    function showDetails(msg) {
        // Fill modal content
        document.getElementById('m-subject').innerText = msg.subject;
        document.getElementById('m-name').innerText = msg.name;
        document.getElementById('m-email').innerText = msg.email;
        document.getElementById('m-text').innerText = msg.message;

        // Reply mail link
        document.getElementById('m-reply').href =
            `mailto:${msg.email}?subject=Re: ${msg.subject}`;

        // Mark as read form action
        document.getElementById('readForm').action =
            `/dashboard/contact/${msg.id}/read`;

             // ✅ Set button text & disable if already read
    const readBtn = document.querySelector('#readForm button');
    if(msg.is_read){
        readBtn.innerText = 'Readed';
        readBtn.disabled = true;
    } else {
        readBtn.innerText = 'Mark as Read';
        readBtn.disabled = false;
    }

        // Show modal
        document.getElementById('simpleModal').classList.remove('hidden');
    }

    function closeModal() {
        document.getElementById('simpleModal').classList.add('hidden');
    }
</script>

@endsection
