@props([
    'variant' => 'primary',
    'type' => 'button',
    'href' => null,
])

@php
    $classes = match ($variant) {
        'secondary' => 'border border-outline text-on-surface hover:bg-surface-container-high',
        'ghost' => 'text-primary hover:bg-primary-container/20',
        'danger' => 'bg-error text-on-primary hover:opacity-90',
        default => 'bg-primary-container text-on-primary-container hover:bg-primary hover:text-on-primary shadow-sm',
    };

    $base = 'inline-flex items-center justify-center gap-2 rounded-lg px-6 py-3 font-label-md text-label-md transition-all duration-300 disabled:cursor-not-allowed disabled:opacity-60 '.$classes;
@endphp

@if($href)
    <a href="{{ $href }}" {{ $attributes->merge(['class' => $base]) }} wire:navigate>
        {{ $slot }}
    </a>
@else
    <button type="{{ $type }}" {{ $attributes->merge(['class' => $base]) }}>
        {{ $slot }}
    </button>
@endif
