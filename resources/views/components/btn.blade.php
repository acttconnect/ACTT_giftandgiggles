@props(['type' => 'primary'])

@php
    $classes = [
        'primary' => 'bg-blue-400 hover:bg-purple-700 text-white shadow-orange-200',
        'secondary' => 'bg-secondary hover:bg-purple-900 text-white shadow-purple-200',
        'outline' => 'border-2 border-primary text-primary hover:bg-primary hover:text-white',
    ][$type] ?? 'bg-primary text-white';
@endphp

<button {{ $attributes->merge(['class' => "px-8 py-3 rounded-full font-bold transition-all active:scale-95 shadow-lg $classes"]) }}>
    {{ $slot }}
</button>