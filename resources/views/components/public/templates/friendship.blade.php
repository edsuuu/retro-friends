@props(['site'])

@php
    $people = implode(', ', $site->people_names ?? []) ?: $site->title;
    $message = $site->message ?: 'Fotos, viagens e cenas pequenas que viraram referência entre vocês.';
@endphp

<div>
    <x-public.hero :site="$site" />

    <section class="eternize-container py-section-gap">
        <div class="grid gap-8 lg:grid-cols-[1.05fr_0.95fr] lg:items-center">
            <div>
                <span class="mb-4 block font-label-md text-label-md uppercase tracking-wider text-primary">Amizade</span>
                <h2 class="mb-6 font-headline-md text-headline-md text-on-surface">Memórias que continuam em movimento</h2>
                <p class="max-w-2xl font-body-lg text-body-lg text-on-surface-variant">{{ $message }}</p>
                <p class="mt-6 font-label-md text-label-md text-primary">{{ $people }}</p>
            </div>

            <div class="overflow-hidden rounded-xl bg-white">
                <img src="{{ $site->coverImageUrl() }}" alt="{{ $site->title }}" class="h-full w-full object-cover">
            </div>
        </div>
    </section>

    <x-public.music-widget :site="$site" />
    <x-public.gallery :site="$site" />
    <x-public.timeline :site="$site" />
    <x-public.share-actions :site="$site" />
    <x-ui.footer />
</div>
