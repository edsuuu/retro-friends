@props(['question'])

<details {{ $attributes->merge(['class' => 'group border-b border-outline-variant/40 py-6']) }}>
    <summary class="flex cursor-pointer list-none items-center justify-between gap-4">
        <span class="font-headline-sm text-headline-sm text-on-surface group-open:text-primary">{{ $question }}</span>
        <span class="material-symbols-outlined text-primary group-open:rotate-180">expand_more</span>
    </summary>
    <div class="mt-4 font-body-md text-body-md text-on-surface-variant">
        {{ $slot }}
    </div>
</details>
