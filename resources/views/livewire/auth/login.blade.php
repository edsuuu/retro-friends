<div class="flex flex-col gap-6">
    <div class="flex w-full flex-col text-center">
        <h2 class="mb-2 font-headline-md text-headline-md text-primary">{{ __('Entrar na sua conta') }}</h2>
        <p class="font-body-lg text-body-lg text-on-surface-variant">{{ __('Acesse seu painel para criar, editar e compartilhar páginas.') }}</p>
    </div>

    @if (session('status'))
        <div class="rounded-lg bg-emerald-50 p-3 text-center text-sm font-medium text-emerald-700">
            {{ session('status') }}
        </div>
    @endif

    @if (session('google_error'))
        <div class="rounded-lg bg-error-container p-3 text-center font-body-md text-body-md text-error">
            {{ session('google_error') }}
        </div>
    @endif

    <form wire:submit="login" class="flex flex-col gap-4">
        <x-form.input
            id="email"
            label="{{ __('E-mail') }}"
            wire="email"
            type="email"
            required
            autofocus
            placeholder="email@example.com"
        />

        <div>
            <x-form.input
                id="password"
                label="{{ __('Senha') }}"
                wire="password"
                type="password"
                required
                placeholder="{{ __('Senha') }}"
            />

            @if (Route::has('password.request'))
                <a class="mt-2 inline-flex font-body-md text-body-md text-primary hover:underline" href="{{ route('password.request') }}" wire:navigate>{{ __('Esqueceu sua senha?') }}</a>
            @endif
        </div>

        <label class="flex items-center gap-2 font-body-md text-body-md text-on-surface-variant">
            <input wire:model="remember" type="checkbox" class="h-3.5 w-3.5 rounded border-outline-variant text-primary focus:ring-primary-container">
            {{ __('Lembrar de mim') }}
        </label>

        <x-auth.submit-with-google
            target="login"
            :label="__('Entrar')"
            :google-label="__('Entrar com o Google')"
            data-test="login-button"
            class="pt-1"
        />
    </form>

    @if (Route::has('register'))
        <div class="space-x-1 text-center font-body-md text-body-md text-on-surface-variant rtl:space-x-reverse">
            <span>{{ __('Ainda não tem conta?') }}</span>
            <a href="{{ route('register') }}" class="text-primary hover:underline" wire:navigate>{{ __('Criar conta') }}</a>
        </div>
    @endif
</div>
