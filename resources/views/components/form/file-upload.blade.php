@props([
    'label' => 'Upload de arquivo',
    'description' => 'Máximo: 5MB',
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
        limite: {{ upload_max_kilobytes() }} * 1024,

        aceitar(arquivos) {
            this.erro = '';

            const grande = Array.from(arquivos).find((arquivo) => arquivo.size > this.limite);

            if (grande) {
                this.erro = 'Arquivo muito grande: ' + grande.name + ' (' + (grande.size / (1024 * 1024)).toFixed(1) + 'MB). Máximo: {{ round(upload_max_kilobytes() / 1024, 1) }}MB por arquivo.';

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
    <label for="{{ $campo ?? $attributes->get('id') ?? 'file-upload' }}" class="retro-label">
        {{ $label }}
        @if($attributes->get('optional'))
            <span class="text-on-surface-variant font-normal">(opcional)</span>
        @endif
    </label>

    @if($description)
        <p class="mb-3 text-sm text-on-surface-variant">{{ $description }}</p>
    @endif

    <label
        for="{{ $campo ?? $attributes->get('id') ?? 'file-upload' }}"
        x-on:dragover.prevent="arrastando = true"
        x-on:dragleave.prevent="arrastando = false"
        x-on:drop.prevent="soltar($event)"
        x-bind:class="arrastando ? 'border-primary bg-primary-container/20' : 'border-outline-variant/60 bg-surface-container-lowest hover:border-primary hover:bg-surface-container'"
        class="flex cursor-pointer flex-col items-center justify-center gap-2 rounded-xl border-2 border-dashed px-6 py-8 text-center transition-colors"
    >
        <span class="material-symbols-outlined text-3xl text-primary" x-text="arrastando ? 'file_download' : 'cloud_upload'">cloud_upload</span>

        <span class="font-label-md text-label-md text-on-surface">
            Clique para escolher ou arraste {{ $multiple ? 'as imagens' : 'a imagem' }} aqui
        </span>

        <span class="font-caption text-caption text-on-surface-variant">
            JPG, PNG, WEBP ou GIF até {{ round(upload_max_kilobytes() / 1024, 1) }}MB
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
            class="sr-only"
            x-on:change="if (! aceitar($el.files)) $el.value = ''"
        >
    </label>

    @if ($wire)
        {{-- Progresso real do upload, vindo dos eventos do Livewire. --}}
        <div x-cloak x-show="enviando" class="mt-3 space-y-2">
            <div class="flex items-center justify-between font-caption text-caption text-on-surface-variant">
                <span>{{ $loading_message }}</span>
                <span x-text="progresso + '%'"></span>
            </div>
            <div class="h-2 overflow-hidden rounded-full bg-surface-container-low">
                <div class="h-full rounded-full bg-primary transition-all duration-200" x-bind:style="`width: ${progresso}%`"></div>
            </div>
        </div>

        <div wire:loading wire:target="{{ $attributes->get('wire-change') ?: $wire }}" x-show="! enviando" class="mt-3 flex items-center gap-2 font-caption text-caption text-on-surface-variant">
            <span class="h-4 w-4 animate-spin rounded-full border-2 border-current border-r-transparent"></span>
            Processando...
        </div>
    @endif

    <p x-cloak x-show="erro" x-text="erro" class="mt-2 font-caption text-caption text-error"></p>

    {{-- Help Text --}}
    @if($help_text)
        <p class="mt-2 text-sm text-on-surface-variant">{{ $help_text }}</p>
    @endif

    {{-- Error Message --}}
    @if($error)
        <p class="mt-2 text-sm text-error">{{ $error }}</p>
    @endif
</div>
