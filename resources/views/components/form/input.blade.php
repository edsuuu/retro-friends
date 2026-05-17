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

<div @if($type === 'password') x-data="{ visible: false }" @endif>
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

    <div class="relative">
        <input
            id="{{ $attributes->get('id') }}"
            type="{{ $type }}"
            @if($type === 'password')
                x-bind:type="visible ? 'text' : 'password'"
            @endif
            @if($wire) wire:model="{{ $wire }}" @endif
            @if($datepicker) x-datepicker @endif
            @if($required && !$datepicker) required @endif
            placeholder="{{ $placeholder }}"
            {{ $attributes->except(['id', 'required', 'optional', 'class']) }}
            class="eternize-input {{ $type === 'password' ? 'pr-12' : '' }} {{ $extraClass }}"
        >

        @if($type === 'password')
            <button
                type="button"
                class="absolute inset-y-0 right-0 flex items-center justify-center px-3 text-on-surface-variant transition hover:text-on-surface"
                @click.prevent="visible = !visible"
                :aria-label="visible ? 'Ocultar senha' : 'Mostrar senha'"
            >
                <span class="material-symbols-outlined text-[20px]" x-text="visible ? 'visibility_off' : 'visibility'"></span>
            </button>
        @endif
    </div>

    @if($help_text)
        <p class="mt-2 text-sm text-on-surface-variant">{{ $help_text }}</p>
    @endif

    @if($fieldError)
        <p class="mt-2 text-sm text-error">{{ $fieldError }}</p>
    @endif
</div>
