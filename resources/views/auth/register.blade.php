<x-layout :title="__('Criar conta')" layout="auth">
    <div class="mx-auto grid min-h-[calc(100vh-72px)] w-full max-w-container-max grid-cols-1 overflow-hidden py-section-gap md:grid-cols-2">
        <section class="hidden bg-surface-container-highest md:block">
            <div class="relative h-full overflow-hidden">
                <img src="https://images.unsplash.com/photo-1529156069898-49953e39b3ac?auto=format&fit=crop&w=1200&q=80" alt="Amizades e momentos" class="absolute inset-0 h-full w-full object-cover brightness-75">
                <div class="absolute inset-0 bg-gradient-to-t from-black/65 to-transparent"></div>
                <div class="absolute bottom-12 left-12 right-12 text-white">
                    <h1 class="mb-4 font-display-lg text-display-lg">Comece sua primeira memória.</h1>
                    <p class="font-body-lg text-body-lg opacity-90">Crie uma conta para montar páginas de casais, amizades, aniversários e retrospectivas.</p>
                </div>
            </div>
        </section>

        <section class="flex items-start justify-center px-margin-mobile pt-10 pb-16 md:items-center md:py-0 md:px-margin-desktop">
            <div class="w-full max-w-md">
                <livewire:auth.register />
            </div>
        </section>
    </div>
</x-layout>
