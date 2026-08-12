<main class="min-h-screen p-margin-mobile md:p-margin-desktop">
    <header class="mb-8">
        <a href="{{ route('tickets.index') }}" class="mb-4 inline-flex items-center gap-1 font-label-md text-label-md text-primary hover:underline" wire:navigate>
            <span class="material-symbols-outlined text-[18px]">arrow_back</span>
            Meus chamados
        </a>

        <div class="flex flex-col gap-3 md:flex-row md:items-center md:justify-between">
            <h1 class="font-display-lg text-display-lg-mobile text-primary md:text-display-lg">{{ $ticket->subject }}</h1>
            <x-ui.status-badge :status="$ticket->status"/>
        </div>
    </header>

    <section class="keepsake-card mb-6 flex flex-col gap-4 rounded-xl p-gutter">
        @foreach($messages as $message)
            <div @class([
                'flex flex-col gap-1 rounded-xl border p-4',
                'border-primary-container/40 bg-primary-container/20' => $message->from_admin,
                'border-outline-variant/20 bg-surface-container-low' => ! $message->from_admin,
            ])>
                <span class="font-caption text-caption text-secondary">
                    {{ $message->from_admin ? 'Equipe ' . config('app.name') : $message->user->shortName() }}
                    · {{ $message->created_at->format('d/m/Y H:i') }}
                </span>
                <p class="whitespace-pre-line font-body-md text-body-md text-on-surface">{{ $message->body }}</p>
            </div>
        @endforeach
    </section>

    @if($ticket->isClosed())
        <section class="keepsake-card rounded-xl p-gutter text-center">
            <p class="mb-4 font-body-md text-body-md text-on-surface-variant">
                Este chamado foi encerrado e não aceita novas respostas.
            </p>
            <x-ui.button href="{{ route('tickets.index') }}">Abrir novo chamado</x-ui.button>
        </section>
    @else
        <section class="keepsake-card rounded-xl p-gutter">
            <form wire:submit="reply" class="flex flex-col gap-4">
                <x-form.textarea id="body" label="Sua resposta" wire="body" rows="4" required
                                 placeholder="Escreva sua resposta para a nossa equipe."/>

                <x-ui.button type="submit" wire:loading.attr="disabled" class="justify-center">
                    <span wire:loading.remove wire:target="reply">Enviar resposta</span>
                    <span wire:loading wire:target="reply">Enviando...</span>
                </x-ui.button>
            </form>
        </section>
    @endif
</main>
