@props([
    'variant' => 'primary', // primary, accent, secondary, disabled, with-icon
    'type' => 'button',
    'href' => null,
    'icon' => null,
])

@php
    $baseClasses = 'inline-flex items-center justify-center gap-gutter-sm rounded-md font-label transition-all duration-150 ease-out focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2';
    
    $variants = [
        'primary' => 'px-gutter-lg py-3 bg-primary text-on-primary text-label-lg shadow-sm hover:opacity-90 focus-visible:outline-primary',
        'accent' => 'px-gutter-lg py-3.5 bg-accent text-on-accent text-label-lg shadow-sm hover:opacity-95 focus-visible:outline-accent font-semibold',
        'secondary' => 'px-gutter-lg py-3 bg-surface text-primary border border-outline-variant text-label-lg hover:bg-surface-container-low focus-visible:outline-primary',
        'disabled' => 'px-gutter-lg py-3 bg-surface-container-high text-on-surface-variant text-label-lg opacity-60 cursor-not-allowed',
        'with-icon' => 'px-gutter-lg py-2.5 bg-primary text-on-primary text-label-lg hover:opacity-90 focus-visible:outline-primary',
    ];

    $classes = $baseClasses . ' ' . ($variants[$variant] ?? $variants['primary']);
@endphp

@if($href && $variant !== 'disabled')
    <a href="{{ $href }}" {{ $attributes->merge(['class' => $classes]) }}>
        @if($icon)
            <span class="material-symbols-outlined text-current" aria-hidden="true">{{ $icon }}</span>
        @endif
        <span>{{ $slot }}</span>
    </a>
@else
    <button type="{{ $type }}" {{ $variant === 'disabled' ? 'disabled' : '' }} {{ $attributes->merge(['class' => $classes]) }}>
        @if($icon)
            <span class="material-symbols-outlined text-current" aria-hidden="true">{{ $icon }}</span>
        @endif
        <span>{{ $slot }}</span>
    </button>
@endif
