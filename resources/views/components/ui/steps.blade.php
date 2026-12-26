{{-- $steps: lista de ['label' => ..., 'href' => ...]. $current começa em 1. --}}
@props(['steps', 'current' => 1, 'label' => 'Etapas'])

<nav aria-label="{{ $label }}" {{ $attributes }}>
    <ol class="steps" style="--steps: {{ count($steps) }}">
        @foreach ($steps as $step)
            <li>
                <a
                    href="{{ $step['href'] }}"
                    class="step"
                    data-state="{{ $loop->iteration === $current ? 'current' : ($loop->iteration < $current ? 'done' : 'next') }}"
                    @if ($loop->iteration === $current) aria-current="step" @endif
                    wire:navigate
                >
                    <span class="step-number">{{ $loop->iteration }}</span>
                    {{-- No celular só cabe o nome da etapa atual; o leitor de tela recebe todos. --}}
                    <span @class(['max-lg:sr-only' => $loop->iteration !== $current])>{{ $step['label'] }}</span>
                </a>
            </li>
        @endforeach
    </ol>
</nav>
