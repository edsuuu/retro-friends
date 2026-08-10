<x-layout :title="__('Criar conta')" layout="auth">
    <div class="grid min-h-dvh w-full flex-1 grid-cols-1 md:grid-cols-2 md:items-stretch">
        <section class="relative hidden overflow-hidden bg-surface-container-highest md:block">
            <img src="https://images.unsplash.com/photo-1529156069898-49953e39b3ac?auto=format&fit=crop&w=1200&q=80" alt="Amizades e momentos" class="absolute inset-0 h-full w-full object-cover brightness-75">
            <div class="absolute inset-0 bg-gradient-to-t from-black/65 to-transparent"></div>
            <div class="absolute inset-x-12 bottom-12 text-white">
                <h1 class="mb-4 font-display-lg text-display-lg">Comece sua primeira memória.</h1>
                <p class="font-body-lg text-body-lg opacity-90">Crie uma conta para montar páginas de casais, amizades, aniversários e retrospectivas.</p>
            </div>
        </section>

        <section class="flex items-center justify-center bg-background px-margin-mobile pb-12 pt-28 md:px-margin-desktop md:pb-16 md:pt-32">
            <div class="w-full max-w-lg">
                <livewire:auth.register />
            </div>
        </section>
    </div>
</x-layout>
