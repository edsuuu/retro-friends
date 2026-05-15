@props(['site'])

@php
    $date = $site->main_date;
    $days = $date ? abs((int) $date->diffInDays(now())) : 0;
    $hours = $days * 24;
@endphp

<section class="eternize-container py-section-gap text-center">
    <span class="mb-4 block font-label-md text-label-md uppercase tracking-wider text-primary">Nossa jornada</span>
    <h2 class="mb-8 font-headline-md text-headline-md text-on-surface">
        {{ $date ? 'Desde '.$date->translatedFormat('d \d\e F \d\e Y') : 'Tempo de história' }}
    </h2>
    <div class="flex flex-col justify-center gap-gutter sm:flex-row">
        <div class="keepsake-card rounded-xl p-gutter">
            <div class="font-display-lg text-display-lg text-primary">{{ number_format($days, 0, ',', '.') }}</div>
            <div class="font-label-md text-label-md uppercase text-on-surface-variant">Dias</div>
        </div>
        <div class="keepsake-card rounded-xl p-gutter">
            <div class="font-display-lg text-display-lg text-primary">{{ number_format($hours, 0, ',', '.') }}</div>
            <div class="font-label-md text-label-md uppercase text-on-surface-variant">Horas</div>
        </div>
    </div>
</section>
