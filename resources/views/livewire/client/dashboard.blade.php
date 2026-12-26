<main class="retro-container py-8 md:py-12">
    <header class="mb-6 flex flex-col gap-5 md:flex-row md:items-end md:justify-between">
        <div class="min-w-0">
            <h1 class="font-title text-title break-words">Bem-vindo, {{ auth()->user()?->shortName() }}</h1>
            <p class="mt-2 max-w-prose text-ink-2">Suas páginas, os rascunhos e os links prontos para compartilhar.</p>
        </div>

        <x-ui.button href="{{ route('pages.create') }}" class="w-full shrink-0 md:w-auto">
            <span class="material-symbols-outlined" aria-hidden="true">add</span>
            Criar nova página
        </x-ui.button>
    </header>

    <dl class="mb-6 grid grid-cols-3 divide-x border-y md:mb-8">
        @foreach (['Páginas' => $total, 'Ativas' => $active, 'Pendentes' => $pending] as $label => $count)
            <div class="flex flex-col-reverse px-3 py-3 first:pl-0 md:flex-row-reverse md:items-baseline md:justify-end md:gap-3 md:px-6 md:py-4">
                <dt class="text-small text-ink-2 md:text-base">{{ $label }}</dt>
                <dd class="font-mono text-subtitle font-medium text-ink">{{ $count }}</dd>
            </div>
        @endforeach
    </dl>

    @if (session('status'))
        <x-ui.notice tone="success" class="mb-6">{{ session('status') }}</x-ui.notice>
    @endif

    @error('delete')
        <x-ui.notice tone="danger" class="mb-6">{{ $message }}</x-ui.notice>
    @enderror

    @if ($total > 0)
        <div class="mb-6 grid gap-3 lg:grid-cols-[minmax(0,20rem)_minmax(0,1fr)] lg:items-center lg:gap-6">
            <input
                type="search"
                wire:model.live.debounce.400ms="search"
                placeholder="Procurar pelo título"
                class="field-control"
                aria-label="Procurar página pelo título"
            >

            <div class="chips lg:mx-0 lg:px-1" role="group" aria-label="Filtrar e ordenar">
                @foreach (['todas' => 'Todas', 'rascunho' => 'Rascunhos', 'pendente' => 'Pendentes', 'ativa' => 'Ativas', 'paga' => 'Pagas'] as $key => $label)
                    <button type="button" wire:click="setFilter('{{ $key }}')" class="chip" aria-pressed="{{ $filter === $key ? 'true' : 'false' }}">{{ $label }}</button>
                @endforeach

                <button type="button" wire:click="toggleSort" class="chip lg:ml-auto" title="Inverter a ordem">
                    <span class="material-symbols-outlined" aria-hidden="true">swap_vert</span>
                    {{ $sort === 'desc' ? 'Mais recentes' : 'Mais antigas' }}
                </button>
            </div>
        </div>
    @endif

    @if ($sites->isNotEmpty())
        <section aria-label="Suas páginas" class="grid gap-4 md:grid-cols-2 md:gap-6 xl:grid-cols-3">
            @foreach ($sites as $site)
                <x-client.page-card :site="$site" wire:key="site-{{ $site->id }}" />
            @endforeach
        </section>
    @elseif ($total > 0)
        <x-ui.empty title="Nenhuma página com esse filtro" icon="search_off">
            Tente outro título ou outra situação.

            <x-slot:action>
                <x-ui.button variant="secondary" wire:click="setFilter('todas')" x-on:click="$wire.search = ''">Ver todas</x-ui.button>
            </x-slot:action>
        </x-ui.empty>
    @else
        <x-ui.empty title="Sua primeira história começa aqui" icon="auto_stories">
            Crie uma página para uma data especial, uma amizade, um casal ou uma retrospectiva completa.

            <x-slot:action>
                <x-ui.button href="{{ route('pages.create') }}">Criar página</x-ui.button>
            </x-slot:action>
        </x-ui.empty>
    @endif

    <div class="mt-8">
        {{ $this->sites->links() }}
    </div>

    <x-ui.modal id="delete-site" wire="confirmingDelete" title="Excluir esta página?">
        <p class="text-ink-2">Não dá para desfazer. Fotos e textos vão junto.</p>

        <x-slot:actions>
            <x-ui.button variant="secondary" onclick="this.closest('dialog').close()">Cancelar</x-ui.button>
            <x-ui.button variant="danger" wire:click="deleteSite({{ (int) $confirmingDelete }})" target="deleteSite">Excluir</x-ui.button>
        </x-slot:actions>
    </x-ui.modal>

    <x-ui.modal id="choose-plan" wire="choosingPlanFor" title="Escolha um plano para publicar">
        <p class="mb-4 text-ink-2">A página vai para o ar assim que o pagamento é confirmado.</p>

        @if ($choosingPlanFor)
            <ul class="space-y-2">
                @foreach ($this->plans as $plan)
                    <li>
                        <a
                            href="{{ route('checkout', [$this->sites->firstWhere('id', $choosingPlanFor) ?? $choosingPlanFor, $plan]) }}"
                            wire:navigate
                            class="flex min-h-14 items-center justify-between gap-4 rounded-control border border-line bg-card px-4 py-3 hover:border-ink"
                        >
                            <span>
                                <span class="block font-semibold">{{ $plan->name }}</span>
                                <span class="block text-small text-ink-2">{{ $plan->photoLabel() }}</span>
                            </span>
                            <span class="font-mono font-medium whitespace-nowrap">{{ $plan->formattedPrice() }}</span>
                        </a>
                    </li>
                @endforeach
            </ul>
        @endif
    </x-ui.modal>
</main>
