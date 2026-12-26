<x-layout title="Conta bloqueada" layout="auth">
    <x-auth.shell>
        <x-auth.heading title="Sua conta foi bloqueada">
            <p>O acesso ao painel não está mais disponível.</p>
        </x-auth.heading>

        @if (filled(session('blocked_reason')))
            <x-ui.notice tone="danger" class="mb-6"><strong>Motivo:</strong> {{ session('blocked_reason') }}</x-ui.notice>
        @endif

        <div class="flex flex-col gap-3 sm:flex-row">
            @if (filled(App\Models\SiteContent::value('footer.support')))
                <a href="{{ App\Models\SiteContent::value('footer.support') }}" class="btn btn-primary">Falar com o suporte</a>
            @endif

            <x-ui.button variant="secondary" href="{{ route('home') }}">Voltar para o início</x-ui.button>
        </div>
    </x-auth.shell>
</x-layout>
