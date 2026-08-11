@props([
    'label'      => '',
    'wire'       => null,
    'placeholder' => '',
    'required'   => false,
    'optional'   => false,
    'rows'       => 5,
    'help_text'  => null,
    'error'      => null,
    'live'       => false,
    'value'      => null,
])

<div>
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
        <textarea
            id="{{ $attributes->get('id') }}"
            @if ($wire) wire:model{{ $live ? '.live.debounce.400ms' : '' }}="{{ $wire }}" @endif
            @if ($required) required @endif
            @if ($attributes->get('readonly') || $attributes->get('disabled')) tabindex="-1" @endif
            aria-invalid="{{ ($error ?? false) || $errors->has($wire ?? $attributes->get('id')) ? 'true' : 'false' }}"
            rows="{{ $rows }}"
            placeholder="{{ $placeholder }}"
            aria-invalid="{{ filled($error) || $errors->has($wire ?? (string) $attributes->get('id')) ? 'true' : 'false' }}"
            {{ $attributes->except(['id', 'required', 'optional', 'class']) }}
            @class([
                'retro-input resize-none',
                'retro-locked' => $attributes->get('readonly') || $attributes->get('disabled'),
                $attributes->get('class', ''),
            ])
>{{ $value ?? (isset(${$wire}) ? ${$wire} : '') }}</textarea>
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
