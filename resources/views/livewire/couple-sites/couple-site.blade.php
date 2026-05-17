<main class="min-h-screen p-margin-mobile md:p-margin-desktop">
    <div class="w-full">
        <div class="mb-12">
            <span class="mb-4 block font-label-md text-label-md uppercase tracking-wider text-primary">{{ $this->mode === 'edit' ? 'Editar página' : 'Criar página' }}</span>
            <h1 class="mb-3 font-display-lg text-display-lg-mobile text-primary md:text-display-lg">{{ $this->mode === 'edit' ? 'Ajuste sua história' : 'Conte sua história' }}</h1>
            <p class="max-w-2xl font-body-lg text-body-lg text-on-surface-variant">Preencha os dados principais, escolha tema, adicione fotos e avance para uma prévia fiel da página pública.</p>
        </div>

        <form wire:submit="save" class="w-full">
            <section class="keepsake-card rounded-xl p-8 md:p-12">
                <div class="space-y-8">
                    <div>
                        <label class="eternize-label">Tipo da página <span class="text-error">*</span></label>
                        <div class="grid grid-cols-2 gap-3 sm:grid-cols-3 lg:grid-cols-4">
                            @foreach($types as $typeOption)
                                <label class="cursor-pointer rounded-lg border p-4 text-center font-label-md text-label-md transition-colors {{ $type === $typeOption->value ? 'border-primary bg-primary-container/20 text-primary' : 'border-outline-variant/30 text-on-surface-variant hover:border-primary-container' }}">
                                    <input type="radio" value="{{ $typeOption->value }}" wire:model.live="type" class="sr-only">
                                    {{ $typeOption->label() }}
                                </label>
                            @endforeach
                        </div>
                        @error('type') <p class="mt-2 text-sm text-error">{{ $message }}</p> @enderror
                    </div>

                    <x-form.input
                        id="title"
                        label="Título da página"
                        wire="title"
                        placeholder="{{ $this->placeholders['title'] }}"
                        required
                        class="font-headline-sm text-headline-sm"
                    />

                    <div class="grid gap-gutter md:grid-cols-2">
                        <x-form.input
                            id="people_names"
                            label="Nomes das pessoas"
                            wire="people_names"
                            placeholder="{{ $this->placeholders['people_names'] }}"
                            :required="$this->mode !== 'edit'"
                        />
                        <x-form.input
                            id="main_date"
                            label="Data principal"
                            wire="main_date"
                            type="text"
                            placeholder="dd/mm/aaaa"
                            :required="$this->mode !== 'edit'"
                            datepicker
                        />
                    </div>

                    <x-form.textarea
                        id="message"
                        label="Mensagem personalizada"
                        wire="message"
                        rows="5"
                        placeholder="{{ $this->placeholders['message'] }}"
                        :required="$this->mode !== 'edit'"
                    />

                    <x-form.file-upload
                        id="background_image"
                        wire="background_image"
                        label="Imagem de fundo"
                        description="Esta imagem será exibida como fundo da página. Máximo: 5MB"
                        optional
                        loading_message="Fazendo upload da imagem de fundo..."
                    />

                    @if($this->mode === 'edit')
                        <x-form.file-upload
                            id="photos"
                            wire="photos"
                            wire-change="uploadPhotosAutomatically"
                            label="Galeria de fotos"
                            description="As fotos que você enviar aparecerão na galeria abaixo desta seção (upload automático). Máximo: 5MB por foto"
                            multiple
                            optional
                            loading_message="Fazendo upload das fotos..."
                        />
                    @else
                        <x-form.file-upload
                            id="photos"
                            wire="photos"
                            label="Galeria de fotos"
                            description="Você pode enviar múltiplas fotos para criar uma galeria na página. Máximo: 5MB por foto"
                            multiple
                            optional
                            loading_message="Fazendo upload das fotos..."
                        />
                    @endif

                    <div>
                        <label class="eternize-label">Tema visual <span class="text-error">*</span></label>
                        <div class="grid gap-4 md:grid-cols-3">
                            @foreach($themes as $theme)
                                <label class="cursor-pointer overflow-hidden rounded-xl border transition-colors {{ (int) $theme_id === $theme->id ? 'border-primary bg-primary-container/10' : 'border-outline-variant/30 hover:border-primary-container' }}">
                                    <input type="radio" value="{{ $theme->id }}" wire:model.live="theme_id" class="sr-only">
                                    <div class="h-32 bg-surface-container">
                                        <img src="{{ $theme->preview_image ?: 'https://images.unsplash.com/photo-1519741497674-611481863552?auto=format&fit=crop&w=600&q=80' }}" alt="{{ $theme->name }}" class="h-full w-full object-cover">
                                    </div>
                                    <div class="p-4">
                                        <p class="font-label-md text-label-md text-primary">{{ $theme->name }}</p>
                                        <p class="font-caption text-caption text-secondary">{{ $theme->category->label() }}</p>
                                    </div>
                                </label>
                            @endforeach
                        </div>
                        @error('theme_id') <p class="mt-2 text-sm text-error">{{ $message }}</p> @enderror
                    </div>

                    <div class="grid gap-gutter md:grid-cols-2">
                        <x-form.input
                            id="music_url"
                            label="Música/link"
                            wire="music_url"
                            placeholder="https://spotify.com/..."
                            :required="$this->mode !== 'edit'"
                        />
                        <x-form.input
                            id="slug"
                            label="Slug da URL"
                            wire="slug"
                            placeholder="{{ $this->placeholders['slug'] }}"
                            required
                        />
                    </div>

                    @if($this->isEditing && $site->photos && count($site->photos) > 0)
                        <div>
                            <h3 class="mb-4 font-headline-sm text-headline-sm text-primary">Galeria de fotos</h3>
                            <div class="grid gap-3 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4">
                                @foreach($site->photos as $photo)
                                    <div class="group relative overflow-hidden rounded-lg border border-outline-variant/30 bg-surface-container">
                                        <img src="{{ $photo->url() }}" alt="Foto da galeria" class="h-24 w-full object-cover">
                                        <div class="absolute inset-0 flex items-center justify-center bg-black/50 opacity-0 transition-opacity group-hover:opacity-100">
                                            <button
                                                wire:click="deletePhoto({{ $photo->id }})"
                                                wire:loading.attr="disabled"
                                                type="button"
                                                class="flex cursor-pointer items-center gap-1 rounded-lg bg-error px-3 py-2 font-label-md text-label-md text-on-error hover:bg-error/90 disabled:opacity-50 disabled:cursor-not-allowed"
                                            >
                                                <span wire:loading.remove class="material-symbols-outlined text-lg">delete</span>
                                                <span wire:loading class="h-4 w-4 animate-spin rounded-full border-2 border-current border-r-transparent"></span>
                                                <span>{{ __('Remover') }}</span>
                                            </button>
                                        </div>
                                        <p class="absolute bottom-0 left-0 right-0 bg-black/50 p-1 text-center text-xs text-white">{{ $photo->id }}</p>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endif

                    <div class="flex flex-col justify-between gap-4 border-t border-outline-variant/20 pt-8 md:flex-row md:items-center">
                        <a href="{{ route('dashboard') }}" class="cursor-pointer font-label-md text-label-md text-secondary hover:text-primary" wire:navigate>Voltar</a>
                        <div class="flex gap-3">
                            @if($this->isEditing)
                                <x-ui.button variant="secondary" href="{{ route('pages.preview', $site) }}" class="cursor-pointer">Pré-visualizar</x-ui.button>
                            @endif
                            <x-ui.button type="submit" wire:loading.attr="disabled" class="cursor-pointer">
                                <div wire:loading.remove class="flex items-center gap-2">
                                    <span>{{ $this->mode === 'edit' ? 'Salvar alterações' : 'Continuar para preview' }}</span>
                                    <span class="material-symbols-outlined">arrow_forward</span>
                                </div>
                                <div wire:loading class="flex items-center gap-2">
                                    <span class="h-5 w-5 animate-spin rounded-full border-2 border-current border-r-transparent"></span>
                                    <span>{{ $this->mode === 'edit' ? 'Salvando...' : 'Processando...' }}</span>
                                </div>
                            </x-ui.button>
                        </div>
                    </div>
                </div>
            </section>
        </form>
    </div>
</main>
