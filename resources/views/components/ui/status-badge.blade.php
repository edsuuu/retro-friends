@props(['status'])

<span data-tone="{{ $status->tone() }}" {{ $attributes->class('badge') }}>{{ $status->label() }}</span>
