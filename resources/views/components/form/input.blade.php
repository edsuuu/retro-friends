@props([
    'label'      => '',
    'type'       => 'text',
    'wire'       => null,
    'placeholder' => '',
    'required'   => false,
    'optional'   => false,
    'help_text'  => null,
    'error'      => null,
    'datepicker' => false,
])

@php
    $fieldName  = $wire ?? $attributes->get('id');
    $fieldError = $error ?? ($errors->has($fieldName) ? $errors->first($fieldName) : null);
    $extraClass = $attributes->get('class', '');
@endphp

<div>
    @if($label)
        <label for="{{ $attributes->get('id') }}" class="eternize-label">
            {{ $label }}
            @if($required)
                <span class="text-error">*</span>
            @elseif($optional)
                <span class="text-on-surface-variant font-normal">(opcional)</span>
            @endif
        </label>
    @endif

    <input
        id="{{ $attributes->get('id') }}"
        type="{{ $type }}"
        @if($wire) wire:model="{{ $wire }}" @endif
        @if($datepicker) x-datepicker @endif
        @if($required && !$datepicker) required @endif
        placeholder="{{ $placeholder }}"
        {{ $attributes->except(['id', 'required', 'optional', 'class']) }}
        class="eternize-input {{ $extraClass }}"
    >

    @if($help_text)
        <p class="mt-2 text-sm text-on-surface-variant">{{ $help_text }}</p>
    @endif

    @if($fieldError)
        <p class="mt-2 text-sm text-error">{{ $fieldError }}</p>
    @endif
</div>
