@props(['site', 'editable' => false])

<div>
    <section class="page-section bg-paper-2">
        <div class="retro-container">
            <x-public.editable-text tag="p" :site="$site" :editable="$editable" field="section.title" :default="$site->typeCopy('eyebrow')" class="block font-semibold text-stamp" />
            <x-public.editable-text tag="h1" :site="$site" :editable="$editable" column="title" :value="$site->title" default="Nossa turma" class="block max-w-5xl font-title text-hero" />

            <div class="mt-8 grid gap-8 @3xl:mt-12 @5xl:grid-cols-12 @5xl:gap-10">
                <div class="photo-frame @5xl:col-span-7" style="--turn: -1">
                    <x-public.cover :site="$site" :editable="$editable" class="aspect-[4/3] rounded-photo" />
                </div>

                <div class="flex flex-col gap-6 @5xl:col-span-5 @5xl:justify-center">
                    <div class="sticky-note" style="--turn: 1.5">
                        <x-public.editable-text tag="p" :site="$site" :editable="$editable" column="message" :value="$site->message" :default="$site->typeCopy('message')" class="block whitespace-pre-wrap" />
                    </div>

                    <ul aria-label="Quem está aqui" class="flex flex-wrap gap-2">
                        @foreach ($site->people_names ?? ['Adicione os nomes'] as $person)
                            <li class="rounded-photo border bg-card px-3 py-1.5 font-medium shadow-short">{{ $person }}</li>
                        @endforeach
                    </ul>
                </div>
            </div>
        </div>
    </section>

    <x-public.music-widget :site="$site" />
    <x-public.gallery :site="$site" :editable="$editable" variant="grade" />
    <x-public.counter :site="$site" :editable="$editable" variant="faixa" />
    <x-public.timeline :site="$site" :editable="$editable" variant="alternado" />
</div>
