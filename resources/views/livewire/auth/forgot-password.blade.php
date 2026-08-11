<div class="flex flex-col gap-6">
    <div class="flex w-full flex-col text-center">
        <h2 class="mb-2 font-headline-md text-headline-md text-primary">{{ __('Recuperar senha') }}</h2>
        <p class="font-body-md text-body-md text-on-surface-variant">{{ __('Informe seu e-mail para receber um link de recuperação.') }}</p>
    </div>

    <!-- Session Status -->
    @if (session('status'))
        <div class="rounded-lg bg-emerald-50 p-3 text-center text-sm font-medium text-emerald-700">
            {{ session('status') }}
        </div>
    @endif

    <form wire:submit="sendPasswordResetLink" class="flex flex-col gap-4">
        <x-form.input
            id="email"
            label="{{ __('E-mail') }}"
            wire="email"
            type="email"
            required
            autofocus
            placeholder="email@exemplo.com"
        />

        <div class="flex items-center justify-end pt-2">
            <x-ui.button type="submit" target="sendPasswordResetLink" class="w-full">
                {{ __('Enviar link de recuperação') }}
            </x-ui.button>
        </div>
    </form>

    <div class="space-x-1 text-center text-sm text-on-surface-variant rtl:space-x-reverse">
        <span>{{ __('Lembrou sua senha?') }}</span>
        <a href="{{ route('login') }}" class="text-primary hover:underline" wire:navigate>{{ __('Entrar') }}</a>
    </div>
</div>
