<main class="relative min-h-screen" x-data="{ editor: window.matchMedia('(min-width: 1024px)').matches }">
    {{-- O template ocupa a página inteira; no desktop o padding abre espaço para a gaveta não cobrir nada. --}}
    <div class="min-h-screen transition-[padding] duration-300" x-bind:class="editor && 'lg:pr-[30rem]'">
        <x-public.template-preview :site="$this->previewSite" editable/>
    </div>

    <button
            type="button"
            x-cloak
            x-show="! editor"
            x-on:click="editor = true"
            x-transition.opacity
            class="retro-btn retro-btn-primary fixed bottom-[calc(var(--tabbar)+1rem)] right-6 z-40 cursor-pointer !rounded-full shadow-lg"
    >
        <span class="material-symbols-outlined">edit</span>
        Editar
    </button>

    @if ($confirming)
        {{-- Trava a rolagem do fundo enquanto o modal está aberto; a calha reservada no html evita o pulo lateral. --}}
        <div class="fixed inset-0 z-[70] flex items-center justify-center px-margin-mobile" wire:key="confirmacao"
             x-data="{ init() { document.body.style.overflow = 'hidden' }, destroy() { document.body.style.overflow = '' } }">
            <div class="absolute inset-0 bg-black/50" wire:click="$set('confirming', null)"></div>

            <div class="relative w-full max-w-md rounded-xl bg-surface-container-lowest p-8 text-center shadow-2xl">
                <span class="material-symbols-outlined mb-4 text-5xl text-error">delete</span>
                <h2 class="mb-2 font-headline-sm text-headline-sm text-on-surface">{{ $confirming['title'] }}</h2>
                <p class="mb-8 font-body-md text-body-md text-on-surface-variant">{{ $confirming['message'] }}</p>

                <div class="flex flex-col-reverse gap-3 sm:flex-row">
                    <x-ui.button variant="secondary" type="button" wire:click="$set('confirming', null)"
                                 class="flex-1 justify-center">Cancelar
                    </x-ui.button>
                    <x-ui.button variant="danger" type="button" wire:click="confirmAction"
                                 class="flex-1 justify-center">Remover
                    </x-ui.button>
                </div>
            </div>
        </div>
    @endif

    @if ($pickingSection)
        <div class="fixed inset-0 z-[60] flex items-center justify-center px-margin-mobile" wire:key="seletor-de-foto"
             x-data="{ init() { document.body.style.overflow = 'hidden' }, destroy() { document.body.style.overflow = '' } }">
            <div class="absolute inset-0 bg-black/60" wire:click="$set('pickingSection', null)"></div>

            <div
                    class="relative w-full max-w-2xl rounded-xl bg-surface-container-lowest p-6 shadow-2xl"
                    x-data="{ enviando: false, progresso: 0 }"
                    x-on:livewire-upload-start.window="enviando = true; progresso = 0"
                    x-on:livewire-upload-finish.window="enviando = false; progresso = 100"
                    x-on:livewire-upload-cancel.window="enviando = false"
                    x-on:livewire-upload-error.window="enviando = false"
                    x-on:livewire-upload-progress.window="progresso = $event.detail.progress"
            >
                <div class="mb-4 flex items-center justify-between gap-4">
                    <h2 class="font-headline-sm text-headline-sm text-on-surface">Escolher a foto desta posição</h2>
                    <button type="button" wire:click="$set('pickingSection', null)"
                            class="rounded-full p-2 text-on-surface-variant hover:bg-surface-container-high"
                            aria-label="Fechar">
                        <span class="material-symbols-outlined">close</span>
                    </button>
                </div>

                {{-- Galeria da página: sempre visível aqui, é dela que sai a escolha. --}}
                <div class="grid max-h-[46vh] grid-cols-3 gap-3 overflow-y-auto sm:grid-cols-4">
                    @forelse ($site?->photos ?? [] as $foto)
                        <button
                                type="button"
                                wire:click="assignPhoto({{ $foto->id }})"
                                wire:key="escolher-{{ $foto->id }}"
                                @class([
                                    'overflow-hidden rounded-lg border-2 transition-colors hover:border-primary',
                                    'border-primary' => $this->previewSite->sectionPhotoId($pickingSection, (int) $pickingIndex) === $foto->id,
                                    'border-transparent' => $this->previewSite->sectionPhotoId($pickingSection, (int) $pickingIndex) !== $foto->id,
                                ])
                                title="Usar esta foto"
                        >
                            <img src="{{ $foto->url() }}" alt="" class="aspect-square w-full object-cover">
                        </button>
                    @empty
                        <p class="col-span-full rounded-lg border border-dashed border-outline-variant/40 p-6 text-center font-body-md text-body-md text-on-surface-variant">
                            Nenhuma foto ainda. Envie abaixo e ela aparece aqui na hora.
                        </p>
                    @endforelse

                    {{-- Espaço da foto que está subindo, para a grade não "pular" no fim. --}}
                    <div x-cloak x-show="enviando"
                         class="flex aspect-square items-center justify-center rounded-lg border-2 border-dashed border-primary/40">
                        <span class="font-caption text-caption text-primary" x-text="progresso + '%'"></span>
                    </div>
                </div>

                <div x-cloak x-show="enviando" class="mt-4 space-y-2">
                    <div class="flex items-center justify-between font-caption text-caption text-on-surface-variant">
                        <span>Enviando a foto...</span>
                        <span x-text="progresso + '%'"></span>
                    </div>
                    <div class="h-2 overflow-hidden rounded-full bg-surface-container-low">
                        <div class="h-full rounded-full bg-primary transition-all duration-200"
                             x-bind:style="`width: ${progresso}%`"></div>
                    </div>
                </div>

                @if ($this->previewSite->sectionPhotoId($pickingSection, (int) $pickingIndex))
                    <div class="mt-4 border-t border-outline-variant/20 pt-4">
                        <p class="mb-2 font-caption text-caption text-on-surface-variant">Posição do recorte — use para
                            o rosto não ficar cortado.</p>

                        <div class="grid w-32 grid-cols-3 gap-1">
                            @foreach ($photoPositions as $posicao)
                                <button
                                        type="button"
                                        wire:click="setText('photos.{{ $pickingSection }}.{{ (int) $pickingIndex }}.pos', '{{ $posicao }}')"
                                        title="{{ $posicao }}"
                                        @class([
                                            'aspect-square rounded border transition-colors',
                                            'border-primary bg-primary-container/40' => $this->previewSite->sectionPhotoPosition($pickingSection, (int) $pickingIndex) === $posicao,
                                            'border-outline-variant/40 hover:border-primary-container' => $this->previewSite->sectionPhotoPosition($pickingSection, (int) $pickingIndex) !== $posicao,
                                        ])
                                ></button>
                            @endforeach
                        </div>
                    </div>
                @endif

                <div class="mt-4 border-t border-outline-variant/20 pt-4">
                    @if (is_null($this->remainingPhotos) || $this->remainingPhotos > 0)
                        <x-form.file-upload
                                id="photos-modal"
                                wire="photos"
                                label="Enviar nova foto"
                                description="{{ is_null($this->remainingPhotos) ? 'Fotos ilimitadas no seu plano.' : $this->remainingPhotos.' foto(s) restantes no plano '.($site?->plan?->name ?? 'atual').'.' }} Máximo: {{ $maxMegabytes }}MB por foto"
                                multiple
                                optional
                                loading_message="Enviando..."
                        />
                    @else
                        <p class="font-caption text-caption text-on-surface-variant">
                            Você já usou as {{ $this->photoLimit }} fotos do plano {{ $site?->plan?->name }}.
                            <button type="button" wire:click="$set('pickingSection', null)"
                                    x-on:click="$dispatch('abrir-secao', { secao: 'plano' })"
                                    class="text-primary hover:underline">Trocar de plano
                            </button>
                        </p>
                    @endif
                </div>
            </div>
        </div>
    @endif

    <div x-cloak x-show="editor" class="fixed inset-0 z-50 lg:pointer-events-none">
        <div
                x-show="editor"
                x-transition.opacity
                x-on:click="editor = false"
                class="absolute inset-0 bg-black/50 lg:hidden"
        ></div>

        <aside
                x-show="editor"
                x-transition:enter="transition ease-out duration-300"
                x-transition:enter-start="translate-x-full"
                x-transition:enter-end="translate-x-0"
                x-transition:leave="transition ease-in duration-200"
                x-transition:leave-start="translate-x-0"
                x-transition:leave-end="translate-x-full"
                class="pointer-events-auto absolute inset-y-0 right-0 flex w-full max-w-[30rem] flex-col border-l border-outline-variant/20 bg-surface-container-lowest shadow-2xl"
        >
            <header class="flex items-start justify-between gap-4 border-b border-outline-variant/20 px-6 py-5">
                <div>
                    <span class="block font-label-md text-label-md uppercase tracking-wider text-primary">{{ $this->mode === 'edit' ? 'Editar página' : 'Criar página' }}</span>
                    <h1 class="font-headline-sm text-headline-sm text-on-surface">{{ $this->mode === 'edit' ? 'Ajuste sua história' : 'Conte sua história' }}</h1>
                    <p class="mt-1 font-caption text-caption text-on-surface-variant">O template ao lado atualiza
                        enquanto você preenche.</p>
                </div>

                <div class="flex shrink-0 items-center gap-1">
                    @if ($this->isEditing)
                        <a
                                href="{{ route('pages.preview', $site) }}"
                                wire:navigate
                                class="rounded-full p-2 text-on-surface-variant hover:bg-surface-container-high hover:text-primary"
                                title="Abrir a prévia real"
                        >
                            <span class="material-symbols-outlined">open_in_new</span>
                        </a>
                    @endif

                    <button
                            type="button"
                            x-on:click="editor = false"
                            class="rounded-full p-2 text-on-surface-variant hover:bg-surface-container-high"
                            aria-label="Fechar editor"
                    >
                        <span class="material-symbols-outlined">close</span>
                    </button>
                </div>
            </header>

            {{-- novalidate: campo obrigatório dentro de seção fechada não é focável, e a validação
                 nativa aborta o submit em silêncio. Quem valida é o Livewire, que abre o erro no campo. --}}
            <form wire:submit="save" novalidate class="flex min-h-0 flex-1 flex-col">
                <div class="min-h-0 flex-1 space-y-4 overflow-y-auto px-6 py-6">
                    @if (session('status'))
                        <p class="rounded-lg bg-primary-container/30 p-3 text-center font-caption text-caption text-on-primary-container">{{ session('status') }}</p>
                    @endif

                    <x-editor.section id="plano" icon="workspace_premium" title="Plano">
                        @foreach ($this->plans as $plan)
                            <button
                                    type="button"
                                    wire:click="choosePlan({{ $plan->id }})"
                                    @class([
                                        'flex w-full items-center justify-between gap-4 rounded-lg border p-4 text-left transition-colors',
                                        'border-primary bg-primary-container/20' => $site?->plan_id === $plan->id,
                                        'border-outline-variant/30 hover:border-primary-container' => $site?->plan_id !== $plan->id,
                                    ])
                            >
                                <span>
                                    <span class="block font-label-md text-label-md text-on-surface">{{ $plan->name }}</span>
                                    <span class="block font-caption text-caption text-on-surface-variant">{{ $plan->photoLabel() }}</span>
                                </span>
                                <span class="font-label-md text-label-md text-primary">{{ $plan->formattedPrice() }}</span>
                            </button>
                        @endforeach
                    </x-editor.section>

                    <x-editor.section id="modelo" icon="dashboard_customize" title="Modelo" open>
                        @foreach ($templateGroups as $group)
                            <div>
                                <p class="mb-2 font-caption text-caption uppercase tracking-wider text-on-surface-variant">
                                    {{ $group['label'] }}
                                </p>
                                <div class="grid grid-cols-3 gap-2">
                                    @foreach ($group['templates'] as $chave => $nome)
                                        <button
                                                type="button"
                                                wire:click="setText('template', '{{ $group['type'] }}.{{ $chave }}')"
                                                @class([
                                                    'rounded-lg border p-2 text-center font-caption text-caption transition-colors',
                                                    'border-primary bg-primary-container/20 text-primary' => $this->previewSite->templateComponent() === 'public.templates.'.$group['type'].'.'.$chave,
                                                    'border-outline-variant/30 text-on-surface-variant hover:border-primary-container' => $this->previewSite->templateComponent() !== 'public.templates.'.$group['type'].'.'.$chave,
                                                ])
                                        >{{ $nome }}</button>
                                    @endforeach
                                </div>
                            </div>
                        @endforeach
                    </x-editor.section>

                    <x-editor.section id="capa" icon="wallpaper" title="Capa">
                        <div>
                            <label class="retro-label">Tipo da página <span class="text-error">*</span></label>
                            <div class="grid grid-cols-2 gap-2">
                                @foreach ($types as $typeOption)
                                    <label @class([
                                        'rounded-lg border p-3 text-center font-caption text-caption transition-colors',
                                        'border-primary bg-primary-container/20 text-primary' => $type === $typeOption->value,
                                        'border-outline-variant/30 text-on-surface-variant hover:border-primary-container' => $type !== $typeOption->value,
                                    ])>
                                        <input type="radio" value="{{ $typeOption->value }}" wire:model.live="type"
                                               class="sr-only">
                                        {{ $typeOption->label() }}
                                    </label>
                                @endforeach
                            </div>
                            @error('type') <p class="mt-2 text-sm text-error">{{ $message }}</p> @enderror
                        </div>

                        <x-form.input id="title" label="Título da página" wire="title" live required
                                      :placeholder="$this->placeholders['title']"/>
                        <x-form.input id="people_names" label="Nomes das pessoas" wire="people_names" live
                                      :placeholder="$this->placeholders['people_names']"
                                      :required="$this->mode !== 'edit'"/>

                        <x-form.file-upload
                                id="background_image"
                                wire="background_image"
                                label="Imagem de fundo"
                                description="Aparece atrás do topo da página. Máximo: {{ $maxMegabytes }}MB"
                                optional
                                loading_message="Enviando a imagem de fundo..."
                        />

                        <div class="flex items-center justify-between gap-4">
                            <label for="background_color" class="retro-label !mb-0">Cor de fundo da página</label>
                            <input id="background_color" type="color" wire:model.live="content.background_color"
                                   class="h-10 w-16 rounded border border-outline-variant/40 bg-transparent">
                        </div>

                        <label class="flex items-center gap-2 font-caption text-caption text-on-surface-variant">
                            <input type="checkbox" wire:model.live="content.background_as_page"
                                   class="h-3.5 w-3.5 rounded border-outline-variant text-primary focus:ring-primary-container">
                            Usar a imagem enviada como fundo da página inteira
                        </label>
                    </x-editor.section>

                    <x-editor.section id="mensagem" icon="chat_bubble" title="Mensagem">
                        <x-form.textarea id="message" label="Mensagem personalizada" wire="message" live rows="5"
                                         :placeholder="$this->placeholders['message']"
                                         :required="$this->mode !== 'edit'"/>
                    </x-editor.section>

                    <x-editor.section id="contador" icon="timer" title="Contador">
                        <x-form.input id="main_date" label="Data principal" wire="main_date" live type="text"
                                      placeholder="dd/mm/aaaa" :required="$this->mode !== 'edit'" datepicker/>

                        <div>
                            <label for="counter-eyebrow" class="retro-label">Rótulo do contador</label>
                            <div class="retro-field">
                                <input id="counter-eyebrow" type="text" class="retro-input"
                                       value="{{ $this->previewSite->text('counter.eyebrow', $this->previewSite->typeCopy('counter_eyebrow')) }}"
                                       wire:change="setText('counter.eyebrow', $event.target.value)">
                            </div>
                        </div>

                        <button type="button" wire:click="toggleSection('counter')"
                                class="font-caption text-caption text-error hover:underline">
                            {{ $this->previewSite->sectionHidden('counter') ? 'Mostrar o contador' : 'Remover o contador da página' }}
                        </button>
                    </x-editor.section>

                    <x-editor.section id="galeria" icon="photo_library" title="Galeria">
                        <div>
                            <label for="gallery-eyebrow" class="retro-label">Rótulo</label>
                            <div class="retro-field">
                                <input id="gallery-eyebrow" type="text" class="retro-input"
                                       value="{{ $this->previewSite->text('gallery.eyebrow', $this->previewSite->typeCopy('gallery_eyebrow')) }}"
                                       wire:change="setText('gallery.eyebrow', $event.target.value)">
                            </div>
                        </div>

                        <div>
                            <label for="gallery-title" class="retro-label">Título</label>
                            <div class="retro-field">
                                <input id="gallery-title" type="text" class="retro-input"
                                       value="{{ $this->previewSite->text('gallery.title', $this->previewSite->typeCopy('gallery_title')) }}"
                                       wire:change="setText('gallery.title', $event.target.value)">
                            </div>
                        </div>

                        @if (is_null($this->remainingPhotos) || $this->remainingPhotos > 0)
                            <x-form.file-upload
                                    id="photos"
                                    wire="photos"
                                    label="Enviar fotos"
                                    description="{{ is_null($this->remainingPhotos) ? 'Fotos ilimitadas no seu plano.' : $this->remainingPhotos.' foto(s) restantes no seu plano.' }} Máximo: {{ $maxMegabytes }}MB por foto"
                                    multiple
                                    optional
                                    loading_message="Enviando as fotos..."
                            />
                        @else
                            <div class="rounded-lg border border-dashed border-outline-variant/50 p-4 text-center">
                                <p class="font-caption text-caption text-on-surface-variant">
                                    Você usou as {{ $this->photoLimit }} fotos do plano {{ $site?->plan?->name }}.
                                    Remova uma para liberar espaço
                                    ou
                                    <button type="button" x-on:click="$dispatch('abrir-secao', { secao: 'plano' })"
                                            class="text-primary hover:underline">troque de plano
                                    </button>
                                    .
                                </p>
                            </div>
                        @endif

                        @if ($site?->photos->isNotEmpty())
                            <div class="space-y-2">
                                <p class="font-caption text-caption text-on-surface-variant">Ordem usada quando você não
                                    escolhe foto por posição.</p>

                                @foreach ($site->photos as $indice => $foto)
                                    <div class="flex items-center gap-3 rounded-lg border border-outline-variant/30 p-2"
                                         wire:key="foto-{{ $foto->id }}">
                                        <img src="{{ $foto->url() }}" alt=""
                                             class="h-12 w-12 shrink-0 rounded object-cover">
                                        <span class="flex-1 font-caption text-caption text-on-surface-variant">{{ $indice + 1 }}ª</span>
                                        <button type="button" wire:click="movePhoto({{ $foto->id }}, -1)"
                                                @disabled($loop->first) class="rounded-full p-1.5 text-on-surface-variant hover:bg-surface-container-high disabled:opacity-30"
                                                title="Subir"><span class="material-symbols-outlined text-[18px]">arrow_upward</span>
                                        </button>
                                        <button type="button" wire:click="movePhoto({{ $foto->id }}, 1)"
                                                @disabled($loop->last) class="rounded-full p-1.5 text-on-surface-variant hover:bg-surface-container-high disabled:opacity-30"
                                                title="Descer"><span class="material-symbols-outlined text-[18px]">arrow_downward</span>
                                        </button>
                                        <button type="button"
                                                wire:click="askConfirm('deletePhoto', '{{ $foto->id }}', 'Remover esta foto?', 'Ela sai da galeria e de onde mais estiver usada.')"
                                                class="rounded-full p-1.5 text-on-surface-variant hover:bg-error-container hover:text-error"
                                                title="Remover"><span class="material-symbols-outlined text-[18px]">delete</span>
                                        </button>
                                    </div>
                                @endforeach
                            </div>
                        @endif

                        <button type="button" wire:click="toggleSection('gallery')"
                                class="font-caption text-caption text-error hover:underline">
                            {{ $this->previewSite->sectionHidden('gallery') ? 'Mostrar a galeria' : 'Remover a galeria da página' }}
                        </button>
                    </x-editor.section>

                    <x-editor.section id="timeline" icon="timeline" title="Linha do tempo">
                        <div>
                            <label for="timeline-title" class="retro-label">Título</label>
                            <div class="retro-field">
                                <input id="timeline-title" type="text" class="retro-input"
                                       value="{{ $this->previewSite->text('timeline.title', $this->previewSite->typeCopy('timeline_title')) }}"
                                       wire:change="setText('timeline.title', $event.target.value)">
                            </div>
                        </div>

                        @foreach ($this->previewSite->timelineItems() as $indice => $item)
                            <div class="space-y-2 rounded-lg border border-outline-variant/30 p-3"
                                 wire:key="capitulo-{{ $indice }}">
                                <div class="flex items-center justify-between">
                                    <span class="font-caption text-caption uppercase tracking-wider text-primary">Capítulo {{ $indice + 1 }}</span>
                                    <button type="button"
                                            wire:click="askConfirm('removeTimelineItem', '{{ $indice }}', 'Remover este capítulo?', 'O texto e a foto ligada a ele saem da linha do tempo.')"
                                            class="rounded-full p-1.5 text-on-surface-variant hover:bg-error-container hover:text-error"
                                            title="Remover capítulo">
                                        <span class="material-symbols-outlined text-[18px]">delete</span>
                                    </button>
                                </div>

                                <div class="retro-field">
                                    <input id="timeline-{{ $indice }}-date" type="text" class="retro-input"
                                           placeholder="Data" value="{{ $item['date'] }}"
                                           wire:change="setText('timeline.{{ $indice }}.date', $event.target.value)">
                                </div>
                                <div class="retro-field">
                                    <input id="timeline-{{ $indice }}-title" type="text" class="retro-input"
                                           placeholder="Título" value="{{ $item['title'] }}"
                                           wire:change="setText('timeline.{{ $indice }}.title', $event.target.value)">
                                </div>
                                <div class="retro-field">
                                    <textarea id="timeline-{{ $indice }}-body" rows="2" class="retro-input resize-none"
                                              placeholder="Descrição"
                                              wire:change="setText('timeline.{{ $indice }}.body', $event.target.value)">{{ $item['body'] }}</textarea>
                                </div>

                                <button type="button" wire:click="pickPhoto('timeline', {{ $indice }})"
                                        class="inline-flex items-center gap-1 font-caption text-caption text-primary hover:underline">
                                    <span class="material-symbols-outlined text-[18px]">image</span>
                                    Escolher a foto deste capítulo
                                </button>
                            </div>
                        @endforeach

                        @error('timeline') <p class="font-caption text-caption text-error">{{ $message }}</p> @enderror

                        @if (is_null($this->photoLimit) || count($this->previewSite->timelineItems()) < $this->photoLimit)
                            <button type="button" wire:click="addTimelineItem"
                                    class="retro-btn retro-btn-secondary w-full justify-center">
                                <span class="material-symbols-outlined">add</span>
                                Adicionar capítulo
                                @unless (is_null($this->photoLimit))
                                    <span class="font-caption text-caption opacity-70">({{ count($this->previewSite->timelineItems()) }}/{{ $this->photoLimit }})</span>
                                @endunless
                            </button>
                        @else
                            <p class="rounded-lg border border-dashed border-outline-variant/50 p-3 text-center font-caption text-caption text-on-surface-variant">
                                Você chegou aos {{ $this->photoLimit }} capítulos do plano {{ $site?->plan?->name }}.
                                <button type="button" x-on:click="$dispatch('abrir-secao', { secao: 'plano' })"
                                        class="text-primary hover:underline">Trocar de plano
                                </button>
                            </p>
                        @endif

                        <button type="button" wire:click="toggleSection('timeline')"
                                class="font-caption text-caption text-error hover:underline">
                            {{ $this->previewSite->sectionHidden('timeline') ? 'Mostrar a linha do tempo' : 'Remover a linha do tempo da página' }}
                        </button>
                    </x-editor.section>

                    <x-editor.section id="extras" icon="tune" title="Extras">
                        <x-form.input id="music_url" label="Música/link" wire="music_url"
                                      placeholder="https://spotify.com/..." :required="$this->mode !== 'edit'"/>

                        <div>
                            <x-form.input id="slug" label="Endereço da página" wire="slug" live
                                          :placeholder="$this->placeholders['slug']" required/>
                            <p class="mt-2 font-caption text-caption text-on-surface-variant">
                                Sua página vai ficar em
                                <span class="break-all text-primary">{{ $this->publicUrlPreview }}</span>
                            </p>
                        </div>
                    </x-editor.section>
                </div>
                <div class="border-t border-outline-variant/20 px-6 py-4">
                    @error('save')
                    <p class="mb-3 font-caption text-caption text-error">{{ $message }}</p>
                    @enderror

                    <div class="flex flex-col gap-2 sm:flex-row">
                        {{-- Página paga já está no ar: rascunho não faz sentido, o que salvar aparece na hora. --}}
                        @unless($site?->isPubliclyVisible())
                            <x-ui.button
                                    variant="secondary"
                                    type="button"
                                    wire:click="saveDraft"
                                    wire:loading.attr="disabled"
                                    class="flex-1 justify-center"
                                    title="Guarda o que já está preenchido, sem exigir campo nenhum"
                            >
                                <span wire:loading.remove wire:target="saveDraft">Salvar rascunho</span>
                                <span wire:loading wire:target="saveDraft">Salvando...</span>
                            </x-ui.button>
                        @endunless

                        <x-ui.button type="submit" wire:loading.attr="disabled" class="flex-1 justify-center"
                                     title="Confere os campos obrigatórios e salva a página">
                            <span wire:loading.remove wire:target="save" class="flex items-center gap-2">
                                Salvar página
                                <span class="material-symbols-outlined">check</span>
                            </span>
                            <span wire:loading wire:target="save" class="flex items-center gap-2">
                                <span class="h-5 w-5 animate-spin rounded-full border-2 border-current border-r-transparent"></span>
                                Salvando...
                            </span>
                        </x-ui.button>
                    </div>

                    <p class="mt-2 text-center font-caption text-caption text-on-surface-variant">
                        @if($site?->isPubliclyVisible())
                            A página já está no ar: o que você salvar aparece na hora para quem abrir o link.
                        @else
                            O rascunho aceita campos vazios; salvar a página confere os obrigatórios.
                        @endif
                    </p>
                </div>
            </form>

            {{-- Fora do <form>: botão aqui dentro dispararia o submit junto com a ação. --}}
            <flux:modal name="payment-redirect-modal" class="max-w-md md:min-w-md" wire:model="showPaymentModal">
                <div class="space-y-6">
                    <div class="flex flex-col items-center space-y-4 text-center">
                        <div class="rounded-full bg-primary-fixed/20 p-4 text-primary">
                            <span class="material-symbols-outlined text-4xl">task_alt</span>
                        </div>

                        <div class="space-y-2">
                            <h3 class="font-headline-sm text-headline-sm text-primary">Página salva com sucesso</h3>
                            <p class="font-body-md text-body-md text-on-surface-variant">
                                Para publicar a página e liberar o link de compartilhamento é necessário concluir o pagamento. Deseja prosseguir agora?
                            </p>
                        </div>
                    </div>

                    <div class="flex flex-col gap-2 sm:flex-row-reverse">
                        <x-ui.button type="button" wire:click="goToPayment" target="goToPayment" class="flex-1 justify-center">
                            Prosseguir para o pagamento
                        </x-ui.button>

                        <x-ui.button type="button" variant="secondary" wire:click="keepEditing" class="flex-1 justify-center">
                            Continuar editando
                        </x-ui.button>
                    </div>
                </div>
            </flux:modal>
        </aside>
    </div>
</main>
