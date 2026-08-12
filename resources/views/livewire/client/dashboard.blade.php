<main class="min-h-screen p-margin-mobile md:p-margin-desktop">
    <header class="mb-12 flex flex-col justify-between gap-6 md:flex-row md:items-end">
        <div>
            <h1 class="mb-2 break-words font-display-lg text-display-lg-mobile text-primary md:text-display-lg">Bem-vindo, {{ auth()->user()?->shortName() }}</h1>
            <p class="max-w-xl font-body-lg text-body-lg text-on-surface-variant">Aqui estão suas páginas criadas, rascunhos e links prontos para compartilhar.</p>
        </div>
        <div class="flex w-full shrink-0 flex-col gap-2 sm:flex-row md:w-auto">
            <x-ui.button variant="secondary" href="{{ route('tickets.index') }}" class="w-full justify-center md:w-auto">
                <span class="material-symbols-outlined">support_agent</span>
                Meus chamados
            </x-ui.button>
            <x-ui.button href="{{ route('pages.create') }}" class="w-full justify-center md:w-auto">
                <span class="material-symbols-outlined">add</span>
                Criar nova página
            </x-ui.button>
        </div>
    </header>

    <section class="mb-12 grid grid-cols-3 gap-3 md:gap-gutter">
        <div class="keepsake-card rounded-xl p-4 md:p-gutter">
            <p class="font-caption text-caption uppercase tracking-wider text-secondary md:font-label-md md:text-label-md">Total de páginas</p>
            <p class="font-display-lg text-headline-sm text-primary md:text-headline-md">{{ $total }}</p>
        </div>
        <div class="keepsake-card rounded-xl p-4 md:p-gutter">
            <p class="font-caption text-caption uppercase tracking-wider text-secondary md:font-label-md md:text-label-md">Ativas</p>
            <p class="font-display-lg text-headline-sm text-primary md:text-headline-md">{{ $active }}</p>
        </div>
        <div class="keepsake-card rounded-xl p-4 md:p-gutter">
            <p class="font-caption text-caption uppercase tracking-wider text-secondary md:font-label-md md:text-label-md">Pendentes</p>
            <p class="font-display-lg text-headline-sm text-primary md:text-headline-md">{{ $pending }}</p>
        </div>
    </section>

    @if (session('status'))
        <div class="mb-4 rounded-lg bg-primary-container/30 p-3 text-center font-body-md text-body-md text-on-primary-container">{{ session('status') }}</div>
    @endif

    @error('delete')
        <div class="mb-4 rounded-lg bg-error-container p-3 text-center font-body-md text-body-md text-error">{{ $message }}</div>
    @enderror

    <div class="mb-4 flex flex-col gap-3 lg:flex-row lg:items-center lg:justify-between">
        <div class="retro-field max-w-sm flex-1">
            <input
                type="search"
                wire:model.live.debounce.400ms="search"
                placeholder="Procurar pelo título"
                class="retro-input"
                aria-label="Procurar página pelo título"
            >
        </div>

        <div class="flex flex-wrap items-center gap-2">
            @foreach (['todas' => 'Todas', 'rascunho' => 'Rascunhos', 'pendente' => 'Pendentes', 'ativa' => 'Ativas', 'paga' => 'Pagas'] as $chave => $rotulo)
                <button
                    type="button"
                    wire:click="setFilter('{{ $chave }}')"
                    title="Mostrar apenas: {{ $rotulo }}"
                    @class([
                        'cursor-pointer rounded-full border px-3 py-1.5 font-caption text-caption transition-colors',
                        'border-primary bg-primary-container/25 text-primary' => $filter === $chave,
                        'border-outline-variant/40 text-on-surface-variant hover:border-primary-container' => $filter !== $chave,
                    ])
                >{{ $rotulo }}</button>
            @endforeach

            <button
                type="button"
                wire:click="toggleSort"
                title="{{ $sort === 'desc' ? 'Ordenando das mais novas para as mais antigas' : 'Ordenando das mais antigas para as mais novas' }}"
                class="inline-flex cursor-pointer items-center gap-1 rounded-full border border-outline-variant/40 px-3 py-1.5 font-caption text-caption text-on-surface-variant hover:border-primary-container"
            >
                <span class="material-symbols-outlined !text-[14px]">{{ $sort === 'desc' ? 'arrow_downward' : 'arrow_upward' }}</span>
                {{ $sort === 'desc' ? 'Mais recentes' : 'Mais antigas' }}
            </button>

        </div>
    </div>

    <section class="flex flex-col gap-4">
        @forelse($sites as $site)
            <x-client.page-card :site="$site" wire:key="site-{{ $site->id }}" />
        @empty
            <div class="keepsake-card col-span-full rounded-2xl border-dashed p-8 text-center md:p-16">
                <span class="material-symbols-outlined mb-4 text-5xl text-primary">auto_stories</span>
                <h2 class="mb-3 font-headline-sm text-headline-sm text-primary md:font-headline-md md:text-headline-md">Sua primeira história começa aqui</h2>
                <p class="mx-auto mb-8 max-w-xl font-body-md text-body-md text-on-surface-variant">Crie uma página para uma data especial, uma amizade, um casal ou uma retrospectiva completa.</p>
                <x-ui.button href="{{ route('pages.create') }}">Criar página</x-ui.button>
            </div>
        @endforelse
    </section>

    <div class="mt-8">
        {{ $this->sites->links() }}
    </div>

    {{-- Excluir: modal central em vez do confirm do navegador --}}
    @if ($confirmingDelete)
        <div class="fixed inset-0 z-50 flex items-center justify-center px-margin-mobile" wire:key="modal-excluir" x-data="{ init() { document.body.style.overflow = 'hidden' }, destroy() { document.body.style.overflow = '' } }">
            <div class="absolute inset-0 bg-black/50" wire:click="$set('confirmingDelete', null)"></div>

            <div class="relative w-full max-w-md rounded-xl bg-surface-container-lowest p-8 text-center shadow-2xl">
                <span class="material-symbols-outlined mb-4 text-5xl text-error">delete</span>
                <h2 class="mb-2 font-headline-sm text-headline-sm text-on-surface">Excluir esta página?</h2>
                <p class="mb-8 font-body-md text-body-md text-on-surface-variant">Não dá para desfazer. Fotos e textos vão junto.</p>

                <div class="flex flex-col-reverse gap-3 sm:flex-row">
                    <x-ui.button variant="secondary" type="button" wire:click="$set('confirmingDelete', null)" class="flex-1 justify-center">Cancelar</x-ui.button>
                    <x-ui.button variant="danger" type="button" wire:click="deleteSite({{ $confirmingDelete }})" class="flex-1 justify-center">Excluir</x-ui.button>
                </div>
            </div>
        </div>
    @endif

    {{-- Cadeado: escolher plano e seguir para o pagamento --}}
    @if ($choosingPlanFor)
        <div class="fixed inset-0 z-50 flex items-center justify-center px-margin-mobile" wire:key="modal-plano" x-data="{ init() { document.body.style.overflow = 'hidden' }, destroy() { document.body.style.overflow = '' } }">
            <div class="absolute inset-0 bg-black/50" wire:click="$set('choosingPlanFor', null)"></div>

            <div class="relative w-full max-w-lg rounded-xl bg-surface-container-lowest p-8 shadow-2xl">
                <h2 class="mb-2 font-headline-sm text-headline-sm text-on-surface">Escolha um plano para publicar</h2>
                <p class="mb-6 font-body-md text-body-md text-on-surface-variant">A página fica no ar assim que o pagamento é confirmado.</p>

                <div class="space-y-3">
                    @foreach ($this->plans as $plan)
                        <a
                            href="{{ route('checkout', [$this->sites->firstWhere('id', $choosingPlanFor) ?? $choosingPlanFor, $plan]) }}"
                            wire:navigate
                            title="Continuar com o plano {{ $plan->name }}"
                            class="flex cursor-pointer items-center justify-between gap-4 rounded-lg border border-outline-variant/30 p-4 transition-colors hover:border-primary"
                        >
                            <span>
                                <span class="block font-label-md text-label-md text-on-surface">{{ $plan->name }}</span>
                                <span class="block font-caption text-caption text-on-surface-variant">{{ $plan->photoLabel() }}</span>
                            </span>
                            <span class="font-headline-sm text-headline-sm text-primary">{{ $plan->formattedPrice() }}</span>
                        </a>
                    @endforeach
                </div>

                <button type="button" wire:click="$set('choosingPlanFor', null)" class="mt-6 w-full cursor-pointer font-label-md text-label-md text-secondary hover:text-primary">Agora não</button>
            </div>
        </div>
    @endif
</main>
