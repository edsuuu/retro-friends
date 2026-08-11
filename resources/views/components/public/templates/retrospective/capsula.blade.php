@props(['site', 'editable' => false])

<div>
    <section class="group/cover relative flex min-h-screen items-center justify-center overflow-hidden bg-on-surface text-white">
        <div role="img" aria-label="{{ $site->title }}" style="background-image: linear-gradient(rgba(0,0,0,0.6), rgba(0,0,0,0.6)), url('{{ $site->coverImageUrl() }}')" class="retro-parallax absolute inset-0"></div>
        @if ($editable)
            <button type="button" x-on:click="document.getElementById('background_image')?.click()" class="absolute right-6 top-6 z-20 inline-flex cursor-pointer items-center gap-2 rounded-full bg-black/60 px-4 py-2 font-label-md text-label-md text-white opacity-0 transition-opacity group-hover/cover:opacity-100">
                <span class="material-symbols-outlined">photo_camera</span> Editar imagem
            </button>
        @endif

        <div class="relative z-10 mx-auto max-w-3xl px-margin-mobile text-center">
            <span class="mb-8 block font-label-md text-label-md uppercase tracking-[0.5em] text-primary-container">Cápsula do tempo</span>
            <x-public.editable-text tag="h1" :site="$site" :editable="$editable" column="title" :value="$site->title" default="O ano em revisão" class="mb-10 block font-display-lg text-display-lg-mobile md:text-display-lg" />
            <div class="mx-auto mb-10 h-px w-24 bg-primary-container"></div>
            <p class="font-label-md text-label-md uppercase tracking-widest text-primary-container">
                {{ $site->main_date ? $site->main_date->translatedFormat('d \d\e F \d\e Y') : 'Escolha a data principal' }}
            </p>
        </div>
    </section>

    <section class="bg-surface-container-low py-section-gap">
        <div class="mx-auto max-w-2xl rounded-xl bg-surface-container-lowest p-10 shadow-sm md:p-14">
            <x-public.editable-text tag="p" :site="$site" :editable="$editable" column="message" :value="$site->message" :default="$site->typeCopy('message')" class="block whitespace-pre-wrap break-words font-headline-sm text-headline-sm italic leading-relaxed text-primary" />
            <x-public.editable-text tag="p" :site="$site" :editable="$editable" column="people_names" :value="$site->peopleLabel()" :default="$site->typeCopy('people')" class="mt-8 block text-right font-label-md text-label-md uppercase tracking-widest text-on-surface-variant" />
        </div>
    </section>

    <x-public.timeline :site="$site" :editable="$editable" variant="alternado" />
    <x-public.gallery :site="$site" :editable="$editable" variant="grade" />
    <x-public.counter :site="$site" :editable="$editable" variant="linha" />
    <x-public.share-actions :site="$site" />
    <x-ui.footer />
</div>
