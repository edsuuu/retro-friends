@props(['site', 'editable' => false, 'variant' => 'alternado'])

@if ($site->sectionHidden('timeline'))
    <x-public.section-restore :editable="$editable" section="timeline" label="Linha do tempo" />
@else
    <section class="page-section bg-paper-2">
        <div @class(['retro-container', '@5xl:grid @5xl:grid-cols-12 @5xl:gap-12' => $variant === 'lista'])>
            <div @class(['mb-8 @3xl:mb-12', '@5xl:col-span-4' => $variant === 'lista'])>
                <x-public.editable-text tag="p" :site="$site" :editable="$editable" field="timeline.eyebrow" :default="$site->typeCopy('timeline_eyebrow', 'Linha do tempo')" class="block font-semibold text-stamp" />
                <x-public.editable-text tag="h2" :site="$site" :editable="$editable" field="timeline.title" :default="$site->typeCopy('timeline_title', 'Capítulos')" class="mb-4 block font-title text-title" />

                <x-public.section-remove :editable="$editable" section="timeline" label="Remover linha do tempo" />
            </div>

            <ol @class(['space-y-12 @3xl:space-y-16' => $variant !== 'lista', 'divide-y border-y @5xl:col-span-8' => $variant === 'lista'])>
                @foreach ($site->timelineItems() as $index => $item)
                    <li wire:key="timeline-{{ $index }}" @class([
                        'grid items-center gap-6 @3xl:grid-cols-2 @3xl:gap-12 @5xl:gap-16' => $variant !== 'lista',
                        'grid grid-cols-[5.5rem_minmax(0,1fr)] items-start gap-4 py-6 @2xl:grid-cols-[11rem_minmax(0,1fr)] @2xl:gap-8 @2xl:py-8' => $variant === 'lista',
                    ])>
                        <div
                            @class(['photo-frame relative', '!p-1.5 @2xl:!p-2.5' => $variant === 'lista', '@3xl:order-2' => $variant !== 'lista' && $loop->even, 'photo-slot' => $editable])
                            style="--turn: {{ $loop->even ? 1.2 : -1.2 }}"
                        >
                            <img
                                src="{{ $site->timelinePhotoUrl($index) }}"
                                alt="{{ $item['title'] }}"
                                loading="lazy"
                                style="aspect-ratio: {{ $variant === 'lista' ? '1' : '4 / 3' }}; object-position: {{ $site->sectionPhotoPosition('timeline', $index) }}"
                            >

                            @if ($editable)
                                <button
                                    type="button"
                                    class="photo-action absolute right-3 bottom-3"
                                    x-on:click="$dispatch('abrir-secao', { secao: 'timeline' })"
                                    wire:click="pickPhoto('timeline', {{ $index }})"
                                    aria-label="Trocar a foto do capítulo {{ $index + 1 }}"
                                    title="Trocar a foto deste capítulo"
                                >
                                    <span class="material-symbols-outlined" aria-hidden="true">swap_horiz</span>
                                </button>
                            @endif
                        </div>

                        <div>
                            <x-public.editable-text
                                tag="p"
                                :site="$site"
                                :editable="$editable"
                                field="timeline.{{ $index }}.date"
                                :default="$item['date'] ?: ($site->main_date?->translatedFormat('d \d\e F \d\e Y') ?? 'Data especial')"
                                class="mb-2 block font-mono text-base font-medium text-stamp"
                            />
                            <x-public.editable-text tag="h3" :site="$site" :editable="$editable" field="timeline.{{ $index }}.title" :default="$item['title']" class="mb-2 block font-title text-subtitle" />
                            <x-public.editable-text tag="p" :site="$site" :editable="$editable" field="timeline.{{ $index }}.body" :default="$item['body']" class="block max-w-prose text-ink-2 @3xl:text-lg" />

                            @if ($editable)
                                <button
                                    type="button"
                                    class="mt-2 inline-flex min-h-tap items-center gap-1 font-medium text-danger underline underline-offset-4"
                                    wire:click="askConfirm('removeTimelineItem', '{{ $index }}', 'Remover este capítulo?', 'O texto e a foto ligada a ele saem da linha do tempo.')"
                                >
                                    <span class="material-symbols-outlined" aria-hidden="true">delete</span>
                                    Remover capítulo
                                </button>
                            @endif
                        </div>
                    </li>
                @endforeach
            </ol>

            @if ($editable && $site->canAddTimelineItem())
                <div @class(['mt-10', '@5xl:col-span-8 @5xl:col-start-5' => $variant === 'lista'])>
                    <x-ui.button variant="secondary" wire:click="addTimelineItem" target="addTimelineItem">
                        <span class="material-symbols-outlined" aria-hidden="true">add</span>
                        Adicionar capítulo
                    </x-ui.button>
                </div>
            @endif
        </div>
    </section>
@endif
