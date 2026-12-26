@props(['site', 'editable' => false])

<div>
    <x-public.hero :site="$site" :editable="$editable" />
    <x-public.music-widget :site="$site" />

    <section class="page-section">
        <div class="retro-container grid gap-6 @5xl:grid-cols-12 @5xl:gap-12">
            <x-public.editable-text tag="h2" :site="$site" :editable="$editable" field="section.title" default="Memórias que continuam em movimento" class="block font-title text-title @5xl:col-span-5" />

            <div class="@5xl:col-span-7">
                <x-public.editable-text tag="p" :site="$site" :editable="$editable" column="message" :value="$site->message" :default="$site->typeCopy('message')" class="block text-subtitle font-normal whitespace-pre-wrap" />
                <x-public.editable-text tag="p" :site="$site" :editable="$editable" column="people_names" :value="$site->peopleLabel()" :default="$site->typeCopy('people')" class="mt-6 block font-semibold text-stamp" />
            </div>
        </div>
    </section>

    <x-public.gallery :site="$site" :editable="$editable" variant="mosaico" />
    <x-public.timeline :site="$site" :editable="$editable" variant="alternado" />
</div>
