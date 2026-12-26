@props(['href', 'icon', 'active' => false])

<a href="{{ $href }}" wire:navigate @if ($active) aria-current="page" @endif {{ $attributes->class('nav-item') }}>
    <span class="material-symbols-outlined" aria-hidden="true">{{ $icon }}</span>
    {{ $slot }}
</a>
