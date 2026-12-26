@props([
    'id'         => null,
    'label'      => '',
    'type'       => 'text',
    'wire'       => null,
    'placeholder' => '',
    'required'   => false,
    'help_text'  => null,
    'error'      => null,
    'live'       => false,
    'value'      => null,
    'datepicker' => false,
])

<div @if($type === 'password') x-data="{ visible: false }" @endif>
    @if($label)
        <label for="{{ $id }}" class="field-label">
            {{ $label }}
            @if(! $required && ! $attributes->get('readonly') && ! $attributes->get('disabled'))
                <span class="font-normal text-ink-2">(opcional)</span>
            @endif
        </label>
    @endif

    <div class="relative">
        <input
            id="{{ $id }}"
            type="{{ $type }}"
            @if($type === 'password')
                x-bind:type="visible ? 'text' : 'password'"
            @endif
            @if ($wire) wire:model{{ $live ? '.live.debounce.400ms' : '' }}="{{ $wire }}" @endif
            @if($datepicker) x-datepicker @endif
            @if($required && !$datepicker) required @endif
            @if(filled($placeholder)) placeholder="{{ $placeholder }}" @endif
            value="{{ $value ?? (isset(${$wire}) ? ${$wire} : '') }}"
            @if ($attributes->get('readonly') || $attributes->get('disabled')) tabindex="-1" @endif
            aria-invalid="{{ filled($error) || $errors->has($wire ?? (string) $id) ? 'true' : 'false' }}"
            @if ($help_text) aria-describedby="{{ $id }}-help" @endif
            aria-errormessage="{{ $id }}-error"
            {{ $attributes->except('class') }}
            @class([
                'field-control',
                'pr-14' => $type === 'password',
                'field-locked' => $attributes->get('readonly') || $attributes->get('disabled'),
                $attributes->get('class', ''),
            ])
        >

        @if($type === 'password')
            <button
                type="button"
                class="absolute inset-y-0 right-0 flex w-12 items-center justify-center rounded-control text-ink-2 hover:text-ink"
                @click.prevent="visible = !visible"
                aria-label="Mostrar senha"
                :aria-pressed="visible"
            >
                <span class="material-symbols-outlined !text-[22px]" aria-hidden="true" x-text="visible ? 'visibility_off' : 'visibility'">visibility</span>
            </button>
        @endif
    </div>

    @if($help_text)
        <p id="{{ $id }}-help" class="field-help">{{ $help_text }}</p>
    @endif

    @if ($error)
        <p id="{{ $id }}-error" class="field-error" role="alert">{{ $error }}</p>
    @else
        @error($wire ?? $id)
            <p id="{{ $id }}-error" class="field-error" role="alert">{{ $message }}</p>
        @enderror
    @endif
</div>
