@props([
    'variant' => 'status', // status, warning, numeric, dot
])

@php
    $variants = [
        'status' => 'px-3 py-1 bg-surface-container text-on-surface font-label text-xs font-medium rounded-full',
        'warning' => 'px-3 py-1 bg-accent-container text-on-accent-container font-label text-xs font-semibold rounded-full',
        'numeric' => 'min-w-6 h-6 px-2 bg-primary text-on-primary font-label text-xs font-semibold rounded-full inline-flex items-center justify-center tabular-nums',
        'dot' => 'w-2.5 h-2.5 bg-accent rounded-full inline-block',
    ];

    $classes = 'inline-flex items-center ' . ($variants[$variant] ?? $variants['status']);
@endphp

@if($variant === 'dot')
    <span role="status" {{ $attributes->merge(['class' => $classes]) }}></span>
@else
    <span role="status" {{ $attributes->merge(['class' => $classes]) }}>
        {{ $slot }}
    </span>
@endif
