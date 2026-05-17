@props(['site'])

@php
    $people = implode(', ', $site->people_names ?? []) ?: $site->title;
    $message = $site->message ?: 'Uma linha do tempo para revisitar o que mudou, o que ficou e o que ainda vale carregar.';
    $days = $site->main_date ? abs((int) $site->main_date->diffInDays(now())) : 0;
    $photosCount = $site->photos->count();
    $peopleCount = count($site->people_names ?? []);
@endphp

<div>
    <header class="sticky top-0 z-40 border-b border-outline-variant/20 bg-background/80 backdrop-blur-md">
        <div class="eternize-container flex items-center justify-between py-base">
            <a href="{{ route('home') }}" class="font-headline-md text-headline-md text-primary" wire:navigate>Eternize</a>
            <div class="hidden items-center gap-gutter md:flex">
                <span class="font-label-md text-label-md text-on-surface-variant">Capítulo {{ $site->main_date?->format('Y') ?? '2026' }}</span>
            </div>
            <a href="{{ route('pages.create') }}" class="rounded-lg bg-primary-container px-5 py-3 font-label-md text-label-md text-on-primary-container" wire:navigate>Criar minha página</a>
        </div>
    </header>

    <main>
        <section class="py-section-gap px-margin-mobile md:px-margin-desktop max-w-container-max mx-auto text-center">
            <span class="inline-block px-4 py-1 rounded-full bg-primary-fixed/10 text-primary font-label-md text-label-md mb-6">Retrospectiva</span>
            <h1 class="font-display-lg text-display-lg-mobile md:text-display-lg mb-6">{{ $site->title }}</h1>
            <p class="font-body-lg text-body-lg text-secondary max-w-2xl mx-auto italic">{{ $message }}</p>
            <div class="mt-12 grid grid-cols-1 gap-4 md:grid-cols-3">
                <div class="keepsake-card text-center rounded-xl p-gutter">
                    <div class="font-display-lg text-primary">{{ number_format($days, 0, ',', '.') }}</div>
                    <div class="font-label-md text-secondary uppercase tracking-widest">Dias</div>
                </div>
                <div class="keepsake-card text-center rounded-xl p-gutter">
                    <div class="font-display-lg text-primary">{{ number_format($photosCount, 0, ',', '.') }}</div>
                    <div class="font-label-md text-secondary uppercase tracking-widest">Fotos</div>
                </div>
                <div class="keepsake-card text-center rounded-xl p-gutter">
                    <div class="font-display-lg text-primary">{{ max($peopleCount, 1) }}</div>
                    <div class="font-label-md text-secondary uppercase tracking-widest">Pessoas</div>
                </div>
            </div>
        </section>

        <section class="mb-section-gap px-margin-mobile md:px-margin-desktop max-w-container-max mx-auto">
            <div class="mt-12 h-[500px] w-full rounded-xl overflow-hidden relative">
                <img src="{{ $site->coverImageUrl() }}" alt="{{ $site->title }}" class="w-full h-full object-cover">
            </div>
        </section>

        <x-public.gallery :site="$site" />
        <x-public.timeline :site="$site" />
    <section class="mb-section-gap px-margin-mobile md:px-margin-desktop max-w-container-max mx-auto bg-surface-container-low rounded-3xl p-12">
        <div class="flex flex-col md:flex-row items-center gap-12">
            <div class="md:w-1/3 text-center md:text-left">
                <h2 class="font-headline-md text-headline-md mb-4">A Trilha Sonora</h2>
                <p class="text-secondary font-body-md italic mb-8">As músicas que deram ritmo aos melhores momentos desse período.</p>
            </div>
            <div class="md:w-2/3 w-full space-y-4">
                <div class="flex items-center justify-between p-4 bg-white/50 rounded-xl">
                    <div class="flex items-center gap-4">
                        <div class="w-12 h-12 bg-primary-container rounded flex items-center justify-center text-on-primary-container">
                            <span class="material-symbols-outlined">music_note</span>
                        </div>
                        <div>
                            <p class="font-label-md text-on-surface">Trilha da retrospectiva</p>
                            <p class="font-caption text-secondary">{{ $site->music_url ?: 'Link externo' }}</p>
                        </div>
                    </div>
                    <span class="font-caption text-secondary">playlist</span>
                </div>
            </div>
        </div>
    </section>

    <section class="py-section-gap px-margin-mobile md:px-margin-desktop text-center bg-white border-y border-outline-variant/20">
        <h2 class="font-headline-md text-display-lg mb-6">Preserve suas próprias memórias.</h2>
        <p class="text-secondary font-body-lg mb-10 max-w-xl mx-auto">Uma retrospectiva organizada como registro do ano e pronta para compartilhar.</p>
        <x-ui.button href="{{ route('pages.create') }}">Começar Minha Retrospectiva</x-ui.button>
    </section>
    <x-public.share-actions :site="$site" />
    <x-ui.footer />
</main>
</div>
