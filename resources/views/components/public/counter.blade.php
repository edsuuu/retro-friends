@props(['site'])

<section class="eternize-container py-section-gap text-center">
    <span class="mb-4 block font-label-md text-label-md uppercase tracking-wider text-primary">{{ $site->type->counterEyebrow() }}</span>
    <h2 class="mb-8 font-headline-md text-headline-md text-on-surface">
        {{ $site->main_date ? $site->type->counterPrefix().' '.$site->main_date->translatedFormat('d \d\e F \d\e Y') : $site->type->counterEyebrow() }}
    </h2>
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
</section>
