@props(['site'])

<div>
    <main>
        <section class="py-section-gap px-margin-mobile md:px-margin-desktop max-w-container-max mx-auto text-center">
            <span class="mb-6 inline-block rounded-full bg-primary-fixed/10 px-4 py-1 font-label-md text-label-md text-primary">{{ $site->type->label() }}</span>
            <h1 class="mb-6 font-display-lg text-display-lg-mobile md:text-display-lg">{{ $site->title }}</h1>
            <p class="mx-auto max-w-2xl whitespace-pre-wrap break-words font-body-lg text-body-lg italic text-secondary">{{ $site->message ?: $site->type->defaultMessage() }}</p>
            <div class="mt-12 grid grid-cols-1 gap-4 md:grid-cols-3">
                <div class="keepsake-card rounded-xl p-gutter text-center">
                    <div class="font-display-lg text-primary">{{ number_format($site->daysSinceMainDate(), 0, ',', '.') }}</div>
                    <div class="font-label-md uppercase tracking-widest text-secondary">Dias</div>
                </div>
                <div class="keepsake-card rounded-xl p-gutter text-center">
                    <div class="font-display-lg text-primary">{{ $site->photos->count() }}</div>
                    <div class="font-label-md uppercase tracking-widest text-secondary">Fotos</div>
                </div>
                <div class="keepsake-card rounded-xl p-gutter text-center">
                    <div class="font-display-lg text-primary">{{ max(count($site->people_names ?? []), 1) }}</div>
                    <div class="font-label-md uppercase tracking-widest text-secondary">Pessoas</div>
                </div>
            </div>
        </section>

        <section class="mb-section-gap px-margin-mobile md:px-margin-desktop max-w-container-max mx-auto">
            <div class="relative mt-12 h-[500px] w-full overflow-hidden rounded-xl">
                <img src="{{ $site->coverImageUrl() }}" alt="{{ $site->title }}" class="h-full w-full object-cover">
            </div>
        </section>

        <x-public.gallery :site="$site" />
        <x-public.timeline :site="$site" />

        <section class="py-section-gap px-margin-mobile md:px-margin-desktop border-y border-outline-variant/20 bg-surface-container-lowest text-center">
            <h2 class="mb-6 font-headline-md text-display-lg">Preserve suas próprias memórias.</h2>
            <p class="mx-auto mb-10 max-w-xl font-body-lg text-secondary">Uma retrospectiva organizada como registro do período e pronta para compartilhar.</p>
            <x-ui.button href="{{ route('pages.create') }}">Criar minha retrospectiva</x-ui.button>
        </section>

        <x-public.music-widget :site="$site" />
        <x-public.share-actions :site="$site" />
        <x-ui.footer />
    </main>
</div>
