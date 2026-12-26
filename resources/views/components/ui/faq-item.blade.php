@props(['question'])

<details {{ $attributes->class('accordion') }}>
    <summary>
        {{ $question }}
        <span class="material-symbols-outlined text-stamp" aria-hidden="true">expand_more</span>
    </summary>

    <div class="max-w-prose pb-5 text-ink-2">{{ $slot }}</div>
</details>
