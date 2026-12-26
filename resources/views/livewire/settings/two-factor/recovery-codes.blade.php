<div class="rounded-control border border-line p-4" wire:cloak x-data="{ shown: false }">
    <h3 class="font-semibold">{{ __('Códigos de recuperação') }}</h3>
    <p class="mt-1 text-ink-2">{{ __('Com eles você entra mesmo sem o aparelho do 2FA. Guarde em um gerenciador de senhas.') }}</p>

    <div class="mt-4 flex flex-col gap-3 sm:flex-row">
        <x-ui.button variant="secondary" x-on:click="shown = ! shown" x-bind:aria-expanded="shown" aria-controls="recovery-codes-section">
            <span x-text="shown ? @js(__('Esconder códigos')) : @js(__('Ver códigos'))">{{ __('Ver códigos') }}</span>
        </x-ui.button>

        @if (filled($recoveryCodes))
            <x-ui.button variant="secondary" x-cloak x-show="shown" wire:click="regenerateRecoveryCodes" target="regenerateRecoveryCodes">
                {{ __('Gerar códigos novos') }}
            </x-ui.button>
        @endif
    </div>

    <div id="recovery-codes-section" x-cloak x-show="shown" class="mt-4 space-y-3">
        @error('recoveryCodes')
            <x-ui.notice tone="danger">{{ $message }}</x-ui.notice>
        @enderror

        @if (filled($recoveryCodes))
            <ul class="grid gap-1 rounded-control bg-paper-2 p-4 font-mono sm:grid-cols-2" aria-label="{{ __('Códigos de recuperação') }}">
                @foreach ($recoveryCodes as $code)
                    <li class="select-text">{{ $code }}</li>
                @endforeach
            </ul>

            <p class="text-small text-ink-2">{{ __('Each recovery code can be used once to access your account and will be removed after use. If you need more, click Gerar códigos novos above.') }}</p>
        @endif
    </div>
</div>
