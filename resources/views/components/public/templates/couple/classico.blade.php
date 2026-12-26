@props(['site', 'editable' => false])

<div>
    <x-public.hero :site="$site" :editable="$editable" />
    <x-public.music-widget :site="$site" />

    <section class="page-section bg-paper-2">
        <div class="retro-container grid gap-8 @5xl:grid-cols-12 @5xl:gap-12">
            <div class="@5xl:col-span-4">
                <x-public.editable-text tag="h2" :site="$site" :editable="$editable" field="section.title" :default="$site->typeCopy('section_title')" class="block font-title text-title" />
                <x-public.editable-text tag="p" :site="$site" :editable="$editable" column="people_names" :value="$site->peopleLabel()" :default="$site->typeCopy('people')" class="mt-3 block text-ink-2" />
            </div>

            <div class="letter @5xl:col-span-8">
                <x-public.editable-text tag="p" :site="$site" :editable="$editable" column="message" :value="$site->message" :default="$site->typeCopy('message')" class="block whitespace-pre-wrap" />
            </div>
        </div>
    </section>

    <x-public.gallery :site="$site" :editable="$editable" variant="mosaico" />
    <x-public.timeline :site="$site" :editable="$editable" variant="alternado" />
</div>
