<main class="retro-container py-6 md:py-10">
    <header class="mb-6 md:mb-8">
        <x-ui.button variant="ghost" href="{{ route('tickets.index') }}" class="!px-0">
            <span class="material-symbols-outlined" aria-hidden="true">arrow_back</span>
            Meus chamados
        </x-ui.button>

        <div class="mt-2 flex flex-wrap items-center justify-between gap-3">
            <h1 class="min-w-0 font-title text-title [overflow-wrap:anywhere]">{{ $ticket->subject }}</h1>
            <x-ui.status-badge :status="$ticket->status" />
        </div>
    </header>

    <div class="grid gap-8 lg:grid-cols-12 lg:items-start lg:gap-10">
        <ol class="space-y-4 lg:col-span-7" aria-label="Conversa">
            @foreach ($messages as $message)
                <li @class([
                    'rounded-card border p-5',
                    'mr-6 bg-card sm:mr-12' => $message->from_admin,
                    'ml-6 bg-paper-2 sm:ml-12' => ! $message->from_admin,
                ])>
                    <p class="mb-1 text-small text-ink-2">
                        {{ $message->from_admin ? 'Equipe '.config('app.name') : $message->user->shortName() }},
                        {{ $message->created_at->format('d/m/Y H:i') }}
                    </p>
                    <p class="whitespace-pre-line [overflow-wrap:anywhere]">{{ $message->body }}</p>
                </li>
            @endforeach
        </ol>

        <div class="lg:sticky lg:top-6 lg:col-span-5">
            @if ($ticket->isClosed())
                <x-ui.notice>
                    Este chamado foi encerrado e não aceita novas respostas.
                    <a href="{{ route('tickets.index') }}" class="text-link" wire:navigate>Abrir outro chamado</a>
                </x-ui.notice>
            @else
                <x-ui.card>
                    <form wire:submit="reply" class="space-y-4">
                        <x-form.textarea id="body" label="Sua resposta" wire="body" rows="5" required placeholder="Escreva sua resposta para a nossa equipe." />
                        <x-ui.button type="submit" target="reply" class="w-full">Enviar resposta</x-ui.button>
                    </form>
                </x-ui.card>
            @endif
        </div>
    </div>
</main>
