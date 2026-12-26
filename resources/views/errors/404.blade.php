<x-layout title="Página não encontrada" layout="auth">
    <x-auth.shell>
        <p class="date-stamp mb-5 !text-base">404</p>
        <x-auth.heading title="Página não encontrada">O endereço pode estar errado, ou a página saiu do ar porque o plano venceu ou o dono a apagou.</x-auth.heading>

        <div class="flex flex-col gap-3 sm:flex-row">
            <x-ui.button href="{{ route('home') }}">Ir para o início</x-ui.button>
            <x-ui.button variant="secondary" href="{{ route('templates.index') }}">Ver modelos</x-ui.button>
        </div>
    </x-auth.shell>
</x-layout>
