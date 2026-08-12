@props(['site', 'editable' => false])

<div>
    <x-public.hero :site="$site" :editable="$editable" />
    <section class="bg-surface-container-low py-section-gap">
        <div class="mx-auto grid max-w-container-max gap-16 px-margin-mobile md:grid-cols-2 md:items-center md:px-margin-desktop">
            <div class="relative overflow-hidden rounded-xl">
                <div role="img" aria-label="{{ $site->title }}" style="background-image: url('{{ $site->coverImageUrl() }}')" class="retro-parallax h-full w-full min-h-[420px]"></div>
            </div>
            <div class="text-center md:text-left">
                <span class="mb-4 block font-label-md text-label-md uppercase tracking-wider text-primary">Casal</span>
                <x-public.editable-text tag="h2" :site="$site" :editable="$editable" field="section.title" :default="$site->typeCopy('section_title')" class="mb-6 block font-headline-md text-headline-md text-on-surface" />
                <p class="mb-8 break-words whitespace-pre-wrap font-headline-sm text-headline-sm italic leading-relaxed text-primary">
                    "<x-public.editable-text tag="span" :site="$site" :editable="$editable" column="message" :value="$site->message" :default="$site->typeCopy('message')" />"
                </p>
                <div class="mx-auto mb-8 h-px w-16 bg-primary md:mx-0"></div>
                <x-public.editable-text tag="p" :site="$site" :editable="$editable" column="people_names" :value="$site->peopleLabel()" :default="$site->typeCopy('people')" class="block font-body-lg text-body-lg text-on-surface-variant" />
            </div>
        </div>
    </section>
    <x-public.gallery :site="$site" :editable="$editable" variant="mosaico" />
    <x-public.timeline :site="$site" :editable="$editable" variant="alternado" />
    <x-public.music-widget :site="$site" />
    <x-public.share-actions :site="$site" />
    <x-ui.footer />
</div>
