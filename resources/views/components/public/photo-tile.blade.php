{{-- Uma posição da galeria: foto que abre em tela cheia, foto com os botões do editor ou vaga livre. --}}
@props(['site', 'photo', 'index', 'editable' => false])

<div {{ $attributes->class(['photo-tile', 'photo-slot' => $editable]) }}>
    @if ($photo['url'] === '')
        <button type="button" class="photo-empty" x-on:click="$dispatch('abrir-secao', { secao: 'galeria' })" wire:click="pickPhoto('gallery', {{ $photo['slot'] }})">
            <span class="material-symbols-outlined !text-3xl" aria-hidden="true">add</span>
            Adicionar foto
        </button>
    @elseif ($editable)
        <img src="{{ $photo['url'] }}" alt="{{ $photo['caption'] }}" style="object-position: {{ $site->sectionPhotoPosition('gallery', $photo['slot']) }}">

        <div class="absolute inset-x-4 bottom-4 flex flex-wrap justify-end gap-2">
            <button type="button" class="photo-action" x-on:click="$dispatch('abrir-secao', { secao: 'galeria' })" wire:click="pickPhoto('gallery', {{ $photo['slot'] }})">
                <span class="material-symbols-outlined" aria-hidden="true">swap_horiz</span>
                Trocar
            </button>

            {{-- Tira só desta posição: a foto continua no acervo para usar em outro lugar. --}}
            <button type="button" class="photo-action" wire:click="clearSlot('gallery', {{ $photo['slot'] }})" aria-label="Tirar a foto desta posição" title="Tirar a foto desta posição">
                <span class="material-symbols-outlined" aria-hidden="true">close</span>
            </button>
        </div>
    @else
        <button type="button" class="block size-full cursor-zoom-in" x-on:click="show({{ $index }})" aria-label="Ampliar foto {{ $index + 1 }}: {{ $photo['caption'] }}">
            <img src="{{ $photo['url'] }}" alt="" loading="lazy" style="object-position: {{ $site->sectionPhotoPosition('gallery', $photo['slot']) }}">
        </button>
    @endif
</div>
