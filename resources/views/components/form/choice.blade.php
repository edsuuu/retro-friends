@props([
    'label',
    'type' => 'checkbox',
    'description' => null,
])

{{-- name, value, checked, disabled e wire:model vão para o campo. --}}
<label class="choice">
    <input type="{{ $type }}" {{ $attributes }}>

    <span class="min-w-0">
        {{ $label }}

        @if ($description)
            <span class="mt-0.5 block text-small text-ink-2">{{ $description }}</span>
        @endif
    </span>
</label>
