@props([
    'variant' => 'primary',
    'type' => 'button',
])

@php
    $base = 'btn-hover inline-flex items-center justify-center rounded-[4px] px-4 py-2.5 text-sm font-semibold focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-teal disabled:cursor-not-allowed disabled:opacity-50';

    $variants = [
        'primary' => 'bg-teal text-white hover:bg-navy',
        'secondary' => 'border border-line bg-white text-navy hover:border-navy',
        'danger' => 'bg-red-700 text-white hover:bg-red-800',
    ];

    $classes = $base.' '.($variants[$variant] ?? $variants['primary']);
@endphp

<button type="{{ $type }}" {{ $attributes->merge(['class' => $classes]) }}>
    {{ $slot }}
</button>
