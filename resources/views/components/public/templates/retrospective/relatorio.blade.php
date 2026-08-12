@props(['site', 'editable' => false])

<div>
    <section class="border-b border-outline-variant/30 py-section-gap">
        <div class="retro-container">
            <span class="mb-4 block font-label-md text-label-md uppercase tracking-[0.35em] text-primary">Retrospectiva</span>
            <x-public.editable-text tag="h1" :site="$site" :editable="$editable" column="title" :value="$site->title" default="O ano em revisão" class="mb-10 block max-w-4xl font-display-lg text-display-lg-mobile text-on-surface md:text-display-lg" />

            <div class="grid gap-px overflow-hidden rounded-xl border border-outline-variant/30 bg-outline-variant/30 sm:grid-cols-3">
                <div class="bg-background p-8">
                    <div class="font-display-lg text-display-lg-mobile text-primary">{{ number_format($site->daysSinceMainDate(), 0, ',', '.') }}</div>
                    <div class="font-label-md text-label-md uppercase text-on-surface-variant">dias registrados</div>
                </div>
                <div class="bg-background p-8">
                    <div class="font-display-lg text-display-lg-mobile text-primary">{{ number_format($site->photos->count(), 0, ',', '.') }}</div>
                    <div class="font-label-md text-label-md uppercase text-on-surface-variant">fotos</div>
                </div>
                <div class="bg-background p-8">
                    <div class="font-display-lg text-display-lg-mobile text-primary">{{ max($site->peopleCount(), 1) }}</div>
                    <div class="font-label-md text-label-md uppercase text-on-surface-variant">pessoas</div>
                </div>
            </div>
        </div>
    </section>

    <section class="retro-container grid gap-12 py-section-gap md:grid-cols-[1fr_1.4fr]">
        <h2 class="font-headline-md text-headline-md text-on-surface">O resumo</h2>
        <x-public.editable-text tag="p" :site="$site" :editable="$editable" column="message" :value="$site->message" :default="$site->typeCopy('message')" class="block whitespace-pre-wrap break-words font-body-lg text-body-lg leading-relaxed text-on-surface-variant" />
    </section>

    <x-public.timeline :site="$site" :editable="$editable" variant="lista" />
    <x-public.gallery :site="$site" :editable="$editable" variant="grade" />
    <x-public.share-actions :site="$site" />
    <x-ui.footer />
</div>
