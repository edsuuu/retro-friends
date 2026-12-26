{{-- Tela cheia das fotos. Fica dentro de um x-data="lightbox([...])", junto com os botões que a abrem. --}}
@props(['site'])

<x-ui.modal
    id="fotos-{{ Str::slug($site->templateComponent(), dictionary: ['.' => '-']) }}"
    title="Fotos"
    x-ref="dialog"
    class="sm:max-w-5xl"
    x-on:keydown.arrow-right="go(1)"
    x-on:keydown.arrow-left="go(-1)"
>
    <img x-ref="photo" x-bind:src="current" x-bind:alt="`Foto ${index + 1}`" class="mx-auto max-h-[62dvh] w-full rounded-photo object-contain">

    <div class="mt-4 flex items-center justify-between gap-3">
        <x-ui.button variant="secondary" icon="chevron_left" label="Foto anterior" x-on:click="go(-1)" />
        <p class="font-mono" aria-live="polite"><span x-text="index + 1"></span> de <span x-text="images.length"></span></p>
        <x-ui.button variant="secondary" icon="chevron_right" label="Próxima foto" x-on:click="go(1)" />
    </div>
</x-ui.modal>
