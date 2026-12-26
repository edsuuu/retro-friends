<div>
    <x-auth.heading :title="__('Redefinir senha')">{{ __('Digite sua nova senha abaixo.') }}</x-auth.heading>

    <form wire:submit="resetPassword" class="flex flex-col gap-5">
        <x-form.input id="email" :label="__('E-mail')" wire="email" type="email" required readonly autocomplete="email" />
        <x-form.input id="password" :label="__('Nova senha')" wire="password" type="password" required autocomplete="new-password" />
        <x-form.input id="password_confirmation" :label="__('Confirmar nova senha')" wire="password_confirmation" type="password" required autocomplete="new-password" />
        <x-ui.button type="submit" target="resetPassword">{{ __('Redefinir senha') }}</x-ui.button>
    </form>
</div>
