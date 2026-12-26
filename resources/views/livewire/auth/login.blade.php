<div>
    <x-auth.heading :title="__('Entrar na sua conta')">{{ __('Acesse seu painel para criar, editar e compartilhar páginas.') }}</x-auth.heading>

    @if (session('status'))
        <x-ui.notice tone="success" class="mb-5">{{ session('status') }}</x-ui.notice>
    @endif

    @if (session('google_error'))
        <x-ui.notice tone="danger" class="mb-5">{{ session('google_error') }}</x-ui.notice>
    @endif

    <form wire:submit="login" class="flex flex-col gap-5">
        <x-form.input id="email" :label="__('E-mail')" wire="email" type="email" required autocomplete="email" placeholder="email@exemplo.com" />

        <div>
            <x-form.input id="password" :label="__('Senha')" wire="password" type="password" required autocomplete="current-password" />

            @if (Route::has('password.request'))
                <a class="text-link" href="{{ route('password.request') }}" wire:navigate>{{ __('Esqueceu sua senha?') }}</a>
            @endif
        </div>

        <x-form.choice :label="__('Lembrar de mim')" wire:model="remember" />

        <x-auth.submit-with-google
            target="login"
            :label="__('Entrar')"
            :google-label="__('Entrar com o Google')"
            data-test="login-button"
        />
    </form>

    @if (Route::has('register'))
        <p class="mt-4 flex flex-wrap items-center gap-x-2 text-ink-2">
            {{ __('Ainda não tem conta?') }}
            <a href="{{ route('register') }}" class="text-link" wire:navigate>{{ __('Criar conta') }}</a>
        </p>
    @endif
</div>
