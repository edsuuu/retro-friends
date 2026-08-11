@props(['site', 'editable' => false])

<div>
    <x-public.hero :site="$site" :editable="$editable" />

    <section class="retro-container py-section-gap">
        <div class="grid gap-8 lg:grid-cols-[1.05fr_0.95fr] lg:items-center">
            <div>
                <span class="mb-4 block font-label-md text-label-md uppercase tracking-wider text-primary">Amizade</span>
                <x-public.editable-text tag="h2" :site="$site" :editable="$editable" field="section.title" default="Memórias que continuam em movimento" class="mb-6 block font-headline-md text-headline-md text-on-surface" />
                <x-public.editable-text tag="p" :site="$site" :editable="$editable" column="message" :value="$site->message" :default="$site->typeCopy('message')" class="block max-w-2xl font-body-lg text-body-lg text-on-surface-variant" />
                <x-public.editable-text tag="p" :site="$site" :editable="$editable" column="people_names" :value="$site->peopleLabel()" :default="$site->typeCopy('people')" class="mt-6 block font-label-md text-label-md text-primary" />
            </div>

            <div class="overflow-hidden rounded-xl bg-white">
                <div role="img" aria-label="{{ $site->title }}" style="background-image: url('{{ $site->coverImageUrl() }}')" class="retro-parallax h-full w-full min-h-[420px]"></div>
            </div>
        </div>
    </section>

    <x-public.music-widget :site="$site" />
    <x-public.gallery :site="$site" :editable="$editable" variant="mosaico" />
    <x-public.timeline :site="$site" :editable="$editable" variant="alternado" />
    <x-public.share-actions :site="$site" />
    <x-ui.footer />
</div>
