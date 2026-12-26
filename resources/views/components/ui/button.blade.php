@props([
    'variant' => 'primary',
    'type' => 'button',
    'href' => null,
    // Ação do Livewire que este botão dispara: enquanto ela roda, o botão trava e mostra a rodinha.
    'target' => null,
    'loading' => false,
    // Botão só com ícone: o texto vai para o leitor de tela e para a dica do mouse.
    'icon' => null,
    'label' => null,
])

@if ($href)
    <a href="{{ $href }}" @if ($icon) aria-label="{{ $label }}" title="{{ $label }}" @endif {{ $attributes->class([
        'btn',
        'btn-icon' => $icon,
        'btn-secondary' => $variant === 'secondary',
        'btn-ghost' => $variant === 'ghost',
        'btn-danger' => $variant === 'danger',
        'btn-primary' => ! in_array($variant, ['secondary', 'ghost', 'danger'], true),
    ]) }} wire:navigate>
        @if ($icon)
            <span class="material-symbols-outlined" aria-hidden="true">{{ $icon }}</span>
        @endif

        {{ $slot }}
    </a>
@else
    <button
        type="{{ $type }}"
        @if ($icon) aria-label="{{ $label }}" title="{{ $label }}" @endif
        @if ($target)
            wire:target="{{ $target }}"
            wire:loading.attr="disabled"
        @endif
        @if ($loading) disabled aria-busy="true" @endif
        {{ $attributes->class([
            'btn',
            'btn-icon' => $icon,
            'btn-secondary' => $variant === 'secondary',
            'btn-ghost' => $variant === 'ghost',
            'btn-danger' => $variant === 'danger',
            'btn-primary' => ! in_array($variant, ['secondary', 'ghost', 'danger'], true),
        ]) }}
    >
        @if ($loading)
            <span class="spinner" aria-hidden="true"></span>
        @elseif ($target)
            <span wire:loading wire:target="{{ $target }}" class="spinner" aria-hidden="true"></span>
        @endif

        @if ($icon)
            <span class="material-symbols-outlined" aria-hidden="true">{{ $icon }}</span>
        @endif

        {{ $slot }}
    </button>
@endif
