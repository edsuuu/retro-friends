<div class="flex flex-col gap-6">
    <div class="flex w-full flex-col text-center">
        <h2 class="mb-2 font-headline-md text-headline-md text-primary">{{ __('Entrar na sua conta') }}</h2>
        <p class="font-body-md text-body-md text-on-surface-variant">{{ __('Acesse seu painel para criar, editar e compartilhar páginas.') }}</p>
    </div>

    @if (session('status'))
        <div class="rounded-lg bg-emerald-50 p-3 text-center text-sm font-medium text-emerald-700">
            {{ session('status') }}
        </div>
    @endif

    <a href="{{ route('auth.google.redirect') }}" class="flex w-full items-center justify-center gap-3 rounded-lg border border-outline-variant/40 bg-surface-container-lowest px-5 py-3 font-label-md text-label-md text-on-surface transition hover:border-primary-container hover:bg-primary-container/10">
        <span class="material-symbols-outlined text-[20px]">account_circle</span>
        Entrar com Google
    </a>

    <div class="flex items-center gap-4">
        <div class="h-px flex-1 bg-outline-variant/30"></div>
        <span class="font-caption text-caption text-on-surface-variant">ou</span>
        <div class="h-px flex-1 bg-outline-variant/30"></div>
    </div>

    <form wire:submit="login" class="flex flex-col gap-4">
        <div>
            <label class="eternize-label">{{ __('E-mail') }}</label>
            <input wire:model="email" type="email" required autofocus autocomplete="email" placeholder="email@example.com" class="eternize-input">
            @error('email') <p class="mt-2 text-sm text-error">{{ $message }}</p> @enderror
        </div>

        <div>
            <label class="eternize-label">{{ __('Senha') }}</label>
            <input wire:model="password" type="password" required autocomplete="current-password" placeholder="{{ __('Senha') }}" class="eternize-input">
            @error('password') <p class="mt-2 text-sm text-error">{{ $message }}</p> @enderror

            @if (Route::has('password.request'))
                <a class="mt-2 inline-flex text-sm text-primary hover:underline" href="{{ route('password.request') }}" wire:navigate>{{ __('Esqueceu sua senha?') }}</a>
            @endif
        </div>

        <label class="flex items-center gap-2 font-body-md text-body-md text-on-surface-variant">
            <input wire:model="remember" type="checkbox" class="rounded border-outline-variant text-primary focus:ring-primary-container">
            {{ __('Lembrar de mim') }}
        </label>

        <x-ui.button type="submit" class="w-full" data-test="login-button">{{ __('Entrar') }}</x-ui.button>
    </form>

    @if (Route::has('register'))
        <div class="space-x-1 text-center text-sm text-on-surface-variant rtl:space-x-reverse">
            <span>{{ __('Ainda não tem conta?') }}</span>
            <a href="{{ route('register') }}" class="text-primary hover:underline" wire:navigate>{{ __('Criar conta') }}</a>
        </div>
    @endif
</div>
