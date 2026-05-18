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

        <section class="flex-1 max-w-2xl space-y-12">
            <div class="keepsake-card rounded-2xl p-8">
                <h2 class="mb-2 font-headline-sm text-headline-sm text-primary">{{ __('Atualizar senha') }}</h2>
                <p class="mb-8 font-body-md text-body-md text-on-surface-variant">{{ __('Certifique-se de que sua conta está usando uma senha longa e aleatória para se manter segura.') }}</p>
                
                <form method="POST" wire:submit="updatePassword" class="space-y-6">
                    @if ($this->hasOwnPassword)
                        <x-form.input
                            id="current_password"
                            label="{{ __('Senha atual') }}"
                            wire="current_password"
                            type="password"
                            required
                        />
                    @else
                        <p class="text-sm text-on-surface-variant">
                            {{ __('Você ainda não possui uma senha. Defina uma abaixo para proteger sua conta.') }}
                        </p>
                    @endif

                    <x-form.input
                        id="password"
                        label="{{ __('Nova senha') }}"
                        wire="password"
                        type="password"
                        required
                    />

                    <x-form.input
                        id="password_confirmation"
                        label="{{ __('Confirmar nova senha') }}"
                        wire="password_confirmation"
                        type="password"
                        required
                    />

                    <div class="flex items-center gap-4 pt-4">
                        <x-ui.button type="submit">{{ __('Salvar senha') }}</x-ui.button>
                        
                        <x-ui.action-message on="password-updated">
                            {{ __('Senha atualizada.') }}
                        </x-ui.action-message>
                    </div>
                </form>
            </div>

            @if ($canManageTwoFactor)
                <div class="keepsake-card rounded-2xl p-8">
                    <h2 class="mb-2 font-headline-sm text-headline-sm text-primary">{{ __('Autenticação de dois fatores') }}</h2>
                    <p class="mb-8 font-body-md text-body-md text-on-surface-variant">{{ __('Adicione segurança extra à sua conta usando autenticação de dois fatores.') }}</p>

                    <div class="space-y-6" wire:cloak>
                        @if ($twoFactorEnabled)
                            <div class="space-y-4">
                                <p class="text-sm text-on-surface-variant">
                                    {{ __('Você ativou a autenticação de dois fatores. Quando o 2FA estiver ativado, você será solicitado a fornecer um token seguro e aleatório durante a autenticação. Você pode recuperar este token do aplicativo Google Authenticator do seu telefone.') }}
                                </p>

                                <div class="flex justify-start">
                                    <x-ui.button variant="secondary" wire:click="disable">
                                        {{ __('Desativar 2FA') }}
                                    </x-ui.button>
                                </div>

                                <livewire:settings.two-factor.recovery-codes :$requiresConfirmation/>
                            </div>
                        @else
                            <div class="space-y-4">
                                <p class="text-sm text-on-surface-variant">
                                    {{ __('Quando a autenticação de dois fatores está ativada, você será solicitado a fornecer um token seguro e aleatório durante a autenticação. Você pode recuperar este token do aplicativo Google Authenticator do seu telefone.') }}
                                </p>

                                <x-ui.button wire:click="enable">
                                    {{ __('Ativar 2FA') }}
                                </x-ui.button>
                            </div>
                        @endif
                    </div>
                </div>

                <flux:modal
                    name="two-factor-setup-modal"
                    class="max-w-md md:min-w-md"
                    @close="closeModal"
                    wire:model="showModal"
                >
                    <div class="space-y-6">
                        <div class="flex flex-col items-center space-y-4 text-center">
                            <div class="p-4 rounded-full bg-primary-fixed/20 text-primary">
                                <span class="material-symbols-outlined text-4xl">qr_code_2</span>
                            </div>

                            <div class="space-y-2">
                                <h3 class="font-headline-sm text-headline-sm text-primary">{{ $this->modalConfig['title'] }}</h3>
                                <p class="text-body-md text-on-surface-variant">{{ $this->modalConfig['description'] }}</p>
                            </div>
                        </div>

                        @if ($showVerificationStep)
                            <div class="space-y-6">
                                <div class="flex flex-col items-center space-y-3 justify-center">
                                    <flux:otp
                                        name="code"
                                        wire:model="code"
                                        length="6"
                                        label="Código OTP"
                                        label:sr-only
                                        class="mx-auto"
                                    />
                                </div>

                                <div class="flex items-center gap-3">
                                    <flux:button variant="outline" class="flex-1" wire:click="resetVerification">
                                        {{ __('Voltar') }}
                                    </flux:button>

                                    <x-ui.button class="flex-1" wire:click="confirmTwoFactor" x-bind:disabled="$wire.code.length < 6">
                                        {{ __('Confirmar') }}
                                    </x-ui.button>
                                </div>
                            </div>
                        @else
                            @error('setupData')
                                <div class="p-4 rounded-lg bg-error-container text-on-error-container text-sm">
                                    {{ $message }}
                                </div>
                            @enderror

                            <div class="flex justify-center">
                                <div class="relative w-64 p-4 bg-white rounded-xl border border-outline-variant/20 shadow-sm aspect-square flex items-center justify-center">
                                    @empty($qrCodeSvg)
                                        <div class="animate-pulse">
                                            <span class="material-symbols-outlined text-4xl text-outline-variant">loading</span>
                                        </div>
                                    @else
                                        {!! $qrCodeSvg !!}
                                    @endempty
                                </div>
                            </div>

                            <div>
                                <x-ui.button :disabled="$errors->has('setupData')" class="w-full" wire:click="showVerificationIfNecessary">
                                    {{ $this->modalConfig['buttonText'] }}
                                </x-ui.button>
                            </div>

                            <div class="space-y-4">
                                <div class="relative flex items-center justify-center w-full">
                                    <div class="absolute inset-0 w-full h-px top-1/2 bg-outline-variant/20"></div>
                                    <span class="relative px-2 text-xs bg-background text-on-surface-variant uppercase tracking-wider">
                                        {{ __('ou insira o código manualmente') }}
                                    </span>
                                </div>

                                <div class="flex items-center gap-2 p-3 rounded-lg bg-surface-container border border-outline-variant/20" x-data="{ copied: false }">
                                    <code class="flex-1 font-mono text-sm break-all">{{ $manualSetupKey }}</code>
                                    <button 
                                        @click="navigator.clipboard.writeText('{{ $manualSetupKey }}'); copied = true; setTimeout(() => copied = false, 2000)"
                                        class="p-2 hover:bg-surface-container-highest rounded-md transition-colors"
                                    >
                                        <span class="material-symbols-outlined text-xl" x-text="copied ? 'check' : 'content_copy'">content_copy</span>
                                    </button>
                                </div>
                            </div>
                        @endif
                    </div>
                </flux:modal>
            @endif
        </section>
    </div>
</main>
