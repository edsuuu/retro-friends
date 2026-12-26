@props(['site', 'editable' => false])

<div>
    <section class="album-sheet flex items-center py-10 md:min-h-[min(92svh,60rem)] md:py-16">
        <div class="retro-container">
            {{-- Cartão dobrado ao meio: foto de um lado, convite do outro. --}}
            <div class="photo-frame grid !p-0 lg:grid-cols-2">
                <x-public.cover :site="$site" :editable="$editable" class="m-3 min-h-64 rounded-photo sm:min-h-96 md:m-4" />

                <div class="flex flex-col justify-center border-dashed border-line px-5 pt-6 pb-10 text-ink max-lg:border-t md:p-12 lg:border-l lg:py-20">
                    <p class="font-semibold text-stamp">Convite</p>
                    <x-public.editable-text tag="h1" :site="$site" :editable="$editable" column="title" :value="$site->title" default="Parabéns!" class="mt-1 block font-title text-hero" />
                    <x-public.editable-text tag="p" :site="$site" :editable="$editable" column="people_names" :value="$site->peopleLabel()" :default="$site->typeCopy('people')" class="mt-3 block text-subtitle" />
                    <x-public.editable-text tag="p" :site="$site" :editable="$editable" column="message" :value="$site->message" :default="$site->typeCopy('message')" class="mt-6 block max-w-prose whitespace-pre-wrap text-ink-2" />
                    <p class="date-stamp mt-8 self-start !text-base">{{ $site->main_date ? $site->main_date->translatedFormat('d \d\e F \d\e Y') : 'Escolha a data principal' }}</p>
                </div>
            </div>
        </div>
    </section>

    <x-public.gallery :site="$site" :editable="$editable" variant="grade" />
    <x-public.timeline :site="$site" :editable="$editable" variant="alternado" />
</div>
