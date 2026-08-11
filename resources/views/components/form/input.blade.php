@props([
    'label'      => '',
    'type'       => 'text',
    'wire'       => null,
    'placeholder' => '',
    'required'   => false,
    'optional'   => false,
    'help_text'  => null,
    'error'      => null,
    'live'       => false,
    'value'      => null,
    'datepicker' => false,
])

<div @if($type === 'password') x-data="{ visible: false }" @endif>
    @if($label)
        <label for="{{ $attributes->get('id') }}" class="retro-label">
            {{ $label }}
            @if($required)
                <span class="text-error">*</span>
            @elseif($optional)
                <span class="text-on-surface-variant font-normal">(opcional)</span>
            @endif
        </label>
    @endif

    <div class="retro-field">
        <input
            id="{{ $attributes->get('id') }}"
            type="{{ $type }}"
            @if($type === 'password')
                x-bind:type="visible ? 'text' : 'password'"
            @endif
            @if ($wire) wire:model{{ $live ? '.live.debounce.400ms' : '' }}="{{ $wire }}" @endif
            @if($datepicker) x-datepicker @endif
            @if($required && !$datepicker) required @endif
            placeholder="{{ $placeholder }}"
            value="{{ $value ?? (isset(${$wire}) ? ${$wire} : '') }}"
            @if ($attributes->get('readonly') || $attributes->get('disabled')) tabindex="-1" @endif
            aria-invalid="{{ filled($error) || $errors->has($wire ?? (string) $attributes->get('id')) ? 'true' : 'false' }}"
            {{ $attributes->except(['id', 'required', 'optional', 'class']) }}
            @class([
                'retro-input',
                'pr-12' => $type === 'password',
                'retro-locked' => $attributes->get('readonly') || $attributes->get('disabled'),
                $attributes->get('class', ''),
            ])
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

    @if ($error)
        <p class="mt-2 text-sm text-error">{{ $error }}</p>
    @else
        @error($wire ?? $attributes->get('id'))
            <p class="mt-2 text-sm text-error">{{ $message }}</p>
        @enderror
    @endif
</div>
