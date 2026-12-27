@props([
    'title',
    'subtitle' => null,
    'centered' => false,
    'actionHref' => null,
    'actionText' => null,
])

<div class="flex flex-col md:flex-row md:items-end justify-between gap-4 mb-8 {{ $centered ? 'text-center md:text-center items-center md:items-center' : '' }}">
    <div class="flex flex-col gap-1">
        <h2 class="font-headline text-headline-lg-mobile md:text-headline-lg font-bold text-on-surface text-balance">
            {{ $title }}
        </h2>
        @if($subtitle)
            <p class="font-body text-body-md text-on-surface-variant max-w-2xl">
                {{ $subtitle }}
            </p>
        @endif
    </div>

    @if($actionHref && $actionText)
        <div class="shrink-0">
            <x-button variant="secondary" :href="$actionHref">
                {{ $actionText }}
            </x-button>
        </div>
    @endif
</div>
