{{-- Foto da capa preenchendo o espaço que o modelo der. No editor ganha o botão de trocar. --}}
@props(['site', 'editable' => false])

<div {{ $attributes->class(['relative overflow-hidden', 'photo-slot' => $editable]) }}>
    <div role="img" aria-label="{{ $site->title }}" class="retro-parallax absolute inset-0" style="background-image: url('{{ $site->coverImageUrl() }}')"></div>

    {{ $slot }}

    @if ($editable)
        <button type="button" class="photo-action absolute top-3 right-3 z-20" x-on:click="document.getElementById('background_image')?.click()">
            <span class="material-symbols-outlined" aria-hidden="true">photo_camera</span>
            Trocar capa
        </button>
    @endif
</div>
