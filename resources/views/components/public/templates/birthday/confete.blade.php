@props(['site', 'editable' => false])

<div>
    <section class="relative overflow-hidden bg-primary-container py-section-gap text-on-primary-container">
        <div class="retro-container flex flex-col items-center gap-8 text-center">
            <span class="font-label-md text-label-md uppercase tracking-[0.35em]">Hoje é dia de festa</span>
            <x-public.editable-text tag="h1" :site="$site" :editable="$editable" column="title" :value="$site->title" default="Parabéns!" class="block max-w-4xl font-display-lg text-display-lg-mobile md:text-display-lg" />
            <x-public.editable-text tag="p" :site="$site" :editable="$editable" column="people_names" :value="$site->peopleLabel()" :default="$site->typeCopy('people')" class="block font-headline-sm text-headline-sm" />

            <div class="grid w-full max-w-2xl grid-cols-2 gap-gutter">
                <div class="rounded-2xl bg-surface-container-lowest p-8 text-center shadow-sm">
                    <div class="font-display-lg text-display-lg-mobile text-primary">{{ $site->monthsSinceMainDate() }}</div>
                    <div class="font-label-md text-label-md uppercase text-on-surface-variant">meses de história</div>
                </div>
                <div class="rounded-2xl bg-surface-container-lowest p-8 text-center shadow-sm">
                    <div class="font-display-lg text-display-lg-mobile text-primary">{{ number_format($site->daysSinceMainDate(), 0, ',', '.') }}</div>
                    <div class="font-label-md text-label-md uppercase text-on-surface-variant">dias</div>
                </div>
            </div>
        </div>
    </section>

    <section class="retro-container py-section-gap text-center">
        <x-public.editable-text tag="p" :site="$site" :editable="$editable" column="message" :value="$site->message" :default="$site->typeCopy('message')" class="mx-auto block max-w-3xl whitespace-pre-wrap break-words font-headline-sm text-headline-sm italic text-primary" />
    </section>

    <x-public.gallery :site="$site" :editable="$editable" variant="grade" />
    <x-public.timeline :site="$site" :editable="$editable" variant="alternado" />
    <x-public.music-widget :site="$site" />
    <x-public.share-actions :site="$site" />
    <x-ui.footer />
</div>
