@props(['site', 'editable' => false])

<div>
    <section class="album-sheet page-section text-on-album">
        <div class="retro-container grid items-center gap-10 @5xl:grid-cols-2 @5xl:gap-16">
            <div class="photo-frame mx-auto w-full max-w-xl !p-3 @3xl:!p-5" style="--turn: -2.5">
                <x-public.cover :site="$site" :editable="$editable" class="aspect-square rounded-photo" />
                <x-public.editable-text tag="p" :site="$site" :editable="$editable" column="people_names" :value="$site->peopleLabel()" :default="$site->typeCopy('people')" class="block px-1 pt-4 pb-2 text-center font-title text-subtitle text-ink" />
            </div>

            <div>
                <x-public.editable-text tag="h1" :site="$site" :editable="$editable" column="title" :value="$site->title" default="Sua história" class="block font-title text-hero" />
                <x-public.editable-text tag="p" :site="$site" :editable="$editable" column="message" :value="$site->message" :default="$site->typeCopy('message')" class="mt-6 block max-w-prose text-subtitle font-normal whitespace-pre-wrap" />
            </div>
        </div>
    </section>

    <x-public.music-widget :site="$site" />
    <x-public.counter :site="$site" :editable="$editable" variant="faixa" />
    <x-public.gallery :site="$site" :editable="$editable" variant="grade" />
    <x-public.timeline :site="$site" :editable="$editable" variant="lista" />
</div>
