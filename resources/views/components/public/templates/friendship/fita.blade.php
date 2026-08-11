@props(['site', 'editable' => false])

<div>
    <section class="relative overflow-hidden bg-on-surface py-section-gap text-white">
        <div class="retro-container flex flex-col items-center gap-6 text-center">
            <span class="font-label-md text-label-md uppercase tracking-[0.4em] text-primary-container">{{ $site->type->label() }}</span>
            <x-public.editable-text tag="h1" :site="$site" :editable="$editable" column="title" :value="$site->title" default="Nossa turma" class="block max-w-4xl font-display-lg text-display-lg-mobile md:text-display-lg" />
            <x-public.editable-text tag="p" :site="$site" :editable="$editable" column="people_names" :value="$site->peopleLabel()" :default="$site->typeCopy('people')" class="block font-body-lg text-body-lg text-primary-container" />
        </div>

        <div class="mt-16 grid gap-4 px-margin-mobile sm:grid-cols-2 lg:grid-cols-4">
            @foreach ($site->galleryTiles(8, $editable) as $foto)
                @if ($foto['url'] === '')
                    <button
                        type="button"
                        x-on:click="$dispatch('abrir-secao', { secao: 'galeria' })"
                        wire:click="pickPhoto('gallery', {{ $foto['slot'] }})"
                        class="flex aspect-square w-full cursor-pointer flex-col items-center justify-center gap-2 rounded-lg border-2 border-dashed border-white/40 text-white/70 transition-colors hover:border-primary-container hover:text-primary-container"
                        title="Adicionar foto nesta posição"
                    >
                        <span class="material-symbols-outlined text-4xl">add</span>
                        <span class="font-label-md text-label-md">Adicionar foto</span>
                    </button>
                @else
                    <div
                        role="img"
                        aria-label="{{ $foto['caption'] }}"
                        style="background-image: url('{{ $foto['url'] }}')"
                        @class(['retro-parallax aspect-square w-full rounded-lg', 'cursor-pointer' => $editable])
                        @if ($editable) wire:click="pickPhoto('gallery', {{ $foto['slot'] }})" title="Escolher a foto desta posição" @endif
                    ></div>
                @endif
            @endforeach
        </div>
    </section>

    <section class="retro-container py-section-gap text-center">
        <x-public.editable-text tag="p" :site="$site" :editable="$editable" column="message" :value="$site->message" :default="$site->typeCopy('message')" class="mx-auto block max-w-3xl whitespace-pre-wrap break-words font-headline-sm text-headline-sm italic text-primary" />
    </section>

    <x-public.timeline :site="$site" :editable="$editable" variant="lista" />
    <x-public.counter :site="$site" :editable="$editable" variant="linha" />
    <x-public.music-widget :site="$site" />
    <x-public.share-actions :site="$site" />
    <x-ui.footer />
</div>
