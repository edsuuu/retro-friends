@props(['site', 'editable' => false])

<div>
    <main>
        <section class="py-section-gap px-margin-mobile md:px-margin-desktop max-w-container-max mx-auto text-center">
            <span class="inline-block px-4 py-1 rounded-full bg-primary-fixed/10 text-primary font-label-md text-label-md mb-6">Retrospectiva</span>
            <x-public.editable-text tag="h1" :site="$site" :editable="$editable" column="title" :value="$site->title" :default="$site->typeCopy('section_title')" class="mb-6 block font-display-lg text-display-lg-mobile md:text-display-lg" />
            <x-public.editable-text tag="p" :site="$site" :editable="$editable" column="message" :value="$site->message" :default="$site->typeCopy('message')" class="mx-auto block max-w-2xl font-body-lg text-body-lg italic text-secondary" />
            <div class="mt-12 grid grid-cols-1 gap-4 md:grid-cols-3">
                <div class="keepsake-card text-center rounded-xl p-gutter">
                    <div class="font-display-lg text-primary">{{ number_format($site->daysSinceMainDate(), 0, ',', '.') }}</div>
                    <div class="font-label-md text-secondary uppercase tracking-widest">Dias</div>
                </div>
                <div class="keepsake-card text-center rounded-xl p-gutter">
                    <div class="font-display-lg text-primary">{{ number_format($site->photos->count(), 0, ',', '.') }}</div>
                    <div class="font-label-md text-secondary uppercase tracking-widest">Fotos</div>
                </div>
                <div class="keepsake-card text-center rounded-xl p-gutter">
                    <div class="font-display-lg text-primary">{{ max($site->peopleCount(), 1) }}</div>
                    <div class="font-label-md text-secondary uppercase tracking-widest">Pessoas</div>
                </div>
            </div>
        </section>

        <section class="mb-section-gap px-margin-mobile md:px-margin-desktop max-w-container-max mx-auto">
            <div class="mt-12 h-[500px] w-full rounded-xl overflow-hidden relative">
                <div role="img" aria-label="{{ $site->title }}" style="background-image: url('{{ $site->coverImageUrl() }}')" class="retro-parallax h-full w-full"></div>
            </div>
        </section>

        <x-public.gallery :site="$site" :editable="$editable" variant="mosaico" />
        <x-public.timeline :site="$site" :editable="$editable" variant="alternado" />
    <section class="mb-section-gap px-margin-mobile md:px-margin-desktop max-w-container-max mx-auto bg-surface-container-low rounded-3xl p-12">
        <div class="flex flex-col md:flex-row items-center gap-12">
            <div class="md:w-1/3 text-center md:text-left">
                <x-public.editable-text tag="h2" :site="$site" :editable="$editable" field="music.title" default="A trilha sonora" class="mb-4 block font-headline-md text-headline-md" />
                <x-public.editable-text tag="p" :site="$site" :editable="$editable" field="music.body" default="As músicas que deram ritmo aos melhores momentos desse período." class="mb-8 block font-body-md italic text-secondary" />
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
