<div class="card" wire:poll.60s>
    <h2 class="font-title text-subtitle">{{ __('Sessões ativas') }}</h2>
    <p class="mt-1 mb-6 text-ink-2">{{ __('Veja os aparelhos conectados à sua conta e encerre os que você não reconhece.') }}</p>

    <ul class="divide-y border-y">
        @forelse ($this->browserSessions as $session)
            <li class="flex gap-4 py-4">
                <span class="material-symbols-outlined mt-0.5 !text-2xl text-stamp" aria-hidden="true">{{ $session['device_icon'] }}</span>

                <div class="min-w-0 flex-1">
                    <div class="flex flex-wrap items-center gap-x-3 gap-y-1">
                        <h3 class="font-semibold">{{ $session['browser'] }} {{ __('em') }} {{ $session['platform'] }}</h3>

                        @if ($session['is_current_device'])
                            <span data-tone="success" class="badge">{{ __('Este dispositivo') }}</span>
                        @endif
                    </div>

                    <p class="text-ink-2 [overflow-wrap:anywhere]">{{ $session['device'] }}, {{ $session['ip_address'] }}</p>
                    <p class="text-small text-ink-2">{{ __('Última atividade') }}: {{ $session['last_active'] }}, {{ $session['last_active_at'] }}</p>
                </div>
            </li>
        @empty
            <li class="py-4 text-ink-2">{{ __('Não foi possível listar sessões. Esse recurso exige o driver de sessão database.') }}</li>
        @endforelse
    </ul>

    @if ($this->hasOtherBrowserSessions)
        <form wire:submit="logoutOtherBrowserSessions" class="mt-6 space-y-5">
            @if ($this->hasOwnPassword)
                <x-form.input
                    id="browser_sessions_password"
                    label="{{ __('Senha atual') }}"
                    wire="password"
                    type="password"
                    autocomplete="current-password"
                    required
                    help_text="{{ __('Pedimos a senha para encerrar as outras sessões. Esta continua aberta.') }}"
                />
            @else
                <x-ui.notice>{{ __('Sua conta entrou por provedor externo. Você pode encerrar as outras sessões usando este aparelho.') }}</x-ui.notice>
            @endif

            <x-ui.button
                type="submit"
                variant="danger"
                class="w-full sm:w-auto"
                wire:confirm="{{ __('Revogar todas as outras sessões da sua conta?') }}"
                target="logoutOtherBrowserSessions"
            >
                {{ __('Encerrar outras sessões') }}
            </x-ui.button>
        </form>
    @endif
</div>
