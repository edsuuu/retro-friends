<div>
    <x-public.hero :site="$site" />
    <x-public.counter :site="$site" />

    <section class="bg-surface-container-low py-section-gap">
        <div class="mx-auto max-w-3xl px-margin-mobile text-center">
            <span class="material-symbols-outlined mb-6 text-primary" style="font-variation-settings: 'FILL' 1;">favorite</span>
            <p class="mb-8 font-headline-sm text-headline-sm italic leading-relaxed text-primary">
                "{{ $site->message ?: 'Algumas histórias merecem um lugar bonito para serem lembradas, revisitadas e compartilhadas.' }}"
            </p>
            <div class="mx-auto mb-8 h-px w-16 bg-primary"></div>
            <p class="font-body-lg text-body-lg text-on-surface-variant">
                {{ implode(', ', $site->people_names ?? []) ?: $site->title }}
            </p>
        </div>
    </section>

    <x-public.gallery :site="$site" />
    <x-public.timeline :site="$site" />
    <x-public.music-widget :site="$site" />
    <x-public.share-actions :site="$site" />
    <x-ui.footer />
</div>
