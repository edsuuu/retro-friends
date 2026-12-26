@props(['tone' => 'neutral'])

<div data-tone="{{ $tone }}" role="{{ $tone === 'danger' ? 'alert' : 'status' }}" {{ $attributes->class('notice') }}>
    <span class="material-symbols-outlined" aria-hidden="true">{{ ['success' => 'check_circle', 'warning' => 'warning', 'danger' => 'error'][$tone] ?? 'info' }}</span>

    <div class="min-w-0 flex-1">{{ $slot }}</div>
</div>
