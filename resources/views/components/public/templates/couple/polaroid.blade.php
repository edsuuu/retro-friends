@props(['site', 'editable' => false])

<div>
    <section class="bg-primary-container/40 py-section-gap">
        <div class="retro-container flex flex-col items-center gap-12">
            <div class="group/cover relative w-full max-w-md rotate-[-3deg] bg-white p-4 shadow-[0px_24px_60px_rgba(45,45,45,0.18)]">
                <div role="img" aria-label="{{ $site->title }}" style="background-image: url('{{ $site->coverImageUrl() }}')" class="retro-parallax h-[360px] w-full"></div>
                <x-public.editable-text tag="p" :site="$site" :editable="$editable" column="people_names" :value="$site->peopleLabel()" :default="$site->typeCopy('people')" class="mt-5 block break-words px-2 pb-2 text-center font-headline-sm text-headline-sm text-[#2d2d2d]" />
                @if ($editable)
                    <button type="button" x-on:click="document.getElementById('background_image')?.click()" class="absolute right-6 top-6 inline-flex cursor-pointer items-center gap-2 rounded-full bg-black/60 px-4 py-2 font-label-md text-label-md text-white opacity-0 transition-opacity group-hover/cover:opacity-100">
                        <span class="material-symbols-outlined">photo_camera</span> Editar imagem
                    </button>
                @endif
            </div>

            <x-public.editable-text tag="h1" :site="$site" :editable="$editable" column="title" :value="$site->title" default="Sua história" class="block max-w-3xl text-center font-display-lg text-display-lg-mobile text-on-primary-container md:text-display-lg" />
            <x-public.editable-text tag="p" :site="$site" :editable="$editable" column="message" :value="$site->message" :default="$site->typeCopy('message')" class="block max-w-2xl whitespace-pre-wrap break-words text-center font-body-lg text-body-lg text-on-surface-variant" />
        </div>
    </section>

    <x-public.counter :site="$site" :editable="$editable" variant="faixa" />
    <x-public.gallery :site="$site" :editable="$editable" variant="grade" />
    <x-public.timeline :site="$site" :editable="$editable" variant="lista" />
    <x-public.music-widget :site="$site" />
    <x-public.share-actions :site="$site" />
    <x-ui.footer />
</div>
