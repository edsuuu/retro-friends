<div>
    <x-auth.heading :title="__('Recuperar senha')">{{ __('Informe o e-mail da conta. Enviamos um link para criar outra senha.') }}</x-auth.heading>

    @if (session('status'))
        <x-ui.notice tone="success" class="mb-5">{{ session('status') }}</x-ui.notice>
    @endif

    <form wire:submit="sendPasswordResetLink" class="flex flex-col gap-5">
        <x-form.input id="email" :label="__('E-mail')" wire="email" type="email" required autocomplete="email" placeholder="email@exemplo.com" />
        <x-ui.button type="submit" target="sendPasswordResetLink">{{ __('Enviar link de recuperação') }}</x-ui.button>
    </form>

    <p class="mt-4 flex flex-wrap items-center gap-x-2 text-ink-2">
        {{ __('Lembrou sua senha?') }}
        <a href="{{ route('login') }}" class="text-link" wire:navigate>{{ __('Entrar') }}</a>
    </p>
</div>
