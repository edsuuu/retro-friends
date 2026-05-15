<div class="flex flex-col gap-6">
    <div class="flex w-full flex-col text-center">
        <h2 class="mb-2 font-headline-md text-headline-md text-primary">{{ __('Verifique seu e-mail') }}</h2>
        <p class="font-body-md text-body-md text-on-surface-variant">{{ __('Por favor, verifique seu endereço de e-mail clicando no link que acabamos de enviar.') }}</p>
    </div>

    @if (session('status') == 'verification-link-sent')
        <div class="rounded-lg bg-emerald-50 p-3 text-center text-sm font-medium text-emerald-700">
            {{ __('Um novo link de verificação foi enviado para o endereço de e-mail fornecido.') }}
        </div>
    @endif

    <div class="flex flex-col items-center justify-between space-y-3 pt-2">
        <x-ui.button wire:click="sendVerification" class="w-full">
            {{ __('Reenviar e-mail de verificação') }}
        </x-ui.button>

        <button wire:click="logout" class="text-sm font-label-md text-primary hover:underline cursor-pointer" data-test="logout-button">
            {{ __('Sair') }}
        </button>
    </div>
</div>
