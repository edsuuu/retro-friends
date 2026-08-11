@props(['site', 'editable' => false, 'variant' => 'mosaico'])

@if ($site->sectionHidden('gallery'))
    <x-public.section-restore :editable="$editable" section="gallery" label="Galeria" />
@else
<section class="retro-container py-section-gap" x-data="lightbox({{ Js::from($site->galleryUrls($site->gallerySlots($variant === 'mosaico' ? 4 : 8))) }})">
    <div class="mb-12 flex flex-col justify-between gap-base md:flex-row md:items-end">
        <div>
            <x-public.editable-text tag="span" :site="$site" :editable="$editable" field="gallery.eyebrow" :default="$site->typeCopy('gallery_eyebrow', 'Galeria')" class="block font-label-md text-label-md uppercase tracking-wider text-primary" />
            <x-public.editable-text tag="h2" :site="$site" :editable="$editable" field="gallery.title" :default="$site->typeCopy('gallery_title', 'Momentos')" class="block font-headline-md text-headline-md text-on-surface" />
        </div>

        <x-public.section-remove :editable="$editable" section="gallery" label="Remover galeria" />
    </div>

    <div @class([
        'grid auto-rows-[280px] grid-cols-1 gap-gutter md:grid-cols-12' => $variant === 'mosaico',
        'grid grid-cols-2 gap-3 md:grid-cols-4' => $variant === 'grade',
    ])>
        @foreach ($site->galleryTiles($variant === 'mosaico' ? 4 : 8, $editable) as $index => $photo)
            {{-- Mosaico em pares que alternam 8+4 / 4+8: fecha as 12 colunas em qualquer
                 quantidade de fotos. Sobrando uma no fim, ela ocupa a faixa inteira em vez
                 de deixar buraco. Com 4 posições o desenho é o mesmo de sempre: 8, 4, 4, 8. --}}
            <div @class([
                'group/photo relative overflow-hidden rounded-xl bg-surface-container-highest',
                ($loop->remaining === 0 && $loop->count % 2 === 1
                    ? 'md:col-span-12'
                    : (intdiv($loop->index, 2) % 2 === $loop->index % 2 ? 'md:col-span-8' : 'md:col-span-4')) => $variant === 'mosaico',
                'aspect-square' => $variant === 'grade',
            ])>
                @if ($photo['url'] === '')
                    {{-- Vaga livre: só o botão de adicionar, nada de puxar outra foto para cá. --}}
                    <button
                        type="button"
                        x-on:click="$dispatch('abrir-secao', { secao: 'galeria' })"
                        wire:click="pickPhoto('gallery', {{ $photo['slot'] }})"
                        class="flex h-full w-full cursor-pointer flex-col items-center justify-center gap-2 rounded-xl border-2 border-dashed border-outline-variant/60 text-on-surface-variant transition-colors hover:border-primary hover:text-primary"
                        title="Adicionar foto nesta posição"
                    >
                        <span class="material-symbols-outlined text-4xl">add</span>
                        <span class="font-label-md text-label-md">Adicionar foto</span>
                    </button>
                @else
                    <img
                        src="{{ $photo['url'] }}"
                        alt="{{ $photo['caption'] }}"
                        class="h-full w-full cursor-pointer object-cover transition-transform duration-700 hover:scale-105"
                        style="object-position: {{ $site->sectionPhotoPosition('gallery', $photo['slot']) }}"
                        @unless ($editable) x-on:click="show({{ $index }})" @endunless
                    >

                    @if ($editable)
                        <div class="absolute inset-0 flex items-center justify-center gap-3 bg-black/50 opacity-0 transition-opacity duration-200 group-hover/photo:opacity-100">
                            <button type="button" x-on:click="$dispatch('abrir-secao', { secao: 'galeria' })" wire:click="pickPhoto('gallery', {{ $photo['slot'] }})" class="inline-flex cursor-pointer items-center gap-2 rounded-full bg-white/15 px-4 py-2 font-label-md text-label-md text-white hover:bg-white/25" title="Escolher a foto desta posição">
                                <span class="material-symbols-outlined">swap_horiz</span>
                                Trocar
                            </button>

                            {{-- Tira só desta posição: a foto continua no acervo para usar em outro lugar. --}}
                            <button
                                type="button"
                                wire:click="clearSlot('gallery', {{ $photo['slot'] }})"
                                class="inline-flex h-10 w-10 cursor-pointer items-center justify-center rounded-full bg-white/15 text-white hover:bg-error hover:text-on-error"
                                title="Tirar a foto desta posição"
                            >
                                <span class="material-symbols-outlined">close</span>
                            </button>
                        </div>
                    @endif
                @endif
            </div>
        @endforeach
    </div>

    {{-- Navegação em tela cheia: só na página publicada e na prévia, nunca no modo de edição. --}}
    @unless ($editable)
        <div
            x-cloak
            x-show="open"
            x-on:keydown.escape.window="close()"
            x-on:keydown.arrow-right.window="go(1)"
            x-on:keydown.arrow-left.window="go(-1)"
            class="fixed inset-0 z-[60] flex items-center justify-center"
        >
            <div x-ref="backdrop" x-on:click="close()" class="absolute inset-0 bg-black/90"></div>

            <button type="button" x-on:click="close()" class="absolute right-6 top-6 z-10 inline-flex h-11 w-11 cursor-pointer items-center justify-center rounded-full bg-white/10 text-white hover:bg-white/20" aria-label="Fechar">
                <span class="material-symbols-outlined">close</span>
            </button>

            <button type="button" x-on:click="go(-1)" class="absolute left-4 z-10 inline-flex h-12 w-12 cursor-pointer items-center justify-center rounded-full bg-white/10 text-white hover:bg-white/20 md:left-10" aria-label="Anterior">
                <span class="material-symbols-outlined">chevron_left</span>
            </button>

            <button type="button" x-on:click="go(1)" class="absolute right-4 z-10 inline-flex h-12 w-12 cursor-pointer items-center justify-center rounded-full bg-white/10 text-white hover:bg-white/20 md:right-10" aria-label="Próxima">
                <span class="material-symbols-outlined">chevron_right</span>
            </button>

            <figure x-ref="figure" class="relative z-[1] max-h-[85vh] w-full max-w-4xl px-margin-mobile">
                <img x-bind:src="current" alt="" class="max-h-[75vh] w-full rounded-xl object-contain">
                <figcaption class="mt-4 text-center font-caption text-caption text-white/70">
                    <span x-text="index + 1"></span> / <span x-text="images.length"></span>
                </figcaption>
            </figure>
        </div>
    @endunless
</section>
@endif
