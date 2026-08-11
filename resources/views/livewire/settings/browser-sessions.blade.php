<div class="keepsake-card rounded-2xl p-8" wire:poll.60s>
    <div class="mb-8 flex flex-col gap-3 md:flex-row md:items-start md:justify-between">
        <div>
            <h2 class="mb-2 font-headline-sm text-headline-sm text-primary">{{ __('Sessões ativas') }}</h2>
            <p class="font-body-md text-body-md text-on-surface-variant">
                {{ __('Veja os dispositivos conectados à sua conta e revogue sessões que você não reconhece.') }}
            </p>
        </div>

        @if ($this->hasOtherBrowserSessions)
            <span class="inline-flex w-fit rounded-full bg-primary-fixed/30 px-3 py-1 text-xs font-semibold text-on-primary-fixed-variant">
                {{ count($this->browserSessions) - 1 }} {{ __('outra(s) sessão(ões)') }}
            </span>
        @endif
    </div>

    <div class="space-y-4">
        @forelse ($this->browserSessions as $session)
            <article class="flex gap-4 rounded-2xl border border-outline-variant/20 bg-surface-container/70 p-4">
                <div class="flex size-12 shrink-0 items-center justify-center rounded-full bg-primary-fixed/20 text-primary">
                    <span class="material-symbols-outlined">{{ $session['device_icon'] }}</span>
                </div>

                <div class="min-w-0 flex-1">
                    <div class="flex flex-col gap-2 md:flex-row md:items-start md:justify-between">
                        <div>
                            <h3 class="font-label-lg text-label-lg text-on-surface">
                                {{ $session['browser'] }} {{ __('em') }} {{ $session['platform'] }}
                            </h3>
                            <p class="mt-1 text-sm text-on-surface-variant">
                                {{ $session['device'] }} · {{ $session['ip_address'] }}
                            </p>
                        </div>

                        @if ($session['is_current_device'])
                            <span class="inline-flex w-fit rounded-full bg-primary-container px-3 py-1 text-xs font-semibold text-on-primary-container">
                                {{ __('Este dispositivo') }}
                            </span>
                        @endif
                    </div>

                    <p class="mt-3 text-xs text-on-surface-variant">
                        {{ __('Última atividade') }}: {{ $session['last_active'] }} · {{ $session['last_active_at'] }}
                    </p>
                </div>
            </article>
        @empty
            <div class="rounded-2xl border border-dashed border-outline-variant/40 p-6 text-sm text-on-surface-variant">
                {{ __('Não foi possível listar sessões. Esse recurso exige o driver de sessão database.') }}
            </div>
        @endforelse
    </div>

    @if ($this->hasOtherBrowserSessions)
        <form wire:submit="logoutOtherBrowserSessions" class="mt-8 space-y-5 border-t border-outline-variant/20 pt-6">
            @if ($this->hasOwnPassword)
                <x-form.input
                    id="browser_sessions_password"
                    label="{{ __('Senha atual') }}"
                    wire="password"
                    type="password"
                    required
                    help_text="{{ __('Confirme sua senha para revogar as outras sessões.') }}"
                />
            @else
                <p class="rounded-xl bg-surface-container p-4 text-sm text-on-surface-variant">
                    {{ __('Sua conta entrou por provedor externo. Você pode revogar as outras sessões usando o dispositivo atual.') }}
                </p>
            @endif

            <div class="flex flex-col gap-3 md:flex-row md:items-center">
                <x-ui.button
                    type="submit"
                    variant="danger"
                    wire:confirm="{{ __('Revogar todas as outras sessões da sua conta?') }}"
                    target="logoutOtherBrowserSessions"
                >
                    {{ __('Revogar outras sessões') }}
                </x-ui.button>

                <p class="text-xs text-on-surface-variant">
                    {{ __('Sua sessão atual será mantida.') }}
                </p>
            </div>
        </form>
    @endif
</div>
