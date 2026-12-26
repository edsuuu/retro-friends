@props(['site', 'editable' => false, 'variant' => 'linha'])

@if ($site->sectionHidden('counter'))
    <x-public.section-restore :editable="$editable" section="counter" label="Contador" />
@else
    <section @class(['page-section', 'bg-paper-2' => $variant === 'faixa'])>
        <div class="page-width">
            <div class="mb-6 flex flex-wrap items-end justify-between gap-4 @3xl:mb-10">
                <div>
                    <x-public.editable-text tag="p" :site="$site" :editable="$editable" field="counter.eyebrow" :default="$site->typeCopy('counter_eyebrow', 'Nossa jornada')" class="block font-semibold text-stamp" />
                    <h2 class="font-title text-title">
                        {{ $site->main_date ? 'Desde '.$site->main_date->translatedFormat('d \d\e F \d\e Y') : 'Tempo de história' }}
                    </h2>
                </div>

                <x-public.section-remove :editable="$editable" section="counter" label="Remover contador" />
            </div>

            <x-public.stats :items="$variant === 'faixa'
                ? [[$site->daysSinceMainDate(), 'dia|dias'], [$site->monthsSinceMainDate(), 'mês|meses'], $site->peopleCount() > 1 ? [$site->peopleCount(), 'pessoa|pessoas'] : null]
                : [[$site->daysSinceMainDate(), 'dia|dias'], [$site->daysSinceMainDate() * 24, 'hora|horas']]" />
        </div>
    </section>
@endif
