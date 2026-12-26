<x-layout title="A tela ficou aberta tempo demais" layout="auth">
    <x-auth.shell>
        <p class="date-stamp mb-5 !text-base">419</p>
        <x-auth.heading title="A tela ficou aberta tempo demais">Por segurança, o envio não foi aceito. Volte, recarregue a tela e envie de novo.</x-auth.heading>

        <div class="flex flex-col gap-3 sm:flex-row">
            <x-ui.button onclick="history.back()">Voltar</x-ui.button>
            <x-ui.button variant="secondary" href="{{ route('home') }}">Ir para o início</x-ui.button>
        </div>
    </x-auth.shell>
</x-layout>
