<div class="flex flex-col gap-3 md:gap-5">
    <div class="flex w-full flex-col items-center text-center">
        <h2 class="mb-1.5 font-headline-sm text-headline-sm leading-tight text-primary md:mb-2 md:font-headline-md md:text-headline-md">
            {{ __('Criar conta') }}
        </h2>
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

    <form wire:submit="register" class="flex flex-col gap-2.5 md:gap-4">
        <x-form.input
            id="name"
            label="{{ __('Nome') }}"
            wire="name"
            type="text"
            required
            autofocus
            placeholder="{{ __('Nome completo') }}"
            class="py-2.5 md:py-3"
        />

        <x-form.input
            id="email"
            label="{{ __('E-mail') }}"
            wire="email"
            type="email"
            required
            placeholder="email@example.com"
            class="py-2.5 md:py-3"
        />

        <div class="grid grid-cols-1 gap-2.5 md:grid-cols-2 md:gap-4">
            <x-form.input
                id="password"
                label="{{ __('Senha') }}"
                wire="password"
                type="password"
                required
                placeholder="{{ __('Senha') }}"
                class="py-2.5 md:py-3"
            />

            <x-form.input
                id="password_confirmation"
                label="{{ __('Confirmar senha') }}"
                wire="password_confirmation"
                type="password"
                required
                placeholder="{{ __('Confirmar senha') }}"
                class="py-2.5 md:py-3"
            />
        </div>

        <x-auth.submit-with-google
            target="register"
            :label="__('Criar conta')"
            :google-label="__('Criar conta com o Google')"
            data-test="register-button"
            class="pt-1"
        />
    </form>

    <div class="pt-0.5 text-center text-sm text-on-surface-variant md:pt-2">
        <span>{{ __('Já tem conta?') }}</span>
        <a href="{{ route('login') }}" class="ml-1 text-primary hover:underline" wire:navigate>{{ __('Entrar') }}</a>
    </div>
</div>
