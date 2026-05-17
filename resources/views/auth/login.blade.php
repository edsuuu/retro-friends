<x-layout :title="__('Entrar')" layout="auth">
    <div class="grid min-h-[calc(100dvh-72px)] w-full grid-cols-1 overflow-hidden md:h-[calc(100dvh-72px)] md:grid-cols-2 md:items-stretch">
        <section class="relative hidden overflow-hidden bg-surface-container-highest md:block md:h-full">
            <img src="https://images.unsplash.com/photo-1519741497674-611481863552?auto=format&fit=crop&w=1200&q=80" alt="Memórias especiais" class="absolute inset-0 h-full w-full object-cover brightness-75">
            <div class="absolute inset-0 bg-gradient-to-t from-black/65 to-transparent"></div>
            <div class="absolute inset-x-12 bottom-12 text-white">
                <h1 class="mb-4 font-display-lg text-display-lg">Preserve cada detalhe.</h1>
                <p class="font-body-lg text-body-lg opacity-90">Entre para continuar criando páginas emocionais, elegantes e prontas para compartilhar.</p>
            </div>
        </section>

        <section class="flex items-center justify-center px-margin-mobile py-12 md:py-0 md:px-margin-desktop">
            <div class="w-full max-w-md">
                <livewire:auth.login />
            </div>
        </section>
    </div>
</x-layout>
