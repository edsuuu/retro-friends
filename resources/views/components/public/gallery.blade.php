@props(['site', 'editable' => false, 'variant' => 'mosaico'])

@if ($site->sectionHidden('gallery'))
    <x-public.section-restore :editable="$editable" section="gallery" label="Galeria" />
@else
    <section class="page-section" x-data="lightbox({{ Js::from($site->galleryUrls($variant === 'mosaico' ? 4 : 8)) }})">
        <div class="retro-container">
            <div class="mb-6 flex flex-wrap items-end justify-between gap-4 @3xl:mb-10">
                <div>
                    <x-public.editable-text tag="p" :site="$site" :editable="$editable" field="gallery.eyebrow" :default="$site->typeCopy('gallery_eyebrow', 'Galeria')" class="block font-semibold text-stamp" />
                    <x-public.editable-text tag="h2" :site="$site" :editable="$editable" field="gallery.title" :default="$site->typeCopy('gallery_title', 'Momentos')" class="block font-title text-title" />
                </div>

                <x-public.section-remove :editable="$editable" section="gallery" label="Remover galeria" />
            </div>

            <div @class([
                'grid gap-4 @2xl:grid-cols-12 @2xl:gap-6' => $variant === 'mosaico',
                'grid grid-cols-2 gap-3 @2xl:grid-cols-4 @2xl:gap-6' => $variant === 'grade',
            ])>
                @foreach ($site->galleryTiles($variant === 'mosaico' ? 4 : 8, $editable) as $index => $photo)
                    {{-- Mosaico em pares que alternam 8+4 / 4+8: fecha as 12 colunas em qualquer quantidade
                         de fotos. Sobrando uma no fim, ela ocupa a faixa inteira em vez de deixar buraco. --}}
                    <x-public.photo-tile :site="$site" :photo="$photo" :index="$index" :editable="$editable" @class([
                        'aspect-[4/3] @2xl:aspect-auto @2xl:h-80 @5xl:h-96' => $variant === 'mosaico',
                        ($loop->remaining === 0 && $loop->count % 2 === 1
                            ? '@2xl:col-span-12'
                            : (intdiv($loop->index, 2) % 2 === $loop->index % 2 ? '@2xl:col-span-8' : '@2xl:col-span-4')) => $variant === 'mosaico',
                        'aspect-square' => $variant === 'grade',
                    ]) />
                @endforeach
            </div>
        </div>

        {{-- Tela cheia só na página publicada, na prévia e na demonstração; no editor a foto se troca. --}}
        @unless ($editable)
            <x-public.lightbox :site="$site" />
        @endunless
    </section>
@endif
