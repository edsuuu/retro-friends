<div>
    <x-auth.heading :title="__('Criar conta')">{{ __('Com a conta você monta páginas de casal, amizade, aniversário e retrospectiva.') }}</x-auth.heading>

    @if (session('status'))
        <x-ui.notice tone="success" class="mb-5">{{ session('status') }}</x-ui.notice>
    @endif

    @if (session('google_error'))
        <x-ui.notice tone="danger" class="mb-5">{{ session('google_error') }}</x-ui.notice>
    @endif

    <form wire:submit="register" class="flex flex-col gap-5">
        <x-form.input id="name" :label="__('Nome completo')" wire="name" required autocomplete="name" />
        <x-form.input id="email" :label="__('E-mail')" wire="email" type="email" required autocomplete="email" placeholder="email@exemplo.com" />

        <div class="grid gap-5 sm:grid-cols-2">
            <x-form.input id="password" :label="__('Senha')" wire="password" type="password" required autocomplete="new-password" />
            <x-form.input id="password_confirmation" :label="__('Confirmar senha')" wire="password_confirmation" type="password" required autocomplete="new-password" />
        </div>

        <x-auth.submit-with-google
            target="register"
            :label="__('Criar conta')"
            :google-label="__('Criar conta com o Google')"
            data-test="register-button"
        />
    </form>

    <p class="mt-4 flex flex-wrap items-center gap-x-2 text-ink-2">
        {{ __('Já tem conta?') }}
        <a href="{{ route('login') }}" class="text-link" wire:navigate>{{ __('Entrar') }}</a>
    </p>
</div>
