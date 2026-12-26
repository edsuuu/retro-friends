@props(['question'])

<details {{ $attributes->class('accordion') }}>
    <summary>
        {{ $question }}
        <x-ui.icon name="expand_more" class="text-stamp" />
    </summary>

    <div class="max-w-prose pb-5 text-ink-2">{{ $slot }}</div>
</details>
