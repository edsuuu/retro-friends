@props(['href', 'icon', 'active' => false])

<a href="{{ $href }}" wire:navigate @if ($active) aria-current="page" @endif {{ $attributes->class('nav-item') }}>
    <x-ui.icon :name="$icon" />
    {{ $slot }}
</a>
