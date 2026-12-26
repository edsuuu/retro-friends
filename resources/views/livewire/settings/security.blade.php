<x-settings.shell>
    <x-ui.card>
        <h2 class="font-title text-subtitle">{{ __('Atualizar senha') }}</h2>
        <p class="mt-1 mb-6 text-ink-2">{{ __('Certifique-se de que sua conta está usando uma senha longa e aleatória para se manter segura.') }}</p>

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
                <p class="text-ink-2">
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

            <div class="flex flex-wrap items-center gap-4">
                <x-ui.button type="submit" target="updatePassword">{{ __('Salvar senha') }}</x-ui.button>

                <x-ui.action-message on="password-updated">
                    {{ __('Senha atualizada.') }}
                </x-ui.action-message>
            </div>
        </form>
    </x-ui.card>

    @if ($canManageTwoFactor)
        <x-ui.card>
            <h2 class="font-title text-subtitle">{{ __('Autenticação de dois fatores') }}</h2>
            <p class="mt-1 mb-6 text-ink-2">{{ __('Adicione segurança extra à sua conta usando autenticação de dois fatores.') }}</p>

            <div class="space-y-6" wire:cloak>
                @if ($twoFactorEnabled)
                    <div class="space-y-4">
                        <p class="text-ink-2">
                            {{ __('Você ativou a autenticação de dois fatores. Quando o 2FA estiver ativado, você será solicitado a fornecer um token seguro e aleatório durante a autenticação. Você pode recuperar este token do aplicativo Google Authenticator do seu telefone.') }}
                        </p>

                        <x-ui.button variant="secondary" wire:click="disable" target="disable">
                            {{ __('Desativar 2FA') }}
                        </x-ui.button>

                        <livewire:settings.two-factor.recovery-codes :$requiresConfirmation/>
                    </div>
                @else
                    <div class="space-y-4">
                        <p class="text-ink-2">
                            {{ __('Quando a autenticação de dois fatores está ativada, você será solicitado a fornecer um token seguro e aleatório durante a autenticação. Você pode recuperar este token do aplicativo Google Authenticator do seu telefone.') }}
                        </p>

                        <x-ui.button wire:click="enable" target="enable">
                            {{ __('Ativar 2FA') }}
                        </x-ui.button>
                    </div>
                @endif
            </div>
        </x-ui.card>

        <flux:modal
            name="two-factor-setup-modal"
            class="max-w-md md:min-w-md"
            @close="closeModal"
            wire:model="showModal"
        >
            <div class="space-y-6">
                <div class="flex flex-col items-center space-y-4 text-center">
                    <div class="text-stamp">
                        <span class="material-symbols-outlined !text-4xl" aria-hidden="true">qr_code_2</span>
                    </div>

                    <div class="space-y-2">
                        <h3 class="font-title text-subtitle">{{ $this->modalConfig['title'] }}</h3>
                        <p class="text-ink-2">{{ $this->modalConfig['description'] }}</p>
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
                            <x-ui.button variant="secondary" class="flex-1" wire:click="resetVerification">
                                {{ __('Voltar') }}
                            </x-ui.button>

                            <x-ui.button class="flex-1" wire:click="confirmTwoFactor" x-bind:disabled="$wire.code.length < 6">
                                {{ __('Confirmar') }}
                            </x-ui.button>
                        </div>
                    </div>
                @else
                    @error('setupData')
                        <x-ui.notice tone="danger">{{ $message }}</x-ui.notice>
                    @enderror

                    <div class="flex justify-center">
                        <div class="relative w-64 p-4 bg-white rounded-photo border aspect-square flex items-center justify-center">
                            @empty($qrCodeSvg)
                                <div class="animate-pulse">
                                    <span class="material-symbols-outlined !text-4xl text-ink-2" aria-hidden="true">hourglass_empty</span>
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
                            <div class="absolute inset-0 w-full h-px top-1/2 bg-line/40"></div>
                            <span class="relative bg-card px-2 text-small text-ink-2">
                                {{ __('ou insira o código manualmente') }}
                            </span>
                        </div>

                        <div class="flex items-center gap-2 p-3 rounded-control border bg-paper-2" x-data="{ copied: false }">
                            <code class="flex-1 font-mono text-sm break-all">{{ $manualSetupKey }}</code>
                            <x-ui.button variant="ghost" icon="content_copy" label="{{ __('Copiar código') }}" x-on:click="navigator.clipboard.writeText('{{ $manualSetupKey }}'); copied = true; setTimeout(() => copied = false, 2000)" />
                            <span class="sr-only" aria-live="polite" x-text="copied ? '{{ __('Código copiado') }}' : ''"></span>
                        </div>
                    </div>
                @endif
            </div>
        </flux:modal>
    @endif
</x-settings.shell>
