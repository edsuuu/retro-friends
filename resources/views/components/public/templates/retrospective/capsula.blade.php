@props(['site', 'editable' => false])

<div>
    <section>
        <x-public.cover :site="$site" :editable="$editable" class="flex min-h-[min(100svh,64rem)] items-end bg-album">
            <div class="absolute inset-0 bg-[rgb(21_18_16/0.45)]"></div>

            <div class="cover-scrim relative z-10 w-full pt-32 pb-12 @3xl:pb-20">
                <div class="retro-container">
                    <p class="text-subtitle">Cápsula do tempo</p>
                    <x-public.editable-text tag="h1" :site="$site" :editable="$editable" column="title" :value="$site->title" default="O ano em revisão" class="mt-1 block max-w-5xl font-title text-hero" />
                    <p class="date-stamp mt-6 !text-base !text-date">{{ $site->main_date ? $site->main_date->translatedFormat('d \d\e F \d\e Y') : 'Escolha a data principal' }}</p>
                </div>
            </div>
        </x-public.cover>
    </section>

    <section class="page-section bg-paper-2">
        <div class="retro-container">
            <div class="letter mx-auto max-w-5xl">
                <x-public.editable-text tag="p" :site="$site" :editable="$editable" column="message" :value="$site->message" :default="$site->typeCopy('message')" class="block whitespace-pre-wrap" />
                <x-public.editable-text tag="p" :site="$site" :editable="$editable" column="people_names" :value="$site->peopleLabel()" :default="$site->typeCopy('people')" class="block text-right font-semibold text-stamp" />
            </div>
        </div>
    </section>

    <x-public.timeline :site="$site" :editable="$editable" variant="alternado" />
    <x-public.gallery :site="$site" :editable="$editable" variant="grade" />
    <x-public.counter :site="$site" :editable="$editable" variant="linha" />
</div>
