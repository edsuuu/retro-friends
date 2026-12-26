<main class="retro-container py-8 md:py-12">
    <header class="mb-6 flex flex-col gap-5 md:mb-8 md:flex-row md:items-end md:justify-between">
        <div>
            <h1 class="font-title text-title">Ajuda</h1>
            <p class="mt-2 max-w-prose text-ink-2">Abra um chamado e converse com a nossa equipe por aqui.</p>
        </div>

        @unless ($creating)
            <x-ui.button wire:click="startTicket" target="startTicket" class="w-full shrink-0 md:w-auto">
                <span class="material-symbols-outlined" aria-hidden="true">add</span>
                Abrir chamado
            </x-ui.button>
        @endunless
    </header>

    @if ($creating)
        <x-ui.card class="mb-8">
            <form wire:submit="create" class="max-w-3xl space-y-6">
                <x-form.input id="subject" label="Assunto" wire="subject" required placeholder="Ex.: Não consigo publicar minha página" />

                <x-form.textarea id="body" label="Mensagem" wire="body" rows="6" required placeholder="Conte o que aconteceu, com o máximo de detalhe que puder." />

                <div class="flex flex-col-reverse gap-3 sm:flex-row">
                    <x-ui.button variant="secondary" wire:click="cancelTicket">Cancelar</x-ui.button>
                    <x-ui.button type="submit" target="create">Enviar chamado</x-ui.button>
                </div>
            </form>
        </x-ui.card>
    @endif

    @if ($tickets->isNotEmpty())
        <ul class="space-y-3">
            @foreach ($tickets as $ticket)
                <li wire:key="chamado-{{ $ticket->id }}">
                    <a href="{{ route('tickets.show', $ticket) }}" wire:navigate class="card flex flex-col gap-2 !p-5 hover:border-ink sm:flex-row sm:items-center sm:justify-between sm:gap-6">
                        <span class="min-w-0">
                            <span class="block text-lg font-semibold [overflow-wrap:anywhere]">{{ $ticket->subject }}</span>
                            <span class="block text-ink-2">
                                {{ $ticket->messages_count }} {{ $ticket->messages_count === 1 ? 'mensagem' : 'mensagens' }}, aberto em {{ $ticket->created_at->format('d/m/Y H:i') }}
                            </span>
                        </span>

                        <span><x-ui.status-badge :status="$ticket->status" /></span>
                    </a>
                </li>
            @endforeach
        </ul>
    @elseif (! $creating)
        <x-ui.empty title="Nenhum chamado aberto" icon="support_agent">
            Ficou com dúvida ou algo não funcionou? Abra um chamado e a resposta chega aqui.
        </x-ui.empty>
    @endif
</main>
