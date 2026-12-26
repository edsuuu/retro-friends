<x-form.input id="title" label="Título da página" wire="title" live required maxlength="120" :placeholder="$this->placeholders['title']" />

<x-form.input
    id="people_names"
    label="Nomes das pessoas"
    wire="people_names"
    live
    maxlength="255"
    help_text="Separe os nomes com vírgula."
    :placeholder="$this->placeholders['people_names']"
/>

<x-form.textarea id="message" label="Mensagem" wire="message" live rows="5" maxlength="5000" :placeholder="$this->placeholders['message']" />

<x-form.file-upload
    id="background_image"
    wire="background_image"
    label="Imagem de fundo"
    description="Aparece atrás do topo da página."
    :error="$errors->first('background_image')"
    optional
    loading_message="Enviando a imagem de fundo..."
/>

@if ($this->previewSite->ownCoverUrl())
    <div class="flex items-center gap-4">
        <img src="{{ $this->previewSite->ownCoverUrl() }}" alt="Imagem de fundo atual" class="h-16 w-24 shrink-0 rounded-photo border object-cover">
        <p class="text-ink-2">Esta é a imagem em uso. Enviar outra troca a atual.</p>
    </div>
@endif

<x-form.choice wire:model.live="content.background_as_page" label="Usar a imagem como fundo da página inteira" />

<div>
    <label for="background_color" class="field-label">Cor de fundo da página <span class="font-normal text-ink-2">(opcional)</span></label>

    <div class="flex flex-wrap items-center gap-3">
        {{-- Sem cor escolhida o navegador mostraria preto; a chave refaz o campo quando a cor muda por fora.
             O WebKit pula o campo de cor no Tab: no teclado quem abre a paleta é o botão ao lado. --}}
        <input
            id="background_color"
            type="color"
            tabindex="-1"
            wire:key="cor-{{ $this->previewSite->backgroundColor() }}"
            wire:change="setText('background_color', $event.target.value)"
            value="{{ $this->previewSite->backgroundColor() ?: '#f5efe4' }}"
            class="h-12 w-20 cursor-pointer rounded-control border border-line bg-card p-1"
        >
        <x-ui.button variant="secondary" x-on:click="$el.previousElementSibling.click()">Escolher cor</x-ui.button>

        @if ($this->previewSite->backgroundColor() !== '')
            <x-ui.button variant="ghost" wire:click="setText('background_color', '')">Voltar à cor do modelo</x-ui.button>
        @else
            <span class="text-ink-2">Usando a cor do modelo.</span>
        @endif
    </div>
</div>
