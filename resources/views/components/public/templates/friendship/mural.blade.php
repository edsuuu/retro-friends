@props(['site', 'editable' => false])

<div>
    <section class="bg-surface-container-low py-section-gap">
        <div class="retro-container grid gap-12 md:grid-cols-[1.2fr_1fr] md:items-center">
            <div class="group/cover relative overflow-hidden rounded-2xl">
                <div role="img" aria-label="{{ $site->title }}" style="background-image: url('{{ $site->coverImageUrl() }}')" class="retro-parallax h-[420px] w-full"></div>
                @if ($editable)
                    <button type="button" x-on:click="document.getElementById('background_image')?.click()" class="absolute right-6 top-6 inline-flex cursor-pointer items-center gap-2 rounded-full bg-black/60 px-4 py-2 font-label-md text-label-md text-white opacity-0 transition-opacity group-hover/cover:opacity-100">
                        <span class="material-symbols-outlined">photo_camera</span> Editar imagem
                    </button>
                @endif
            </div>

            <div class="flex flex-col gap-6">
                <x-public.editable-text tag="span" :site="$site" :editable="$editable" field="section.title" :default="$site->typeCopy('eyebrow')" class="block font-label-md text-label-md uppercase tracking-wider text-primary" />
                <x-public.editable-text tag="h1" :site="$site" :editable="$editable" column="title" :value="$site->title" default="Nossa turma" class="block font-display-lg text-display-lg-mobile text-on-surface md:text-display-lg" />

                <div class="flex flex-wrap gap-2">
                    @foreach ($site->people_names ?? ['Adicione os nomes'] as $person)
                        <span class="retro-chip">{{ $person }}</span>
                    @endforeach
                </div>

                <div class="rounded-xl bg-primary-container/40 p-6 shadow-sm">
                    <x-public.editable-text tag="p" :site="$site" :editable="$editable" column="message" :value="$site->message" :default="$site->typeCopy('message')" class="block whitespace-pre-wrap break-words font-headline-sm text-headline-sm italic text-on-primary-container" />
                </div>
            </div>
        </div>
    </section>

    <x-public.gallery :site="$site" :editable="$editable" variant="grade" />
    <x-public.counter :site="$site" :editable="$editable" variant="faixa" />
    <x-public.timeline :site="$site" :editable="$editable" variant="alternado" />
    <x-public.music-widget :site="$site" />
    <x-public.share-actions :site="$site" />
    <x-ui.footer />
</div>
