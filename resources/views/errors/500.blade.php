<x-layout title="Algo falhou do nosso lado" layout="auth">
    <x-auth.shell>
        <p class="date-stamp mb-5 !text-base">500</p>
        <x-auth.heading title="Algo falhou do nosso lado">O erro foi registrado. Espere alguns instantes e tente de novo.</x-auth.heading>

        <div class="flex flex-col gap-3 sm:flex-row">
            <x-ui.button onclick="location.reload()">Tentar de novo</x-ui.button>
            <x-ui.button variant="secondary" href="{{ route('home') }}">Ir para o início</x-ui.button>
        </div>
    </x-auth.shell>
</x-layout>
