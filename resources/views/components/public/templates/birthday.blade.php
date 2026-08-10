@props(['site'])

<div>
    <header class="pt-40 pb-section-gap px-margin-mobile md:px-margin-desktop max-w-container-max mx-auto text-center">
        <div class="mb-6 inline-block rounded-full bg-tertiary-fixed/30 px-4 py-1 font-label-md text-label-md lowercase text-tertiary">
            {{ $site->type->label() }}
        </div>
        <h1 class="mb-6 font-display-lg-mobile text-display-lg-mobile md:font-display-lg md:text-display-lg">{{ $site->title }}</h1>
        <p class="mx-auto max-w-2xl font-body-lg text-body-lg italic text-on-surface-variant">
            "{{ $site->message ?: $site->type->defaultMessage() }}"
        </p>
        <div class="mt-section-gap flex justify-center gap-8 md:gap-16">
            <div class="flex flex-col items-center">
                <span class="font-display-lg text-primary">{{ $site->yearsSinceMainDate() }}</span>
                <span class="font-label-md uppercase tracking-widest text-on-surface-variant">Anos</span>
            </div>
            <div class="flex flex-col items-center">
                <span class="font-display-lg text-primary">{{ $site->monthsSinceMainDate() }}</span>
                <span class="font-label-md uppercase tracking-widest text-on-surface-variant">Meses</span>
            </div>
            <div class="flex flex-col items-center">
                <span class="font-display-lg text-primary">{{ number_format($site->daysSinceMainDate(), 0, ',', '.') }}</span>
                <span class="font-label-md uppercase tracking-widest text-on-surface-variant">Dias</span>
            </div>
        </div>
    </header>

    <section class="bg-surface-container-low py-section-gap px-margin-mobile md:px-margin-desktop">
        <div class="mx-auto grid max-w-container-max items-center gap-16 md:grid-cols-2">
            <div class="relative aspect-[4/5] overflow-hidden rounded-xl shadow-2xl">
                <img class="h-full w-full object-cover" src="{{ $site->coverImageUrl() }}" alt="{{ $site->title }}">
            </div>
            <div class="flex flex-col justify-center">
                <span class="material-symbols-outlined mb-4 text-4xl text-primary">format_quote</span>
                <h2 class="mb-8 font-headline-md text-headline-md italic">Aos {{ $site->yearsSinceMainDate() }}, celebramos a beleza de quem você se tornou no caminho.</h2>
                <div class="flex items-center gap-4">
                    <div class="h-px w-12 bg-primary"></div>
                    <span class="font-label-md uppercase text-primary">{{ $site->peopleLabel() }}</span>
                </div>
            </div>
        </div>
    </section>

    <x-public.gallery :site="$site" />
    <x-public.timeline :site="$site" />
    <x-public.music-widget :site="$site" />
    <x-public.share-actions :site="$site" />
    <x-ui.footer />
</div>
