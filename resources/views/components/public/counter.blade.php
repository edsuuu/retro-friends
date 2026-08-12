@props(['site', 'editable' => false, 'variant' => 'cartoes'])

@if ($site->sectionHidden('counter'))
    <x-public.section-restore :editable="$editable" section="counter" label="Contador" />
@else
<section @class([
    'retro-container py-section-gap',
    'text-center' => $variant !== 'faixa',
    'bg-primary-container/30' => $variant === 'faixa',
])>
    <x-public.editable-text tag="span" :site="$site" :editable="$editable" field="counter.eyebrow" :default="$site->typeCopy('counter_eyebrow', 'Nossa jornada')" class="mb-4 block font-label-md text-label-md uppercase tracking-wider text-primary" />

            <x-public.section-remove :editable="$editable" section="counter" label="Remover contador" />

    <h2 @class(['mb-8 font-headline-md text-headline-md text-on-surface', 'sr-only' => $variant === 'faixa'])>
        {{ $site->main_date ? 'Desde '.$site->main_date->translatedFormat('d \d\e F \d\e Y') : 'Tempo de história' }}
    </h2>

    @if ($variant === 'linha')
        <div class="flex flex-wrap items-baseline justify-center gap-x-6 gap-y-2 font-display-lg text-display-lg-mobile text-primary md:text-display-lg">
            <span>{{ number_format($site->daysSinceMainDate(), 0, ',', '.') }}</span>
            <span class="font-label-md text-label-md uppercase text-on-surface-variant">dias</span>
            <span class="text-outline-variant">·</span>
            <span>{{ number_format($site->daysSinceMainDate() * 24, 0, ',', '.') }}</span>
            <span class="font-label-md text-label-md uppercase text-on-surface-variant">horas</span>
        </div>
    @elseif ($variant === 'faixa')
        <div class="grid gap-px overflow-hidden rounded-xl bg-outline-variant/30 sm:grid-cols-3">
            <div class="bg-background p-8 text-center">
                <div class="font-display-lg text-headline-md text-primary">{{ number_format($site->daysSinceMainDate(), 0, ',', '.') }}</div>
                <div class="font-label-md text-label-md uppercase text-on-surface-variant">dias</div>
            </div>
            <div class="bg-background p-8 text-center">
                <div class="font-display-lg text-headline-md text-primary">{{ $site->monthsSinceMainDate() }}</div>
                <div class="font-label-md text-label-md uppercase text-on-surface-variant">meses</div>
            </div>
            <div class="bg-background p-8 text-center">
                <div class="font-display-lg text-headline-md text-primary">{{ max($site->peopleCount(), 1) }}</div>
                <div class="font-label-md text-label-md uppercase text-on-surface-variant">pessoas</div>
            </div>
        </div>
    @else
        <div class="flex flex-col justify-center gap-gutter sm:flex-row">
            <div class="keepsake-card rounded-xl p-gutter">
                <div class="font-display-lg text-display-lg text-primary">{{ number_format($site->daysSinceMainDate(), 0, ',', '.') }}</div>
                <div class="font-label-md text-label-md uppercase text-on-surface-variant">Dias</div>
            </div>
            <div class="keepsake-card rounded-xl p-gutter">
                <div class="font-display-lg text-display-lg text-primary">{{ number_format($site->daysSinceMainDate() * 24, 0, ',', '.') }}</div>
                <div class="font-label-md text-label-md uppercase text-on-surface-variant">Horas</div>
            </div>
        </div>
    @endif
</section>
@endif
