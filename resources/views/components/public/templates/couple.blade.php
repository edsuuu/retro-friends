@props(['site'])

@php
    $people = implode(', ', $site->people_names ?? []) ?: $site->title;
    $message = $site->message ?: 'Uma página feita para guardar a história de vocês com a presença que ela merece.';
@endphp

<div>
    <x-public.hero :site="$site" />
    <section class="bg-surface-container-low py-section-gap">
        <div class="mx-auto grid max-w-container-max gap-16 px-margin-mobile md:grid-cols-2 md:items-center md:px-margin-desktop">
            <div class="relative overflow-hidden rounded-xl">
                <img src="{{ $site->coverImageUrl() }}" alt="{{ $site->title }}" class="h-full w-full object-cover">
            </div>
            <div class="text-center md:text-left">
                <span class="mb-4 block font-label-md text-label-md uppercase tracking-wider text-primary">Casal</span>
                <h2 class="mb-6 font-headline-md text-headline-md text-on-surface">Nosso caminho</h2>
                <p class="mb-8 break-words whitespace-pre-wrap font-headline-sm text-headline-sm italic leading-relaxed text-primary">
                    "{{ $message }}"
                </p>
                <div class="mx-auto mb-8 h-px w-16 bg-primary md:mx-0"></div>
                <p class="font-body-lg text-body-lg text-on-surface-variant">{{ $people }}</p>
            </div>
        </div>
    </section>
    <x-public.gallery :site="$site" />
    <x-public.timeline :site="$site" />
    <x-public.music-widget :site="$site" />
    <x-public.share-actions :site="$site" />
    <x-ui.footer />
</div>
