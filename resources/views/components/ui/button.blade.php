@props([
    'variant' => 'primary',
    'type' => 'button',
    'href' => null,
    // Ação do Livewire que este botão dispara: enquanto ela roda, o botão trava e mostra a rodinha.
    'target' => null,
])

@if ($href)
    <a href="{{ $href }}" {{ $attributes->class([
        'retro-btn',
        'retro-btn-secondary' => $variant === 'secondary',
        'retro-btn-ghost' => $variant === 'ghost',
        'retro-btn-danger' => $variant === 'danger',
        'retro-btn-primary' => ! in_array($variant, ['secondary', 'ghost', 'danger'], true),
    ]) }} wire:navigate>
        {{ $slot }}
    </a>
@else
    <button
        type="{{ $type }}"
        @if ($target)
            wire:target="{{ $target }}"
            wire:loading.attr="disabled"
        @endif
        {{ $attributes->class([
            'retro-btn',
            'retro-btn-secondary' => $variant === 'secondary',
            'retro-btn-ghost' => $variant === 'ghost',
            'retro-btn-danger' => $variant === 'danger',
            'retro-btn-primary' => ! in_array($variant, ['secondary', 'ghost', 'danger'], true),
        ]) }}
    >
        @if ($target)
            <span wire:loading wire:target="{{ $target }}" class="h-4 w-4 animate-spin rounded-full border-2 border-current border-r-transparent"></span>
        @endif

        {{ $slot }}
    </button>
@endif
