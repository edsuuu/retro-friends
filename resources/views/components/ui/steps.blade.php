{{-- $steps: lista de ['label' => ..., 'href' => ...]. $current começa em 1. Com "action", o clique
     chama esse método do Livewire com $step['key'], para gravar a tela antes de sair dela. --}}
@props(['steps', 'current' => 1, 'label' => 'Etapas', 'action' => null])

<nav aria-label="{{ $label }}" {{ $attributes }}>
    <ol class="steps">
        @foreach ($steps as $step)
            <li>
                <a
                    href="{{ $step['href'] }}"
                    class="step"
                    data-state="{{ $loop->iteration === $current ? 'current' : ($loop->iteration < $current ? 'done' : 'next') }}"
                    @if ($loop->iteration === $current) aria-current="step" @endif
                    @if ($action) wire:click.prevent="{{ $action }}('{{ $step['key'] }}')" @else wire:navigate @endif
                >
                    <span class="step-number">{{ $loop->iteration }}</span>
                    {{-- Em tela estreita só cabe o nome da etapa atual; o leitor de tela recebe todos. --}}
                    <span @class(['max-sm:sr-only' => $loop->iteration !== $current])>{{ $step['label'] }}</span>
                </a>
            </li>
        @endforeach
    </ol>
</nav>
