@props(['tone' => 'neutral'])

<div data-tone="{{ $tone }}" role="{{ $tone === 'danger' ? 'alert' : 'status' }}" {{ $attributes->class('notice') }}>
    <x-ui.icon :name="['success' => 'check_circle', 'warning' => 'warning', 'danger' => 'error'][$tone] ?? 'info'" />

    <div class="min-w-0 flex-1">{{ $slot }}</div>
</div>
