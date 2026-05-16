<div>
    <div class="mb-12">
        <span class="mb-4 block font-label-md text-label-md uppercase tracking-wider text-primary">{{ $mode === 'edit' ? 'Editar página' : 'Criar página' }}</span>
        <h1 class="mb-3 font-display-lg text-display-lg-mobile text-primary md:text-display-lg">{{ $mode === 'edit' ? 'Ajuste sua história' : 'Conte sua história' }}</h1>
        <p class="max-w-2xl font-body-lg text-body-lg text-on-surface-variant">Preencha os dados principais, escolha tema, adicione fotos e avance para uma prévia fiel da página pública.</p>
    </div>

    <form wire:submit="save" class="grid gap-gutter lg:grid-cols-12">
        <aside class="lg:col-span-4">
            <div class="keepsake-card rounded-xl p-8 lg:sticky lg:top-8">
                <h2 class="mb-6 font-headline-sm text-headline-sm text-primary">Etapas</h2>
                <div class="space-y-4">
                    @foreach(['Tipo da página', 'Conteúdo', 'Fotos', 'Tema', 'Link'] as $step)
                        <div class="flex items-center gap-3 font-label-md text-label-md text-on-surface-variant">
                            <span class="flex h-8 w-8 items-center justify-center rounded-full bg-primary-container text-on-primary-container">{{ $loop->iteration }}</span>
                            {{ $step }}
                        </div>
                    @endforeach
                </div>
            </div>
        </aside>

        <section class="keepsake-card rounded-xl p-8 md:p-12 lg:col-span-8">
            <div class="space-y-8">
                <div>
                    <label class="eternize-label">Tipo da página <span class="text-error">*</span></label>
                    <div class="grid grid-cols-2 gap-3 sm:grid-cols-3 lg:grid-cols-5">
                        @foreach($types as $typeOption)
                            <label class="cursor-pointer rounded-lg border p-4 text-center font-label-md text-label-md transition-colors {{ $type === $typeOption->value ? 'border-primary bg-primary-container/20 text-primary' : 'border-outline-variant/30 text-on-surface-variant hover:border-primary-container' }}">
                                <input type="radio" value="{{ $typeOption->value }}" wire:model.live="type" class="sr-only">
                                {{ $typeOption->label() }}
                            </label>
                        @endforeach
                    </div>
                    @error('type') <p class="mt-2 text-sm text-error">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="title" class="eternize-label">Título da página <span class="text-error">*</span></label>
                    <input id="title" wire:model="title" required class="eternize-input font-headline-sm text-headline-sm" placeholder="Ex.: Ana & Gabriel, Retrospectiva 2026">
                    @error('title') <p class="mt-2 text-sm text-error">{{ $message }}</p> @enderror
                </div>

                <div class="grid gap-gutter md:grid-cols-2">
                    <div>
                        <label for="people_names" class="eternize-label">Nomes das pessoas <span class="text-error">*</span></label>
                        <input id="people_names" wire:model="people_names" required class="eternize-input" placeholder="Ana, Gabriel">
                        @error('people_names') <p class="mt-2 text-sm text-error">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label for="main_date" class="eternize-label">Data principal <span class="text-error">*</span></label>
                        <input id="main_date" x-datepicker wire:model="main_date" type="text" required class="eternize-input cursor-pointer" placeholder="dd/mm/aaaa" autocomplete="off">
                        @error('main_date') <p class="mt-2 text-sm text-error">{{ $message }}</p> @enderror
                    </div>
                </div>

                <div>
                    <label for="message" class="eternize-label">Mensagem personalizada <span class="text-error">*</span></label>
                    <textarea id="message" wire:model="message" rows="5" required class="eternize-input resize-none" placeholder="Escreva a mensagem que vai aparecer na página..."></textarea>
                    @error('message') <p class="mt-2 text-sm text-error">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="photos" class="eternize-label">Upload de fotos <span class="text-on-surface-variant font-normal">(opcional)</span></label>
                    <input id="photos" wire:model="photos" type="file" multiple class="block w-full cursor-pointer rounded-lg border border-dashed border-outline-variant/50 bg-surface-container-lowest p-6 font-body-md text-body-md">
                    @error('photos.*') <p class="mt-2 text-sm text-error">{{ $message }}</p> @enderror
                </div>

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
                    <div>
                        <label for="music_url" class="eternize-label">Música/link <span class="text-error">*</span></label>
                        <input id="music_url" wire:model="music_url" required class="eternize-input" placeholder="https://spotify.com/...">
                        @error('music_url') <p class="mt-2 text-sm text-error">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label for="slug" class="eternize-label">Slug da URL <span class="text-error">*</span></label>
                        <input id="slug" wire:model="slug" required class="eternize-input" placeholder="nossa-historia">
                        @error('slug') <p class="mt-2 text-sm text-error">{{ $message }}</p> @enderror
                    </div>
                </div>

                <div class="flex flex-col justify-between gap-4 border-t border-outline-variant/20 pt-8 md:flex-row md:items-center">
                    <a href="{{ route('dashboard') }}" class="font-label-md text-label-md text-secondary hover:text-primary" wire:navigate>Voltar</a>
                    <div class="flex gap-3">
                        @if($mode === 'edit')
                            <x-ui.button variant="secondary" href="{{ route('pages.preview', $site) }}">Pré-visualizar</x-ui.button>
                        @endif
                        <x-ui.button type="submit">
                            {{ $mode === 'edit' ? 'Salvar alterações' : 'Continuar para preview' }}
                            <span class="material-symbols-outlined">arrow_forward</span>
                        </x-ui.button>
                    </div>
                </div>
            </div>
        </section>
    </form>
</div>
