@section('title', 'Modelo '.$name.', '.$typeLabel)

<div>
    <main>
        <div class="border-b bg-card">
            <div class="retro-container flex flex-col gap-3 py-4 md:flex-row md:items-center md:justify-between">
                <p><strong class="font-semibold">Exemplo do modelo {{ $name }}.</strong> <span class="text-ink-2">Textos, data e imagens são de demonstração.</span></p>

                <div class="flex flex-wrap gap-3 md:shrink-0 md:flex-nowrap">
                    <x-ui.button variant="secondary" href="{{ route('templates.index') }}" class="max-sm:flex-1">Todos os modelos</x-ui.button>
                    <x-ui.button href="{{ route('dashboard') }}" class="max-sm:flex-1">Criar minha página</x-ui.button>
                </div>
            </div>
        </div>

        <x-public.template-preview :site="$site" />

        <nav aria-label="Outros modelos" class="border-t bg-card">
            <div class="retro-container flex flex-col gap-4 py-8 md:flex-row md:items-center md:justify-between">
                <p class="font-title text-subtitle">Outros modelos de {{ mb_strtolower($typeLabel) }}</p>

                <div class="flex flex-wrap gap-3">
                    @foreach ($others as $template => $otherName)
                        <x-ui.button variant="secondary" href="{{ route('templates.show', [$site->type->value, $template]) }}">{{ $otherName }}</x-ui.button>
                    @endforeach
                </div>
            </div>
        </nav>
    </main>

    <x-ui.footer />
</div>
