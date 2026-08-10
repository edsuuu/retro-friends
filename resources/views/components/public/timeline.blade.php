@props(['site'])

<section class="bg-surface py-section-gap">
    <div class="eternize-container">
        <div class="mb-16 text-center">
            <span class="font-label-md text-label-md uppercase tracking-wider text-primary">{{ $site->type->timelineEyebrow() }}</span>
            <h2 class="font-headline-md text-headline-md text-on-surface">{{ $site->type->timelineTitle() }}</h2>
        </div>

        <div class="memory-timeline-line relative">
            @foreach($site->type->timelineItems($site->main_date?->translatedFormat('d \d\e F \d\e Y') ?? 'Data principal') as $item)
                <div class="relative z-10 mb-16 grid gap-gutter md:grid-cols-2 md:items-center">
                    <div @class([
                        'md:text-right md:pr-16' => $loop->odd,
                        'md:col-start-2 md:pl-16' => $loop->even,
                    ])>
                        <div class="mb-2 font-label-md text-label-md text-primary">{{ $item['date'] }}</div>
                        <h3 class="mb-4 font-headline-sm text-headline-sm text-on-surface">{{ $item['title'] }}</h3>
                        <p class="font-body-md text-body-md text-on-surface-variant">{{ $item['body'] }}</p>
                    </div>
                    <div class="absolute left-1/2 top-4 hidden h-12 w-12 -translate-x-1/2 items-center justify-center rounded-full border-2 border-primary-container bg-surface-container-lowest md:flex">
                        <span class="material-symbols-outlined text-primary">{{ $item['icon'] }}</span>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>
