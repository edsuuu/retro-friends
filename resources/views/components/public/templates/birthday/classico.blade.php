@props(['site', 'editable' => false])

<div>
    <header class="pt-40 pb-section-gap px-margin-mobile md:px-margin-desktop max-w-container-max mx-auto text-center">
        <div class="inline-block bg-tertiary-fixed/30 px-4 py-1 rounded-full text-tertiary font-label-md text-label-md mb-6 lowercase">
            aniversário
        </div>
        <x-public.editable-text tag="h1" :site="$site" :editable="$editable" column="title" :value="$site->title" :default="$site->typeCopy('section_title')" class="mb-6 block font-display-lg-mobile text-display-lg-mobile md:font-display-lg md:text-display-lg" />
        <p class="max-w-2xl mx-auto text-on-surface-variant font-body-lg text-body-lg italic">
            "<x-public.editable-text tag="span" :site="$site" :editable="$editable" column="message" :value="$site->message" :default="$site->typeCopy('message')" />"
        </p>
        <div class="mt-section-gap flex justify-center gap-8 md:gap-16">
            <div class="flex flex-col items-center">
                <span class="font-display-lg text-primary">{{ number_format(max((int) ($site->main_date?->diffInYears(now()) ?? 0), 0), 0, ',', '.') }}</span>
                <span class="font-label-md text-on-surface-variant uppercase tracking-widest">Anos</span>
            </div>
            <div class="flex flex-col items-center">
                <span class="font-display-lg text-primary">{{ $site->monthsSinceMainDate() }}</span>
                <span class="font-label-md text-on-surface-variant uppercase tracking-widest">Meses</span>
            </div>
            <div class="flex flex-col items-center">
                <span class="font-display-lg text-primary">{{ number_format($site->daysSinceMainDate(), 0, ',', '.') }}</span>
                <span class="font-label-md text-on-surface-variant uppercase tracking-widest">Dias</span>
            </div>
        </div>
    </header>

    <section class="bg-surface-container-low py-section-gap px-margin-mobile md:px-margin-desktop">
        <div class="max-w-container-max mx-auto grid md:grid-cols-2 items-center gap-16">
            <div class="relative aspect-[4/5] rounded-xl overflow-hidden shadow-2xl">
                <div role="img" aria-label="{{ $site->title }}" style="background-image: url('{{ $site->coverImageUrl() }}')" class="retro-parallax h-full w-full"></div>
            </div>
            <div class="flex flex-col justify-center">
                <span class="material-symbols-outlined text-primary text-4xl mb-4">format_quote</span>
                <h2 class="font-headline-md text-headline-md mb-8 italic">Aos {{ max((int) ($site->main_date?->diffInYears(now()) ?? 0), 0) }}, celebramos a beleza de quem você se tornou no caminho.</h2>
                <p class="text-on-surface-variant font-body-lg text-body-lg mb-8">{{ $site->message ?: $site->typeCopy('message') ?: 'Um lugar para registrar mensagens, fotos e a energia desse dia.' }}</p>
                <div class="flex items-center gap-4">
                    <div class="w-12 h-px bg-primary"></div>
                    <span class="font-label-md text-primary uppercase">{{ $site->peopleLabel() }}</span>
                </div>
            </div>
        </div>
    </section>
    
    <x-public.gallery :site="$site" :editable="$editable" variant="mosaico" />
    <x-public.timeline :site="$site" :editable="$editable" variant="lista" />
    <x-public.music-widget :site="$site" />
    <x-public.share-actions :site="$site" />
    <x-ui.footer />
</div>
