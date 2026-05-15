<div class="flex flex-col gap-6">
    <div class="flex w-full flex-col text-center">
        <h2 class="mb-2 font-headline-md text-headline-md text-primary">{{ __('Redefinir senha') }}</h2>
        <p class="font-body-md text-body-md text-on-surface-variant">{{ __('Digite sua nova senha abaixo.') }}</p>
    </div>

    <form wire:submit="resetPassword" class="flex flex-col gap-4">
        <!-- Email Address -->
        <div>
            <label class="eternize-label">{{ __('E-mail') }}</label>
            <input wire:model="email" type="email" required readonly autocomplete="email" class="eternize-input opacity-50 cursor-not-allowed">
            @error('email') <p class="mt-2 text-sm text-error">{{ $message }}</p> @enderror
        </div>

        <!-- Password -->
        <div>
            <label class="eternize-label">{{ __('Senha') }}</label>
            <input wire:model="password" type="password" required autofocus autocomplete="new-password" placeholder="{{ __('Nova senha') }}" class="eternize-input">
            @error('password') <p class="mt-2 text-sm text-error">{{ $message }}</p> @enderror
        </div>

        <!-- Confirm Password -->
        <div>
            <label class="eternize-label">{{ __('Confirmar senha') }}</label>
            <input wire:model="password_confirmation" type="password" required autocomplete="new-password" placeholder="{{ __('Confirmar nova senha') }}" class="eternize-input">
        </div>

        <div class="flex items-center justify-end pt-2">
            <x-ui.button type="submit" class="w-full">
                {{ __('Redefinir senha') }}
            </x-ui.button>
        </div>
    </form>
</div>
