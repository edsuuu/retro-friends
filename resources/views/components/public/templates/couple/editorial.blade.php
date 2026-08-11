@props(['site', 'editable' => false])

<div>
    <section class="grid min-h-screen md:grid-cols-2">
        <div class="group/cover relative min-h-[320px] overflow-hidden">
            <div role="img" aria-label="{{ $site->title }}" style="background-image: url('{{ $site->coverImageUrl() }}')" class="retro-parallax absolute inset-0"></div>
            @if ($editable)
                <button type="button" x-on:click="document.getElementById('background_image')?.click()" class="absolute right-6 top-6 z-20 inline-flex cursor-pointer items-center gap-2 rounded-full bg-black/60 px-4 py-2 font-label-md text-label-md text-white opacity-0 transition-opacity group-hover/cover:opacity-100">
                    <span class="material-symbols-outlined">photo_camera</span> Editar imagem
                </button>
            @endif
        </div>

        <div class="flex flex-col justify-center gap-8 px-margin-mobile py-section-gap md:px-margin-desktop">
            <span class="font-label-md text-label-md uppercase tracking-[0.3em] text-primary">{{ $site->type->label() }}</span>
            <x-public.editable-text tag="h1" :site="$site" :editable="$editable" column="title" :value="$site->title" default="Sua história" class="block font-display-lg text-display-lg-mobile leading-[0.95] text-on-surface md:text-display-lg" />
            <div class="h-px w-24 bg-primary"></div>
            <x-public.editable-text tag="p" :site="$site" :editable="$editable" column="people_names" :value="$site->peopleLabel()" :default="$site->typeCopy('people')" class="block font-body-lg text-body-lg uppercase tracking-widest text-on-surface-variant" />
            <x-public.editable-text tag="p" :site="$site" :editable="$editable" column="message" :value="$site->message" :default="$site->typeCopy('message')" class="block whitespace-pre-wrap break-words font-headline-sm text-headline-sm italic leading-relaxed text-primary" />
        </div>
    </section>

    <x-public.counter :site="$site" :editable="$editable" variant="linha" />
    <x-public.gallery :site="$site" :editable="$editable" variant="grade" />
    <x-public.timeline :site="$site" :editable="$editable" variant="alternado" />
    <x-public.music-widget :site="$site" />
    <x-public.share-actions :site="$site" />
    <x-ui.footer />
</div>
