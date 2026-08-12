@props(['site', 'editable' => false])

<div class="bg-surface-container-low">
    <section class="flex min-h-screen items-center justify-center px-margin-mobile py-section-gap">
        <div class="w-full max-w-2xl border border-primary/30 bg-surface-container-lowest p-10 text-center shadow-[0px_24px_60px_rgba(45,45,45,0.10)] md:p-16">
            <div class="group/cover relative mx-auto mb-10 h-48 w-48 overflow-hidden rounded-full border-4 border-primary-container">
                <div role="img" aria-label="{{ $site->title }}" style="background-image: url('{{ $site->coverImageUrl() }}')" class="retro-parallax h-full w-full"></div>
                @if ($editable)
                    <div x-on:click="document.getElementById('background_image')?.click()" class="absolute inset-0 flex cursor-pointer items-center justify-center bg-black/50 opacity-0 transition-opacity group-hover/cover:opacity-100">
                        <span class="material-symbols-outlined text-white">photo_camera</span>
                    </div>
                @endif
            </div>

            <span class="mb-6 block font-label-md text-label-md uppercase tracking-[0.4em] text-primary">Convite</span>
            <x-public.editable-text tag="h1" :site="$site" :editable="$editable" column="title" :value="$site->title" default="Parabéns!" class="mb-6 block font-display-lg text-display-lg-mobile text-on-surface md:text-display-lg" />

            <div class="mx-auto mb-8 h-px w-24 bg-primary"></div>

            <p class="mb-2 font-label-md text-label-md uppercase tracking-widest text-on-surface-variant">
                {{ $site->main_date ? $site->main_date->translatedFormat('d \d\e F \d\e Y') : 'Escolha a data principal' }}
            </p>
            <x-public.editable-text tag="p" :site="$site" :editable="$editable" column="people_names" :value="$site->peopleLabel()" :default="$site->typeCopy('people')" class="mb-8 block font-headline-sm text-headline-sm text-primary" />
            <x-public.editable-text tag="p" :site="$site" :editable="$editable" column="message" :value="$site->message" :default="$site->typeCopy('message')" class="block whitespace-pre-wrap break-words font-body-lg text-body-lg text-on-surface-variant" />
        </div>
    </section>

    <x-public.gallery :site="$site" :editable="$editable" variant="grade" />
    <x-public.timeline :site="$site" :editable="$editable" variant="alternado" />
    <x-public.share-actions :site="$site" />
    <x-ui.footer />
</div>
