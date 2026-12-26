<div>
    <x-auth.heading :title="__('Verifique seu e-mail')">{{ __('Enviamos um link para o seu e-mail. Clique nele para confirmar a conta.') }}</x-auth.heading>

    @if (session('status') === 'verification-link-sent')
        <x-ui.notice tone="success" class="mb-5">{{ __('Enviamos um novo link para o e-mail da sua conta.') }}</x-ui.notice>
    @endif

    <div class="flex flex-col gap-3">
        <x-ui.button wire:click="sendVerification" target="sendVerification">{{ __('Reenviar e-mail de verificação') }}</x-ui.button>
        <x-ui.button variant="ghost" wire:click="logout" data-test="logout-button">{{ __('Sair') }}</x-ui.button>
    </div>
</div>
