<main class="min-h-screen p-margin-mobile md:p-margin-desktop">
    <header class="mb-10 flex flex-col gap-4 md:flex-row md:items-end md:justify-between">
        <div>
            <h1 class="mb-2 font-display-lg text-display-lg-mobile text-primary md:text-display-lg">Ajuda</h1>
            <p class="font-body-lg text-body-lg text-on-surface-variant">Abra um chamado e converse com a nossa equipe por aqui.</p>
        </div>

        @unless($creating)
            <x-ui.button type="button" wire:click="startTicket" class="w-full shrink-0 md:w-auto">
                Abrir chamado
                <span class="material-symbols-outlined">add</span>
            </x-ui.button>
        @endunless
    </header>

    @if($creating)
        <section class="keepsake-card mb-8 rounded-xl p-gutter">
            <form wire:submit="create" class="flex flex-col gap-4">
                <x-form.input id="subject" label="Assunto" wire="subject" required
                              placeholder="Ex.: Não consigo publicar minha página"/>

                <x-form.textarea id="body" label="Mensagem" wire="body" rows="6" required
                                 placeholder="Conte o que aconteceu, com o máximo de detalhe que puder."/>

                <div class="flex flex-col gap-2 sm:flex-row">
                    <x-ui.button variant="secondary" type="button" wire:click="cancelTicket" class="flex-1 justify-center">
                        Cancelar
                    </x-ui.button>
                    <x-ui.button type="submit" wire:loading.attr="disabled" class="flex-1 justify-center">
                        <span wire:loading.remove wire:target="create">Enviar chamado</span>
                        <span wire:loading wire:target="create">Enviando...</span>
                    </x-ui.button>
                </div>
            </form>
        </section>
    @endif

    <section class="keepsake-card overflow-hidden rounded-xl">
        <div class="overflow-x-auto">
            <table class="w-full text-left">
                <thead class="bg-surface-container-low font-label-md text-label-md uppercase tracking-wider text-secondary">
                    <tr>
                        <th class="px-gutter py-4">Assunto</th>
                        <th class="px-gutter py-4">Status</th>
                        <th class="px-gutter py-4">Mensagens</th>
                        <th class="px-gutter py-4">Aberto em</th>
                        <th class="px-gutter py-4"></th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-outline-variant/10">
                    @forelse($tickets as $ticket)
                        <tr>
                            <td class="px-gutter py-4 font-body-md text-body-md text-on-surface">{{ $ticket->subject }}</td>
                            <td class="px-gutter py-4"><x-ui.status-badge :status="$ticket->status"/></td>
                            <td class="px-gutter py-4 font-body-md text-body-md text-on-surface-variant">{{ $ticket->messages_count }}</td>
                            <td class="px-gutter py-4 font-caption text-caption text-secondary">{{ $ticket->created_at->format('d/m/Y H:i') }}</td>
                            <td class="px-gutter py-4 text-right">
                                <a href="{{ route('tickets.show', $ticket) }}" class="font-label-md text-label-md text-primary hover:underline" wire:navigate>
                                    Ver conversa
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-gutter py-12 text-center font-body-md text-body-md text-on-surface-variant">
                                Você ainda não abriu nenhum chamado.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
</main>
