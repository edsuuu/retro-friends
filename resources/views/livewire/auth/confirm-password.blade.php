<div>
    <x-auth.heading :title="__('Confirmar senha')">{{ __('Esta é uma área protegida. Confirme sua senha para continuar.') }}</x-auth.heading>

    @if (session('status'))
        <x-ui.notice tone="success" class="mb-5">{{ session('status') }}</x-ui.notice>
    @endif

    <form wire:submit="confirmPassword" class="flex flex-col gap-5">
        <x-form.input id="password" :label="__('Senha')" wire="password" type="password" required autocomplete="current-password" />
        <x-ui.button type="submit" target="confirmPassword">{{ __('Confirmar') }}</x-ui.button>
    </form>
</div>
