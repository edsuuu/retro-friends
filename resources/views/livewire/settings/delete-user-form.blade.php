<div class="card">
    <h2 class="font-title text-subtitle">{{ __('Excluir a conta') }}</h2>
    <p class="mt-1 mb-6 text-ink-2">{{ __('Apaga a conta com as páginas, as fotos e os textos. Não dá para desfazer.') }}</p>

    <x-ui.button variant="danger" class="w-full sm:w-auto" onclick="document.getElementById('delete-account').showModal()">{{ __('Excluir conta') }}</x-ui.button>

    <x-ui.modal id="delete-account" title="{{ __('Excluir a sua conta?') }}">
        <form wire:submit="deleteUser" class="space-y-6">
            <p class="text-ink-2">{{ __('Tudo que está nela é apagado de vez. Digite sua senha para confirmar.') }}</p>

            <x-form.input id="delete_password" label="{{ __('Senha') }}" wire="password" type="password" autocomplete="current-password" required />

            <div class="flex flex-col-reverse gap-3 sm:flex-row sm:justify-end">
                <x-ui.button variant="secondary" onclick="this.closest('dialog').close()">{{ __('Cancelar') }}</x-ui.button>
                <x-ui.button type="submit" variant="danger" target="deleteUser">{{ __('Excluir conta') }}</x-ui.button>
            </div>
        </form>
    </x-ui.modal>
</div>
