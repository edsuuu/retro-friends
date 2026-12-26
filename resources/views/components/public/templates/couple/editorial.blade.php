@props(['site', 'editable' => false])

<div>
    <section class="grid @3xl:min-h-[min(92svh,60rem)] @3xl:grid-cols-2">
        <x-public.cover :site="$site" :editable="$editable" class="min-h-[56svh]" />

        <div class="flex flex-col justify-center px-edge py-10 @5xl:px-16 @5xl:py-16">
            <x-public.editable-text tag="h1" :site="$site" :editable="$editable" column="title" :value="$site->title" default="Sua história" class="block font-title text-hero" />
            <x-public.editable-text tag="p" :site="$site" :editable="$editable" column="people_names" :value="$site->peopleLabel()" :default="$site->typeCopy('people')" class="mt-4 block text-subtitle text-stamp" />
            <x-public.editable-text tag="p" :site="$site" :editable="$editable" column="message" :value="$site->message" :default="$site->typeCopy('message')" class="mt-8 block max-w-prose border-t pt-8 text-subtitle font-normal whitespace-pre-wrap text-ink-2" />
        </div>
    </section>

    <x-public.music-widget :site="$site" />
    <x-public.counter :site="$site" :editable="$editable" variant="linha" />
    <x-public.gallery :site="$site" :editable="$editable" variant="grade" />
    <x-public.timeline :site="$site" :editable="$editable" variant="alternado" />
</div>
