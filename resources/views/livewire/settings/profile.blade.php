<main class="min-h-screen p-margin-mobile md:p-margin-desktop">
    <header class="mb-12">
        <h1 class="mb-2 font-display-lg text-display-lg-mobile text-primary md:text-display-lg">{{ __('Configurações') }}</h1>
        <p class="max-w-xl font-body-lg text-body-lg text-on-surface-variant">{{ __('Gerencie suas informações de perfil e conta.') }}</p>
    </header>

    <div class="flex items-start max-md:flex-col gap-10">
        <aside class="w-full md:w-[240px]">
            <nav class="space-y-2">
                <a href="{{ route('profile.edit') }}" class="flex items-center gap-3 rounded-lg px-4 py-3 font-label-md text-label-md {{ request()->routeIs('profile.edit') ? 'bg-primary-fixed/30 text-on-primary-fixed-variant dark:bg-primary/20 dark:text-white' : 'text-on-secondary-fixed-variant hover:bg-surface-container-highest' }}" wire:navigate>
                    <span class="material-symbols-outlined">person</span>
                    {{ __('Perfil') }}
                </a>
                <a href="{{ route('security.edit') }}" class="flex items-center gap-3 rounded-lg px-4 py-3 font-label-md text-label-md {{ request()->routeIs('security.edit') ? 'bg-primary-fixed/30 text-on-primary-fixed-variant dark:bg-primary/20 dark:text-white' : 'text-on-secondary-fixed-variant hover:bg-surface-container-highest' }}" wire:navigate>
                    <span class="material-symbols-outlined">lock</span>
                    {{ __('Segurança') }}
                </a>
                <a href="{{ route('appearance.edit') }}" class="flex items-center gap-3 rounded-lg px-4 py-3 font-label-md text-label-md {{ request()->routeIs('appearance.edit') ? 'bg-primary-fixed/30 text-on-primary-fixed-variant dark:bg-primary/20 dark:text-white' : 'text-on-secondary-fixed-variant hover:bg-surface-container-highest' }}" wire:navigate>
                    <span class="material-symbols-outlined">palette</span>
                    {{ __('Aparência') }}
                </a>
            </nav>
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
                        <x-form.input
                            id="email"
                            label="{{ __('Email') }}"
                            wire="email"
                            type="email"
                            required
                            readonly
                        />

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
                        <x-ui.button type="submit">{{ __('Salvar alterações') }}</x-ui.button>
                        
                        <x-ui.action-message on="profile-updated">
                            {{ __('Salvo com sucesso.') }}
                        </x-ui.action-message>
                    </div>
                </form>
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
