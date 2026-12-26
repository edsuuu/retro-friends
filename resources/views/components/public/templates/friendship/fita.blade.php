@props(['site', 'editable' => false])

<div>
    {{-- Sala escura: este trecho é sempre no tema escuro. --}}
    <section data-theme="dark" class="bg-paper pt-12 text-ink @3xl:pt-20" x-data="lightbox({{ Js::from($site->galleryUrls(8)) }})">
        <div class="retro-container pb-10 @3xl:pb-14">
            <x-public.editable-text tag="h1" :site="$site" :editable="$editable" column="title" :value="$site->title" default="Nossa turma" class="block max-w-5xl font-title text-hero" />
            <x-public.editable-text tag="p" :site="$site" :editable="$editable" column="people_names" :value="$site->peopleLabel()" :default="$site->typeCopy('people')" class="mt-4 block text-subtitle font-normal text-date" />
        </div>

        <div class="film-strip" role="region" aria-label="Fotos, role para o lado" tabindex="0">
            <div class="flex w-max gap-3 px-edge">
                @foreach ($site->galleryTiles(8, $editable) as $index => $photo)
                    <x-public.photo-tile :site="$site" :photo="$photo" :index="$index" :editable="$editable" class="aspect-[4/3] w-[clamp(15rem,28cqi,30rem)] !border-0 !bg-black [--rim:0px]" />
                @endforeach
            </div>
        </div>

        @unless ($editable)
            <x-public.lightbox :site="$site" />
        @endunless
    </section>

    <x-public.music-widget :site="$site" />

    <section class="page-section">
        <div class="retro-container">
            <x-public.editable-text tag="p" :site="$site" :editable="$editable" column="message" :value="$site->message" :default="$site->typeCopy('message')" class="block max-w-5xl font-title text-title font-semibold whitespace-pre-wrap" />
        </div>
    </section>

    <x-public.timeline :site="$site" :editable="$editable" variant="lista" />
    <x-public.counter :site="$site" :editable="$editable" variant="linha" />
</div>
