{{-- Janela nativa: o navegador prende o foco, fecha no Esc e devolve o foco a quem abriu.
     Abre com document.getElementById(id).showModal() ou, com "wire", enquanto a propriedade do
     Livewire de mesmo nome estiver preenchida. --}}
@props(['id', 'title', 'wire' => null])

<dialog
    id="{{ $id }}"
    aria-labelledby="{{ $id }}-title"
    onclick="if (event.target === this) this.close()"
    {{-- O atributo "open" é do navegador: sem isto o Livewire o tira a cada resposta. --}}
    wire:ignore.self
    @if ($wire)
        x-data
        x-effect="$wire.{{ $wire }} ? ($el.open || $el.showModal()) : $el.close()"
        x-on:close="if ($wire.{{ $wire }}) $wire.set('{{ $wire }}', typeof $wire.{{ $wire }} === 'boolean' ? false : null)"
    @endif
    {{ $attributes->class('modal') }}
>
    {{-- O recuo fica aqui dentro: clique no dialog em si é clique no fundo escuro. --}}
    <div class="p-5 sm:p-8">
        <div class="mb-3 flex items-start justify-between gap-4">
            <h2 id="{{ $id }}-title" class="pt-2 font-title text-subtitle">{{ $title }}</h2>

            <x-ui.button variant="secondary" icon="close" label="Fechar" onclick="this.closest('dialog').close()" />
        </div>

        {{ $slot }}

        @isset($actions)
            <div class="mt-6 flex flex-col-reverse gap-3 sm:flex-row sm:justify-end">
                {{ $actions }}
            </div>
        @endisset
    </div>
</dialog>
