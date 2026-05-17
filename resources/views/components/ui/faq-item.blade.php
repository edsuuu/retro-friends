@props(['question'])

<div {{ $attributes->merge(['class' => 'border-b border-outline-variant/40 py-6']) }} x-data="{ open: false }">
    <button
        type="button"
        @click="open = !open"
        class="flex w-full cursor-pointer items-center justify-between gap-4 text-left"
    >
        <span
            class="font-headline-sm text-headline-sm transition-colors duration-300"
            :class="open ? 'text-primary' : 'text-on-surface'"
        >{{ $question }}</span>
        <span
            class="material-symbols-outlined text-primary transition-transform duration-300"
            :class="open ? 'rotate-180' : ''"
        >expand_more</span>
    </button>

    <div x-show="open" x-collapse class="overflow-hidden">
        <div class="mt-4 font-body-md text-body-md text-on-surface-variant">
            {{ $slot }}
        </div>
    </div>
</div>
