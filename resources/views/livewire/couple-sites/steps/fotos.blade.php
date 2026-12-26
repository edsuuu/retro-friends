@if (is_null($this->remainingPhotos) || $this->remainingPhotos > 0)
    <x-form.file-upload
        id="photos"
        wire="photos"
        label="Enviar fotos"
        :description="is_null($site->plan) ? 'Escolha um plano para ver o limite de fotos.' : (is_null($this->remainingPhotos) ? 'Fotos ilimitadas no seu plano.' : 'Cabem mais '.$this->remainingPhotos.' no plano '.$site->plan->name.'.')"
        :error="$errors->first('photos') ?: $errors->first('photos.*')"
        multiple
        optional
        loading_message="Enviando as fotos..."
    />
@else
    <x-ui.notice tone="warning">
        Você usou as {{ $this->photoLimit }} fotos do plano {{ $site->plan?->name }}. Remova uma para liberar espaço.

        @unless ($isPublished)
            <button type="button" wire:click="goToStep('publicar')" class="text-link">Trocar de plano</button>
        @endunless
    </x-ui.notice>
@endif

@if ($site->photos->isNotEmpty())
    <section aria-labelledby="fotos-enviadas">
        <h3 id="fotos-enviadas" class="field-label">Fotos enviadas</h3>
        <p class="mb-3 text-small text-ink-2">Esta é a ordem usada quando você não escolhe a foto de um lugar.</p>

        <ol class="divide-y border-y">
            @foreach ($site->photos as $photo)
                <li class="flex items-center gap-2 py-2" wire:key="foto-{{ $photo->id }}">
                    <img src="{{ $photo->url() }}" alt="Foto {{ $loop->iteration }}" class="size-14 shrink-0 rounded-photo object-cover">
                    <span class="flex-1 pl-1 font-mono text-ink-2" aria-hidden="true">{{ $loop->iteration }}</span>
                    <x-ui.button variant="ghost" icon="arrow_upward" label="Subir a foto {{ $loop->iteration }}" wire:click="movePhoto({{ $photo->id }}, -1)" :disabled="$loop->first" />
                    <x-ui.button variant="ghost" icon="arrow_downward" label="Descer a foto {{ $loop->iteration }}" wire:click="movePhoto({{ $photo->id }}, 1)" :disabled="$loop->last" />
                    <x-ui.button
                        variant="ghost"
                        icon="delete"
                        label="Remover a foto {{ $loop->iteration }}"
                        class="!text-danger"
                        wire:click="askConfirm('deletePhoto', '{{ $photo->id }}', 'Remover esta foto?', 'Ela sai da galeria e de onde mais estiver usada.')"
                    />
                </li>
            @endforeach
        </ol>
    </section>
@endif

@if ($this->previewSite->sectionHidden('gallery'))
    <x-ui.notice>
        A galeria está escondida na página.
        <button type="button" wire:click="toggleSection('gallery')" class="text-link">Mostrar a galeria</button>
    </x-ui.notice>
@else
    <section aria-labelledby="lugares-da-galeria">
        <h3 id="lugares-da-galeria" class="field-label">Lugares da galeria</h3>
        <p class="mb-3 text-small text-ink-2">Toque em um lugar para escolher a foto dele e o recorte.</p>

        <div class="grid grid-cols-4 gap-2">
            @foreach ($this->previewSite->galleryTiles($gallerySlots, editable: true) as $tile)
                <button
                    type="button"
                    wire:key="lugar-{{ $tile['slot'] }}"
                    wire:click="pickPhoto('gallery', {{ $tile['slot'] }})"
                    aria-label="Escolher a foto do lugar {{ $loop->iteration }}"
                    class="slot-button"
                >
                    @if ($tile['url'] === '')
                        <span class="material-symbols-outlined" aria-hidden="true">add</span>
                    @else
                        <img src="{{ $tile['url'] }}" alt="" style="object-position: {{ $this->previewSite->sectionPhotoPosition('gallery', $tile['slot']) }}">
                    @endif
                    <span class="slot-number" aria-hidden="true">{{ $loop->iteration }}</span>
                </button>
            @endforeach
        </div>
    </section>

    <x-form.input
        id="gallery-eyebrow"
        label="Rótulo da galeria"
        maxlength="500"
        :value="$this->previewSite->text('gallery.eyebrow', $this->previewSite->typeCopy('gallery_eyebrow'))"
        wire:change="setText('gallery.eyebrow', $event.target.value)"
    />

    <x-form.input
        id="gallery-title"
        label="Título da galeria"
        maxlength="500"
        :value="$this->previewSite->text('gallery.title', $this->previewSite->typeCopy('gallery_title'))"
        wire:change="setText('gallery.title', $event.target.value)"
    />
@endif
