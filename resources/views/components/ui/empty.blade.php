@props(['title', 'icon' => 'photo_library'])

<div {{ $attributes->class('card flex flex-col items-center border-dashed text-center shadow-none') }}>
    <span class="material-symbols-outlined mb-3 !text-5xl text-stamp" aria-hidden="true">{{ $icon }}</span>
    <h2 class="font-title text-subtitle text-ink">{{ $title }}</h2>
    <div class="mt-2 max-w-prose text-ink-2">{{ $slot }}</div>

    @isset($action)
        <div class="mt-6">{{ $action }}</div>
    @endisset
</div>
