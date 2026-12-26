<div
    x-cloak
    x-data="{
        showRecoveryInput: @js($errors->has('recovery_code')),
        focusField() {
            this.$nextTick(() => this.showRecoveryInput
                ? document.getElementById('recovery_code').focus()
                : this.$refs.otp?.querySelector('input')?.focus());
        },
        init() {
            this.focusField();
        },
        toggleInput() {
            this.showRecoveryInput = ! this.showRecoveryInput;
            this.$wire.code = '';
            this.$wire.recovery_code = '';
            this.focusField();
        },
    }"
>
    <div x-show="! showRecoveryInput">
        <x-auth.heading :title="__('Código de autenticação')">{{ __('Digite o código de 6 números do seu aplicativo autenticador.') }}</x-auth.heading>
    </div>

    <div x-show="showRecoveryInput">
        <x-auth.heading :title="__('Código de recuperação')">{{ __('Digite um dos códigos de recuperação que você guardou ao ligar a autenticação de dois fatores.') }}</x-auth.heading>
    </div>

    <form wire:submit="login" class="flex flex-col gap-5">
        <div x-show="! showRecoveryInput" x-ref="otp">
            <flux:otp wire:model="code" length="6" name="code" aria-label="{{ __('Código de autenticação') }}" />
            <x-ui.input-error for="code" />
        </div>

        <div x-show="showRecoveryInput">
            <x-form.input id="recovery_code" :label="__('Código de recuperação')" wire="recovery_code" required autocomplete="one-time-code" x-bind:required="showRecoveryInput" />
        </div>

        <x-ui.button type="submit" target="login">{{ __('Continuar') }}</x-ui.button>

        <x-ui.button variant="ghost" x-on:click="toggleInput()">
            <span x-show="! showRecoveryInput">{{ __('Usar um código de recuperação') }}</span>
            <span x-show="showRecoveryInput">{{ __('Usar o código do aplicativo') }}</span>
        </x-ui.button>
    </form>
</div>
