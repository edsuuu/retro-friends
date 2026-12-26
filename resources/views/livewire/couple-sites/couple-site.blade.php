<main
    class="editor"
    x-data="{
        preview: false,
        top: 0,
        toggle() {
            const top = this.top;

            this.top = window.scrollY;
            this.preview = ! this.preview;

            this.$nextTick(() => {
                window.scrollTo(0, top);
                window.dispatchEvent(new Event('resize'));
            });
        },
    }"
    x-bind:data-preview="preview"
>
    {{-- novalidate: quem valida é o Livewire, com a mensagem ao lado do campo. focusin: o Safari deixa atrás da
         barra de baixo o campo que já aparecia pela metade. --}}
    <form
        id="editor-form"
        class="editor-form"
        wire:submit="{{ $nextAction ?? 'save' }}"
        x-on:focusin="$event.target.scrollIntoView({ block: 'nearest' })"
        novalidate
    >
        <header>
            <p class="flex items-center justify-between gap-3">
                <span class="truncate font-medium text-ink-2">{{ $title ?: 'Rascunho sem título' }}</span>
                <x-ui.status-badge :status="$site->status" class="shrink-0" />
            </p>

            <x-ui.steps class="mt-4" :steps="$steps" :current="$position" action="goToStep" label="Etapas da página" />

            <h1 class="mt-6 font-title text-title">{{ $stepNames[$step] }}</h1>
        </header>

        @if (session('status'))
            <x-ui.notice tone="success">{{ session('status') }}</x-ui.notice>
        @endif

        @foreach (['save', 'delete'] as $failure)
            @error($failure)
                <x-ui.notice tone="danger">{{ $message }}</x-ui.notice>
            @enderror
        @endforeach

        @include('livewire.couple-sites.steps.'.$step)
    </form>

    <div class="editor-bar">
        <x-ui.button
            variant="secondary"
            wire:click="{{ $backAction }}"
            :target="$backAction"
            x-bind:hidden="preview"
        >Voltar</x-ui.button>

        <x-ui.button variant="secondary" x-on:click="toggle()" class="lg:hidden">
            <span x-text="preview ? 'Voltar a editar' : 'Ver página'">Ver página</span>
        </x-ui.button>

        @if ($nextAction)
            <x-ui.button type="submit" form="editor-form" :target="$nextAction" x-bind:hidden="preview">Continuar</x-ui.button>
        @elseif ($isPublished)
            <x-ui.button type="submit" form="editor-form" target="save" x-bind:hidden="preview">Salvar</x-ui.button>
        @else
            <x-ui.button variant="secondary" wire:click="saveDraft" target="saveDraft" x-bind:hidden="preview">Salvar</x-ui.button>
        @endif
    </div>

    <section class="editor-page" aria-label="Página">
        <x-public.template-preview :site="$this->previewSite" editable />
    </section>

    <x-ui.modal id="confirm-action" wire="confirming" :title="$confirming['title'] ?? 'Remover?'">
        <p class="text-ink-2">{{ $confirming['message'] ?? '' }}</p>

        <x-slot:actions>
            <x-ui.button variant="secondary" onclick="this.closest('dialog').close()">Cancelar</x-ui.button>
            <x-ui.button variant="danger" wire:click="confirmAction" target="confirmAction">Remover</x-ui.button>
        </x-slot:actions>
    </x-ui.modal>

    <x-ui.modal id="payment-modal" wire="showPaymentModal" title="Página salva">
        <p class="text-ink-2">Para publicar a página e liberar o link, falta o pagamento. Quer pagar agora?</p>

        <x-slot:actions>
            <x-ui.button variant="secondary" wire:click="keepEditing">Continuar editando</x-ui.button>
            <x-ui.button wire:click="goToPayment" target="goToPayment">Ir para o pagamento</x-ui.button>
        </x-slot:actions>
    </x-ui.modal>

    <x-ui.modal id="photo-picker" wire="pickingSection" title="Escolher a foto deste lugar" class="sm:max-w-2xl">
        @if ($pickingSection)
            <div class="space-y-6">
                @if ($site->photos->isEmpty())
                    <p class="text-ink-2">Nenhuma foto ainda. Envie abaixo e ela aparece aqui.</p>
                @else
                    <div class="grid max-h-[46dvh] grid-cols-3 gap-2 overflow-y-auto p-1 sm:grid-cols-5">
                        @foreach ($site->photos as $photo)
                            <button
                                type="button"
                                wire:key="escolher-{{ $photo->id }}"
                                wire:click="assignPhoto({{ $photo->id }})"
                                class="slot-button"
                                aria-label="Usar a foto {{ $loop->iteration }}"
                                aria-pressed="{{ $pickedPhotoId === $photo->id ? 'true' : 'false' }}"
                            >
                                <img src="{{ $photo->url() }}" alt="">
                            </button>
                        @endforeach
                    </div>
                @endif

                @if ($pickedPhotoId)
                    <div>
                        <p class="field-label">Recorte</p>
                        <p class="mb-3 text-small text-ink-2">Qual parte da foto não pode ser cortada?</p>

                        <div class="flex items-start gap-4">
                            <div class="grid shrink-0 grid-cols-3 gap-1">
                                @foreach ($photoPositions as $photoPosition => $photoPositionLabel)
                                    <button
                                        type="button"
                                        wire:key="recorte-{{ $loop->index }}"
                                        wire:click="setText('photos.{{ $pickingSection }}.{{ (int) $pickingIndex }}.pos', '{{ $photoPosition }}')"
                                        class="crop-button"
                                        aria-label="{{ $photoPositionLabel }}"
                                        title="{{ $photoPositionLabel }}"
                                        aria-pressed="{{ $this->previewSite->sectionPhotoPosition($pickingSection, (int) $pickingIndex) === $photoPosition ? 'true' : 'false' }}"
                                    ></button>
                                @endforeach
                            </div>

                            <img
                                src="{{ $this->previewSite->sectionPhotoUrl($pickingSection, (int) $pickingIndex) }}"
                                alt="Como a foto fica no lugar"
                                class="aspect-square w-32 min-w-0 rounded-photo border object-cover"
                                style="object-position: {{ $this->previewSite->sectionPhotoPosition($pickingSection, (int) $pickingIndex) }}"
                            >
                        </div>
                    </div>
                @endif

                @if (is_null($this->remainingPhotos) || $this->remainingPhotos > 0)
                    <x-form.file-upload
                        id="photos-modal"
                        wire="photos"
                        :label="$site->photos->isEmpty() ? 'Enviar fotos' : 'Enviar outra foto'"
                        :error="$errors->first('photos') ?: $errors->first('photos.*')"
                        multiple
                        loading_message="Enviando..."
                    />
                @else
                    <p class="text-ink-2">Você já usou as {{ $this->photoLimit }} fotos do plano {{ $site->plan?->name }}. Remova uma na etapa Fotos para enviar outra.</p>
                @endif
            </div>
        @endif
    </x-ui.modal>
</main>
