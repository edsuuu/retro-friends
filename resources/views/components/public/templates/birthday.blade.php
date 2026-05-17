@props(['site'])

@php
    $people = implode(', ', $site->people_names ?? []) ?: $site->title;
    $message = $site->message ?: 'Um lugar para registrar mensagens, fotos e a energia desse dia.';
    $days = $site->main_date ? abs((int) $site->main_date->diffInDays(now())) : 0;
    $months = max((int) floor($days / 30), 0);
@endphp

<div>
    <header class="sticky top-0 z-50 border-b border-outline-variant/20 bg-background/80 backdrop-blur-md">
        <div class="eternize-container flex items-center justify-between py-base">
            <a href="{{ route('home') }}" class="font-headline-md text-headline-md text-primary" wire:navigate>Eternize</a>
            <div class="hidden items-center gap-gutter md:flex">
                <span class="font-label-md text-label-md text-on-surface-variant">aniversário</span>
            </div>
            <a href="{{ route('pages.create') }}" class="rounded-lg bg-primary-container px-5 py-3 font-label-md text-label-md text-on-primary-container" wire:navigate>Criar minha página</a>
        </div>
    </header>

    <header class="pt-40 pb-section-gap px-margin-mobile md:px-margin-desktop max-w-container-max mx-auto text-center">
        <div class="inline-block bg-tertiary-fixed/30 px-4 py-1 rounded-full text-tertiary font-label-md text-label-md mb-6 lowercase">
            aniversário
        </div>
        <h1 class="font-display-lg-mobile md:font-display-lg text-display-lg-mobile md:text-display-lg mb-6">{{ $site->title }}</h1>
        <p class="max-w-2xl mx-auto text-on-surface-variant font-body-lg text-body-lg italic">
            "{{ $message }}"
        </p>
        <div class="mt-section-gap flex justify-center gap-8 md:gap-16">
            <div class="flex flex-col items-center">
                <span class="font-display-lg text-primary">{{ number_format(max((int) ($site->main_date?->diffInYears(now()) ?? 0), 0), 0, ',', '.') }}</span>
                <span class="font-label-md text-on-surface-variant uppercase tracking-widest">Anos</span>
            </div>
            <div class="flex flex-col items-center">
                <span class="font-display-lg text-primary">{{ $months }}</span>
                <span class="font-label-md text-on-surface-variant uppercase tracking-widest">Meses</span>
            </div>
            <div class="flex flex-col items-center">
                <span class="font-display-lg text-primary">{{ number_format($days, 0, ',', '.') }}</span>
                <span class="font-label-md text-on-surface-variant uppercase tracking-widest">Dias</span>
            </div>
        </div>
    </header>

    <section class="bg-surface-container-low py-section-gap px-margin-mobile md:px-margin-desktop">
        <div class="max-w-container-max mx-auto grid md:grid-cols-2 items-center gap-16">
            <div class="relative aspect-[4/5] rounded-xl overflow-hidden shadow-2xl">
                <img class="w-full h-full object-cover" src="{{ $site->coverImageUrl() }}" alt="{{ $site->title }}">
            </div>
            <div class="flex flex-col justify-center">
                <span class="material-symbols-outlined text-primary text-4xl mb-4">format_quote</span>
                <h2 class="font-headline-md text-headline-md mb-8 italic">Aos {{ max((int) ($site->main_date?->diffInYears(now()) ?? 0), 0) }}, celebramos a beleza de quem você se tornou no caminho.</h2>
                <p class="text-on-surface-variant font-body-lg text-body-lg mb-8">{{ $message }}</p>
                <div class="flex items-center gap-4">
                    <div class="w-12 h-px bg-primary"></div>
                    <span class="font-label-md text-primary uppercase">{{ $people }}</span>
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
