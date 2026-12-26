<main class="retro-container py-8 md:py-12">
    <header class="mb-8 max-w-prose">
        <h1 class="font-title text-title">Nova página</h1>
        <p class="mt-2 text-ink-2">Escolha o tipo e dê um título. O modelo, as fotos e os textos vêm depois, e nada vai para o ar antes de você publicar.</p>
    </header>

    <form wire:submit="save" class="grid gap-8 lg:grid-cols-12 lg:gap-12">
        <fieldset class="lg:col-span-7">
            <legend class="field-label">Tipo da página</legend>

            <div class="grid grid-cols-2 gap-3 sm:gap-4">
                @foreach ($types as $typeOption)
                    <label class="type-card">
                        <input type="radio" name="type" value="{{ $typeOption['value'] }}" wire:model="type">
                        <img src="{{ $typeOption['image'] }}" alt="" class="aspect-[4/3] w-full rounded-photo object-cover">
                        <span class="block px-1 pt-2 pb-1 font-semibold">{{ $typeOption['label'] }}</span>
                    </label>
                @endforeach
            </div>

            <x-ui.input-error for="type" />
        </fieldset>

        <div class="space-y-6 lg:col-span-5">
            <x-form.input
                id="title"
                label="Título da página"
                wire="title"
                maxlength="120"
                placeholder="Ex.: Dez anos de amizade"
                help_text="Aparece no topo da página. Dá para mudar quando quiser."
                required
            />

            @error('save')
                <x-ui.notice tone="danger">{{ $message }}</x-ui.notice>
            @enderror

            <x-ui.button type="submit" target="save" class="w-full">Criar rascunho</x-ui.button>
        </div>
    </form>
</main>
