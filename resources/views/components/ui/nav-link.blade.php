@props(['href', 'icon', 'active' => false])

<a
    href="{{ $href }}"
    wire:navigate
    {{ $attributes->class([
        'flex cursor-pointer items-center gap-3 rounded-lg px-4 py-3 font-label-md text-label-md',
        'bg-primary-fixed/30 text-on-primary-fixed-variant dark:bg-primary/20 dark:text-white' => $active,
        'text-on-secondary-fixed-variant hover:bg-surface-container-highest' => ! $active,
    ]) }}
>
    <span class="material-symbols-outlined">{{ $icon }}</span>
    {{ $slot }}
</a>
