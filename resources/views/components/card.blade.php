@props([
    'variant' => 'elevated', // elevated, action, interactive
    'href' => null,
])

@php
    $baseClasses = 'bg-surface rounded-md border border-outline-variant shadow-sm flex flex-col transition-all duration-150 ease-out';
    
    $variants = [
        'elevated' => 'overflow-hidden',
        'action' => 'p-gutter-lg justify-between gap-gutter-md',
        'interactive' => 'p-gutter-lg gap-gutter-sm hover:border-primary hover:-translate-y-0.5 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary',
    ];

    $classes = $baseClasses . ' ' . ($variants[$variant] ?? $variants['elevated']);
@endphp

@if($href || $variant === 'interactive')
    <a href="{{ $href ?? '#' }}" {{ $attributes->merge(['class' => $classes]) }}>
        {{ $slot }}
    </a>
@else
    <article {{ $attributes->merge(['class' => $classes]) }}>
        {{ $slot }}
    </article>
@endif
