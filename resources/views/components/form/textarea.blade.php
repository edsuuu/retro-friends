@props([
    'id'         => null,
    'label'      => '',
    'wire'       => null,
    'placeholder' => '',
    'required'   => false,
    'rows'       => 5,
    'help_text'  => null,
    'error'      => null,
    'live'       => false,
    'value'      => null,
])

<div>
    @if($label)
        <label for="{{ $id }}" class="field-label">
            {{ $label }}
            @if(! $required && ! $attributes->get('readonly') && ! $attributes->get('disabled'))
                <span class="font-normal text-ink-2">(opcional)</span>
            @endif
        </label>
    @endif

    <textarea
        id="{{ $id }}"
        @if ($wire) wire:model{{ $live ? '.live.debounce.400ms' : '' }}="{{ $wire }}" @endif
        @if ($required) required @endif
        @if ($attributes->get('readonly') || $attributes->get('disabled')) tabindex="-1" @endif
        rows="{{ $rows }}"
        @if(filled($placeholder)) placeholder="{{ $placeholder }}" @endif
        aria-invalid="{{ filled($error) || $errors->has($wire ?? (string) $id) ? 'true' : 'false' }}"
        @if ($help_text) aria-describedby="{{ $id }}-help" @endif
        aria-errormessage="{{ $id }}-error"
        {{ $attributes->except('class') }}
        @class([
            'field-control resize-y',
            'field-locked' => $attributes->get('readonly') || $attributes->get('disabled'),
            $attributes->get('class', ''),
        ])
>{{ $value ?? (isset(${$wire}) ? ${$wire} : '') }}</textarea>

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
