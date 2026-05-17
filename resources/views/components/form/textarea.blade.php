@props([
    'label'      => '',
    'wire'       => null,
    'placeholder' => '',
    'required'   => false,
    'optional'   => false,
    'rows'       => 5,
    'help_text'  => null,
    'error'      => null,
])

@php
    $fieldName  = $wire ?? $attributes->get('id');
    $fieldError = $error ?? ($errors->has($fieldName) ? $errors->first($fieldName) : null);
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

    <textarea
        id="{{ $attributes->get('id') }}"
        @if($wire) wire:model="{{ $wire }}" @endif
        @if($required) required @endif
        rows="{{ $rows }}"
        placeholder="{{ $placeholder }}"
        {{ $attributes->except(['id', 'required', 'optional']) }}
        class="eternize-input resize-none {{ $attributes->get('class', '') }}"
    ></textarea>

    @if($help_text)
        <p class="mt-2 text-sm text-on-surface-variant">{{ $help_text }}</p>
    @endif

    @if($fieldError)
        <p class="mt-2 text-sm text-error">{{ $fieldError }}</p>
    @endif
</div>
