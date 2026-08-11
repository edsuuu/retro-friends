@props(['site', 'editable' => false, 'variant' => 'alternado'])

@if ($site->sectionHidden('timeline'))
    <x-public.section-restore :editable="$editable" section="timeline" label="Linha do tempo" />
@else
<section class="bg-surface py-section-gap">
    <div class="retro-container">
        <div class="mb-16 text-center">
            <x-public.editable-text tag="span" :site="$site" :editable="$editable" field="timeline.eyebrow" :default="$site->typeCopy('timeline_eyebrow', 'Linha do tempo')" class="block font-label-md text-label-md uppercase tracking-wider text-primary" />
            <x-public.editable-text tag="h2" :site="$site" :editable="$editable" field="timeline.title" :default="$site->typeCopy('timeline_title', 'Capítulos')" class="block font-headline-md text-headline-md text-on-surface" />

            <x-public.section-remove :editable="$editable" section="timeline" label="Remover linha do tempo" />
        </div>

        <div @class([
            'flex flex-col gap-16' => $variant !== 'lista',
            'mx-auto max-w-2xl divide-y divide-outline-variant/30' => $variant === 'lista',
        ])>
            @foreach ($site->timelineItems() as $index => $item)
                {{-- Ímpar: texto à direita, imagem à esquerda. Par: o contrário. --}}
                <div @class([
                    'grid items-center gap-gutter md:grid-cols-2' => $variant !== 'lista',
                    'flex gap-6 py-8' => $variant === 'lista',
                ]) wire:key="timeline-{{ $index }}">
                    <div @class([
                        'group/photo relative overflow-hidden rounded-xl bg-surface-container-highest',
                        'md:order-2' => $variant !== 'lista' && $loop->even,
                        'h-24 w-24 shrink-0 rounded-full' => $variant === 'lista',
                    ])>
                        <img
                            src="{{ $site->timelinePhotoUrl($index) }}"
                            alt="{{ $item['title'] }}"
                            style="object-position: {{ $site->sectionPhotoPosition('timeline', $index) }}"
                            @class(['w-full object-cover', 'h-72' => $variant !== 'lista', 'h-full' => $variant === 'lista'])
                        >

                        @if ($editable)
                            <div class="absolute inset-0 flex items-center justify-center bg-black/50 opacity-0 transition-opacity duration-200 group-hover/photo:opacity-100">
                                <button type="button" x-on:click="$dispatch('abrir-secao', { secao: 'timeline' })" wire:click="pickPhoto('timeline', {{ $index }})" class="inline-flex cursor-pointer items-center gap-2 rounded-full bg-white/15 px-4 py-2 font-label-md text-label-md text-white hover:bg-white/25" title="Escolher a foto deste capítulo">
                                    <span class="material-symbols-outlined">swap_horiz</span>
                                    Escolher imagem
                                </button>
                            </div>
                        @endif
                    </div>

                    <div @class([
                        'md:order-1 md:text-right' => $variant !== 'lista' && $loop->even,
                        'flex-1' => $variant === 'lista',
                    ])>
                        <x-public.editable-text
                            tag="div"
                            :site="$site"
                            :editable="$editable"
                            field="timeline.{{ $index }}.date"
                            :default="$item['date'] ?: ($site->main_date?->translatedFormat('d \d\e F \d\e Y') ?? 'Data especial')"
                            class="mb-2 block font-label-md text-label-md text-primary"
                        />
                        <x-public.editable-text tag="h3" :site="$site" :editable="$editable" field="timeline.{{ $index }}.title" :default="$item['title']" class="mb-4 block font-headline-sm text-headline-sm text-on-surface" />
                        <x-public.editable-text tag="p" :site="$site" :editable="$editable" field="timeline.{{ $index }}.body" :default="$item['body']" class="block font-body-md text-body-md text-on-surface-variant" />

                        @if ($editable)
                            <button
                                type="button"
                                wire:click="askConfirm('removeTimelineItem', '{{ $index }}', 'Remover este capítulo?', 'O texto e a foto ligada a ele saem da linha do tempo.')"
                                class="mt-4 inline-flex cursor-pointer items-center gap-1 font-caption text-caption text-error hover:underline"
                            >
                                <span class="material-symbols-outlined text-[18px]">delete</span>
                                Remover capítulo
                            </button>
                        @endif
                    </div>
                </div>
            @endforeach
        </div>

        @if ($editable && $site->canAddTimelineItem())
            <div class="mt-16 text-center">
                <button type="button" wire:click="addTimelineItem" class="retro-btn retro-btn-secondary cursor-pointer">
                    <span class="material-symbols-outlined">add</span>
                    Adicionar capítulo
                </button>
            </div>
        @endif
    </div>
</section>
@endif
