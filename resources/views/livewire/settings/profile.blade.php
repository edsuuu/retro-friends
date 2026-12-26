<x-settings.shell>
    <x-ui.card>
        <h2 class="font-title text-subtitle">{{ __('Informações do perfil') }}</h2>
        <p class="mt-1 mb-6 text-ink-2">{{ __('É o nome que aparece no painel e no pagamento.') }}</p>

        <form wire:submit="updateProfileInformation" class="space-y-6">
            <x-form.input
                id="name"
                label="{{ __('Nome') }}"
                wire="name"
                type="text"
                autocomplete="name"
                required
            />

            <div>
                <x-form.input id="email" label="{{ __('E-mail') }}" type="email" :value="$email" readonly help_text="{{ __('O e-mail da conta não muda por aqui.') }}" />

                @if ($this->hasUnverifiedEmail)
                    <x-ui.notice tone="warning" class="mt-4">
                        {{ __('Seu endereço de e-mail não foi verificado.') }}

                        <button type="button" class="text-link" wire:click.prevent="resendVerificationNotification">
                            {{ __('Clique aqui para reenviar o e-mail de verificação.') }}
                        </button>
                    </x-ui.notice>
                @endif
            </div>

            <div class="flex flex-wrap items-center gap-4">
                <x-ui.button type="submit" target="updateProfileInformation">{{ __('Salvar alterações') }}</x-ui.button>

                <x-ui.action-message on="profile-updated">
                    {{ __('Salvo com sucesso.') }}
                </x-ui.action-message>
            </div>
        </form>
    </x-ui.card>

    <x-ui.card>
        <h2 class="font-title text-subtitle">{{ __('Contas vinculadas') }}</h2>
        <p class="mt-1 mb-6 text-ink-2">{{ __('Conecte outra forma de entrar na sua conta, sem precisar digitar a senha.') }}</p>

        @if (session('status'))
            <x-ui.notice tone="success" class="mb-6">{{ session('status') }}</x-ui.notice>
        @endif

        @if (session('google_error'))
            <x-ui.notice tone="danger" class="mb-6">{{ session('google_error') }}</x-ui.notice>
        @endif

        <div class="flex flex-wrap items-center justify-between gap-4 rounded-control border border-line p-4">
            <div class="flex items-center gap-4">
                <svg class="h-6 w-6 shrink-0" viewBox="0 0 48 48" aria-hidden="true">
                    <path fill="#EA4335" d="M24 9.5c3.54 0 6.71 1.22 9.21 3.6l6.85-6.85C35.9 2.38 30.47 0 24 0 14.62 0 6.51 5.38 2.56 13.22l7.98 6.19C12.43 13.72 17.74 9.5 24 9.5z"/>
                    <path fill="#4285F4" d="M46.98 24.55c0-1.57-.15-3.09-.38-4.55H24v9.02h12.94c-.58 2.96-2.26 5.48-4.78 7.18l7.73 6c4.51-4.18 7.09-10.36 7.09-17.65z"/>
                    <path fill="#FBBC05" d="M10.53 28.59A14.5 14.5 0 0 1 9.77 24c0-1.6.28-3.15.76-4.59l-7.98-6.19A23.94 23.94 0 0 0 0 24c0 3.88.93 7.54 2.56 10.78l7.97-6.19z"/>
                    <path fill="#34A853" d="M24 48c6.48 0 11.93-2.13 15.89-5.81l-7.73-6c-2.15 1.45-4.92 2.3-8.16 2.3-6.26 0-11.57-4.22-13.47-9.91l-7.98 6.19C6.51 42.62 14.62 48 24 48z"/>
                </svg>

                <div>
                    <p class="font-semibold">{{ __('Google') }}</p>
                    <p class="text-ink-2">
                        {{ $this->googleLinked ? __('Conectado') : __('Não conectado') }}
                    </p>
                </div>
            </div>

            @if ($this->googleLinked)
                @if ($this->canUnlinkGoogle)
                    <x-ui.button
                        type="button"
                        variant="secondary"
                        wire:click="unlinkGoogle"
                        wire:confirm="{{ __('Tem certeza? Você continuará entrando com e-mail e senha.') }}"
                        target="unlinkGoogle"
                    >
                        {{ __('Desvincular') }}
                    </x-ui.button>
                @else
                    <p class="max-w-xs text-ink-2">
                        {{ __('Defina uma senha em Segurança para poder desvincular.') }}
                    </p>
                @endif
            @else
                <a href="{{ route('auth.google.redirect') }}" class="btn btn-secondary">
                    {{ __('Vincular') }}
                </a>
            @endif
        </div>
    </x-ui.card>

    <livewire:settings.browser-sessions />

    @if ($this->showDeleteUser)
        <livewire:settings.delete-user-form />
    @endif
</x-settings.shell>
