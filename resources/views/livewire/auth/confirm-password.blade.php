<div class="flex flex-col gap-6">
    <div class="flex w-full flex-col text-center">
        <h2 class="mb-2 font-headline-md text-headline-md text-primary">{{ __('Confirmar senha') }}</h2>
        <p class="font-body-md text-body-md text-on-surface-variant">{{ __('Esta é uma área segura do aplicativo. Por favor, confirme sua senha antes de continuar.') }}</p>
    </div>

    @if (session('status'))
        <div class="rounded-lg bg-emerald-50 p-3 text-center text-sm font-medium text-emerald-700">
            {{ session('status') }}
        </div>
    @endif

    <form wire:submit="confirmPassword" class="flex flex-col gap-4">
        <x-form.input
            id="password"
            label="{{ __('Senha') }}"
            wire="password"
            type="password"
            required
            autofocus
            placeholder="{{ __('Senha') }}"
        />

        <div class="flex justify-end pt-2">
            <x-ui.button type="submit" target="confirmPassword" class="w-full">
                {{ __('Confirmar') }}
            </x-ui.button>
        </div>
    </form>
</div>
