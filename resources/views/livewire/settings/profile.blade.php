<main class="min-h-screen p-margin-mobile md:p-margin-desktop">
    <header class="mb-12">
        <h1 class="mb-2 font-display-lg text-display-lg-mobile text-primary md:text-display-lg">{{ __('Configurações') }}</h1>
        <p class="max-w-xl font-body-lg text-body-lg text-on-surface-variant">{{ __('Gerencie suas informações de perfil e conta.') }}</p>
    </header>

    <div class="flex items-start max-md:flex-col gap-10">
        <aside class="w-full md:w-[240px]">
            <x-settings.nav />
        </aside>

        <section class="flex-1 max-w-3xl space-y-12">
            <div class="keepsake-card rounded-2xl p-8">
                <h2 class="mb-2 font-headline-sm text-headline-sm text-primary">{{ __('Informações do Perfil') }}</h2>
                <p class="mb-8 font-body-md text-body-md text-on-surface-variant">{{ __('Atualize seu nome e endereço de e-mail.') }}</p>
                
                <form wire:submit="updateProfileInformation" class="space-y-6">
                    <x-form.input
                        id="name"
                        label="{{ __('Nome') }}"
                        wire="name"
                        type="text"
                        required
                        autofocus
                    />

                    <div>
                        <span class="retro-label">{{ __('Email') }}</span>
                        <p class="retro-locked">{{ $email }}</p>

                        @if ($this->hasUnverifiedEmail)
                            <div class="mt-4">
                                <p class="text-sm text-on-surface-variant">
                                    {{ __('Seu endereço de e-mail não foi verificado.') }}

                                    <button type="button" class="cursor-pointer text-primary hover:underline" wire:click.prevent="resendVerificationNotification">
                                        {{ __('Clique aqui para reenviar o e-mail de verificação.') }}
                                    </button>
                                </p>
                            </div>
                        @endif
                    </div>

                    <div class="flex items-center gap-4 pt-4">
                        <x-ui.button type="submit" target="updateProfileInformation">{{ __('Salvar alterações') }}</x-ui.button>
                        
                        <x-ui.action-message on="profile-updated">
                            {{ __('Salvo com sucesso.') }}
                        </x-ui.action-message>
                    </div>
                </form>
            </div>

            <div class="keepsake-card rounded-2xl p-8">
                <h2 class="mb-2 font-headline-sm text-headline-sm text-primary">{{ __('Contas vinculadas') }}</h2>
                <p class="mb-8 font-body-md text-body-md text-on-surface-variant">{{ __('Conecte outra forma de entrar na sua conta, sem precisar digitar a senha.') }}</p>

                @if (session('status'))
                    <div class="mb-6 rounded-lg bg-primary-container/20 p-3 font-body-md text-body-md text-on-primary-container">
                        {{ session('status') }}
                    </div>
                @endif

                @if (session('google_error'))
                    <div class="mb-6 rounded-lg bg-error-container p-3 font-body-md text-body-md text-error">
                        {{ session('google_error') }}
                    </div>
                @endif

                <div class="flex flex-wrap items-center justify-between gap-4 rounded-xl border border-outline-variant/60 p-5">
                    <div class="flex items-center gap-4">
                        <svg class="h-6 w-6 shrink-0" viewBox="0 0 48 48" aria-hidden="true">
                            <path fill="#EA4335" d="M24 9.5c3.54 0 6.71 1.22 9.21 3.6l6.85-6.85C35.9 2.38 30.47 0 24 0 14.62 0 6.51 5.38 2.56 13.22l7.98 6.19C12.43 13.72 17.74 9.5 24 9.5z"/>
                            <path fill="#4285F4" d="M46.98 24.55c0-1.57-.15-3.09-.38-4.55H24v9.02h12.94c-.58 2.96-2.26 5.48-4.78 7.18l7.73 6c4.51-4.18 7.09-10.36 7.09-17.65z"/>
                            <path fill="#FBBC05" d="M10.53 28.59A14.5 14.5 0 0 1 9.77 24c0-1.6.28-3.15.76-4.59l-7.98-6.19A23.94 23.94 0 0 0 0 24c0 3.88.93 7.54 2.56 10.78l7.97-6.19z"/>
                            <path fill="#34A853" d="M24 48c6.48 0 11.93-2.13 15.89-5.81l-7.73-6c-2.15 1.45-4.92 2.3-8.16 2.3-6.26 0-11.57-4.22-13.47-9.91l-7.98 6.19C6.51 42.62 14.62 48 24 48z"/>
                        </svg>

                        <div>
                            <p class="font-label-md text-label-md text-on-surface">{{ __('Google') }}</p>
                            <p class="font-caption text-caption text-on-surface-variant">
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
                            <p class="max-w-xs font-caption text-caption text-on-surface-variant">
                                {{ __('Defina uma senha em Segurança para poder desvincular.') }}
                            </p>
                        @endif
                    @else
                        <a href="{{ route('auth.google.redirect') }}" class="retro-btn retro-btn-secondary">
                            {{ __('Vincular') }}
                        </a>
                    @endif
                </div>
            </div>

            <livewire:settings.browser-sessions />

            @if ($this->showDeleteUser)
                <div>
                    <livewire:settings.delete-user-form />
                </div>
            @endif
        </section>
    </div>
</main>
