<div class="flex flex-col gap-6">
    <div class="flex w-full flex-col text-center">
        <h2 class="mb-2 font-headline-md text-headline-md text-primary">{{ __('Redefinir senha') }}</h2>
        <p class="font-body-md text-body-md text-on-surface-variant">{{ __('Digite sua nova senha abaixo.') }}</p>
    </div>

    <form wire:submit="resetPassword" class="flex flex-col gap-4">
        <x-form.input
            id="email"
            label="{{ __('E-mail') }}"
            wire="email"
            type="email"
            required
            readonly
            class="opacity-50 cursor-not-allowed"
        />

        <x-form.input
            id="password"
            label="{{ __('Senha') }}"
            wire="password"
            type="password"
            required
            autofocus
            placeholder="{{ __('Nova senha') }}"
        />

        <x-form.input
            id="password_confirmation"
            label="{{ __('Confirmar senha') }}"
            wire="password_confirmation"
            type="password"
            required
            placeholder="{{ __('Confirmar nova senha') }}"
        />

        <div class="flex items-center justify-end pt-2">
            <x-ui.button type="submit" target="resetPassword" class="w-full">
                {{ __('Redefinir senha') }}
            </x-ui.button>
        </div>
    </form>
</div>
