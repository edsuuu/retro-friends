@props([
    'label' => 'Upload de arquivo',
    'description' => 'Máximo: 5MB',
    'wire' => null,
    'multiple' => false,
    'accept' => 'image/*',
    'loading_message' => 'Fazendo upload...',
    'help_text' => null,
    'error' => null,
])

<div>
    <label for="{{ $attributes->get('id') ?? 'file-upload' }}" class="eternize-label">
        {{ $label }}
        @if($attributes->get('optional'))
            <span class="text-on-surface-variant font-normal">(opcional)</span>
        @endif
    </label>

    @if($description)
        <p class="mb-3 text-sm text-on-surface-variant">{{ $description }}</p>
    @endif

    <input
        id="{{ $attributes->get('id') ?? 'file-upload' }}"
        @if($wire)
            wire:model="{{ $wire }}"
            @if($attributes->get('wire-change'))
                wire:change="{{ $attributes->get('wire-change') }}"
            @endif
        @endif
        type="file"
        accept="{{ $accept }}"
        @if($multiple) multiple @endif
        {{ $attributes->except(['id', 'optional', 'wire-change']) }}
        class="block w-full cursor-pointer rounded-lg border border-dashed border-outline-variant/50 bg-surface-container-lowest p-6 font-body-md text-body-md"
        @change="
            const files = Array.from($el.files);
            let invalid = false;
            files.forEach(file => {
                if (file.size > 5 * 1024 * 1024) {
                    alert('Arquivo muito grande: ' + file.name + ' (' + (file.size / (1024*1024)).toFixed(1) + 'MB). Máximo: 5MB');
                    invalid = true;
                }
            });
            if (invalid) $el.value = '';
        "
    >

    {{-- Progress Bar --}}
    @if($wire)
        <div
            wire:loading
            wire:target="{{ $wire }}"
            class="mt-3 space-y-2"
        >
            <div class="flex items-center justify-between text-sm text-on-surface-variant">
                <span>{{ $loading_message }}</span>
            </div>
            <div class="h-2 rounded-full bg-surface-container-low overflow-hidden">
                <div class="h-full bg-primary rounded-full transition-all duration-300" style="width: 100%"></div>
            </div>
        </div>
    @endif

    {{-- Help Text --}}
    @if($help_text)
        <p class="mt-2 text-sm text-on-surface-variant">{{ $help_text }}</p>
    @endif

    {{-- Error Message --}}
    @if($error)
        <p class="mt-2 text-sm text-error">{{ $error }}</p>
    @endif
</div>
