@props([
    'label' => 'Upload de arquivo',
    'description' => null,
    'wire' => null,
    'multiple' => false,
    'accept' => 'image/*',
    'loading_message' => 'Fazendo upload...',
    'help_text' => null,
    'error' => null,
    'campo' => null,
])

<div
    x-data="{
        enviando: false,
        progresso: 0,
        erro: '',
        arrastando: false,
        limite: {{ config('uploads.max_kilobytes') }} * 1024,

        aceitar(arquivos) {
            this.erro = '';

            const grande = Array.from(arquivos).find((arquivo) => arquivo.size > this.limite);

            if (grande) {
                this.erro = 'Arquivo muito grande: ' + grande.name + ' (' + (grande.size / (1024 * 1024)).toFixed(1) + 'MB). Máximo: {{ config('uploads.max_megabytes') }}MB por arquivo.';

                return false;
            }

            return true;
        },

        soltar(evento) {
            this.arrastando = false;

            const imagens = Array.from(evento.dataTransfer.files).filter((arquivo) => arquivo.type.startsWith('image/'));

            if (imagens.length === 0 || ! this.aceitar(imagens)) {
                return;
            }

            // O input é quem o Livewire observa: preencho os arquivos soltos nele e aviso a mudança.
            const pacote = new DataTransfer();
            imagens.forEach((arquivo) => pacote.items.add(arquivo));

            this.$refs.campo.files = pacote.files;
            this.$refs.campo.dispatchEvent(new Event('change', { bubbles: true }));
        },
    }"
    x-on:livewire-upload-start="enviando = true; progresso = 0; erro = ''"
    x-on:livewire-upload-finish="enviando = false; progresso = 100"
    x-on:livewire-upload-cancel="enviando = false"
    x-on:livewire-upload-error="enviando = false; erro = 'Não foi possível enviar. Confira o tamanho do arquivo e tente de novo.'"
    x-on:livewire-upload-progress="progresso = $event.detail.progress"
>
    <label for="{{ $campo ?? $attributes->get('id') ?? 'file-upload' }}" class="field-label">
        {{ $label }}
        @if($attributes->get('optional'))
            <span class="font-normal text-ink-2">(opcional)</span>
        @endif
    </label>

    @if($description)
        <p class="mb-3 text-small text-ink-2">{{ $description }}</p>
    @endif

    <label
        for="{{ $campo ?? $attributes->get('id') ?? 'file-upload' }}"
        x-on:dragover.prevent="arrastando = true"
        x-on:dragleave.prevent="arrastando = false"
        x-on:drop.prevent="soltar($event)"
        x-bind:class="arrastando && 'field-drop-over'"
        @class(['field-drop relative', 'field-locked' => $attributes->get('disabled')])
    >
        <x-ui.icon name="cloud_upload" class="!text-3xl text-stamp" x-show="! arrastando" />
        <x-ui.icon name="download" class="!text-3xl text-stamp" x-show="arrastando" x-cloak />

        <span class="text-base font-semibold text-ink">
            Escolher {{ $multiple ? 'fotos' : 'foto' }}
            <span class="hidden font-normal pointer-fine:inline">ou arrastar para cá</span>
        </span>

        <span class="text-small text-ink-2">
            JPG, PNG, WEBP ou GIF até {{ config('uploads.max_megabytes') }}MB
        </span>

        <input
            id="{{ $campo ?? $attributes->get('id') ?? 'file-upload' }}"
            x-ref="campo"
            @if($wire)
                wire:model="{{ $wire }}"
                @if($attributes->get('wire-change'))
                    wire:change="{{ $attributes->get('wire-change') }}"
                @endif
            @endif
            type="file"
            accept="{{ $accept }}"
            @if($multiple) multiple @endif
            {{ $attributes->except(['id', 'optional', 'wire-change', 'class']) }}
            class="absolute inset-0 h-full w-full cursor-pointer opacity-0"
            x-on:change="if (! aceitar($el.files)) $el.value = ''"
        >
    </label>

    @if ($wire)
        {{-- Progresso real do upload, vindo dos eventos do Livewire. --}}
        <div x-cloak x-show="enviando" class="mt-3 space-y-2">
            <div class="flex items-center justify-between text-small text-ink-2">
                <span>{{ $loading_message }}</span>
                <span x-text="progresso + '%'"></span>
            </div>
            <div class="h-2 overflow-hidden rounded-full bg-paper-2">
                <div class="h-full rounded-full bg-stamp transition-all" x-bind:style="`width: ${progresso}%`"></div>
            </div>
        </div>

        <div wire:loading wire:target="{{ $attributes->get('wire-change') ?: $wire }}" x-show="! enviando" class="mt-3 flex items-center gap-2 text-small text-ink-2">
            <span class="spinner" aria-hidden="true"></span>
            Processando...
        </div>
    @endif

    <p x-cloak x-show="erro" x-text="erro" class="field-error" role="alert"></p>

    @if($help_text)
        <p class="field-help">{{ $help_text }}</p>
    @endif

    @if($error)
        <p class="field-error" role="alert">{{ $error }}</p>
    @endif
</div>
