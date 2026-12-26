<fieldset>
    <legend class="field-label">O que aparece na página</legend>

    <div class="space-y-2">
        @foreach (['counter' => 'Contador de tempo', 'gallery' => 'Galeria de fotos', 'timeline' => 'Linha do tempo'] as $section => $sectionLabel)
            <x-form.choice
                wire:key="secao-{{ $section }}"
                wire:click="toggleSection('{{ $section }}')"
                x-effect="$el.checked = $wire.content.hide__{{ $section }} !== '1'"
                :checked="! $this->previewSite->sectionHidden($section)"
                :label="$sectionLabel"
            />
        @endforeach
    </div>

    <p class="field-help">O que você esconder continua guardado.</p>
</fieldset>

@unless ($this->previewSite->sectionHidden('counter'))
    <section class="space-y-6 border-t pt-6" aria-labelledby="contador">
        <h3 id="contador" class="font-title text-subtitle">Contador</h3>

        <x-form.input id="main_date" label="Data principal" wire="main_date" live type="date" help_text="O contador soma o tempo a partir desta data." />

        <x-form.input
            id="counter-eyebrow"
            label="Rótulo do contador"
            maxlength="500"
            :value="$this->previewSite->text('counter.eyebrow', $this->previewSite->typeCopy('counter_eyebrow'))"
            wire:change="setText('counter.eyebrow', $event.target.value)"
        />
    </section>
@endunless

@unless ($this->previewSite->sectionHidden('timeline'))
    <section class="space-y-6 border-t pt-6" aria-labelledby="linha-do-tempo">
        <h3 id="linha-do-tempo" class="font-title text-subtitle">Linha do tempo</h3>

        <x-form.input
            id="timeline-title"
            label="Título da linha do tempo"
            maxlength="500"
            :value="$this->previewSite->text('timeline.title', $this->previewSite->typeCopy('timeline_title'))"
            wire:change="setText('timeline.title', $event.target.value)"
        />

        @foreach ($this->previewSite->timelineItems() as $index => $item)
            <fieldset class="space-y-4 rounded-control border border-line p-4" wire:key="capitulo-{{ $index }}">
                <legend class="px-1 font-semibold">Capítulo {{ $index + 1 }}</legend>

                <x-form.input id="timeline-{{ $index }}-date" label="Quando" maxlength="500" placeholder="Em branco, usa a data principal" :value="$item['date']" wire:change="setText('timeline.{{ $index }}.date', $event.target.value)" />
                <x-form.input id="timeline-{{ $index }}-title" label="Título" maxlength="500" :value="$item['title']" wire:change="setText('timeline.{{ $index }}.title', $event.target.value)" />
                <x-form.textarea id="timeline-{{ $index }}-body" label="O que aconteceu" rows="3" maxlength="500" :value="$item['body']" wire:change="setText('timeline.{{ $index }}.body', $event.target.value)" />

                <div class="flex items-center gap-2">
                    <x-ui.button variant="secondary" wire:click="pickPhoto('timeline', {{ $index }})" class="flex-1">
                        <span class="material-symbols-outlined" aria-hidden="true">image</span>
                        Escolher a foto
                    </x-ui.button>

                    <x-ui.button
                        variant="ghost"
                        icon="delete"
                        label="Remover o capítulo {{ $index + 1 }}"
                        class="!text-danger"
                        wire:click="askConfirm('removeTimelineItem', '{{ $index }}', 'Remover este capítulo?', 'O texto e a foto ligada a ele saem da linha do tempo.')"
                    />
                </div>
            </fieldset>
        @endforeach

        <x-ui.input-error for="timeline" />

        @if ($this->previewSite->canAddTimelineItem())
            <x-ui.button variant="secondary" wire:click="addTimelineItem" target="addTimelineItem" class="w-full">
                <span class="material-symbols-outlined" aria-hidden="true">add</span>
                Adicionar capítulo
                @unless (is_null($this->photoLimit))
                    <span class="font-mono text-small font-normal">{{ count($this->previewSite->timelineItems()) }} de {{ $this->photoLimit }}</span>
                @endunless
            </x-ui.button>
        @else
            <x-ui.notice tone="warning">
                Você chegou aos {{ $this->photoLimit }} capítulos do plano {{ $site->plan?->name }}.

                @unless ($isPublished)
                    <button type="button" wire:click="goToStep('publicar')" class="text-link">Trocar de plano</button>
                @endunless
            </x-ui.notice>
        @endif
    </section>
@endunless
