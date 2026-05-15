<main class="min-h-screen p-margin-mobile md:p-margin-desktop">
    <header class="mb-12">
        <h1 class="mb-2 font-display-lg text-display-lg-mobile text-primary md:text-display-lg">{{ __('Configurações') }}</h1>
        <p class="max-w-xl font-body-lg text-body-lg text-on-surface-variant">{{ __('Gerencie suas informações de perfil e conta.') }}</p>
    </header>

    <div class="flex items-start max-md:flex-col gap-10">
        <aside class="w-full md:w-[240px]">
            <nav class="space-y-2">
                <a href="{{ route('profile.edit') }}" class="flex items-center gap-3 rounded-lg px-4 py-3 font-label-md text-label-md {{ request()->routeIs('profile.edit') ? 'bg-primary-fixed/30 text-on-primary-fixed-variant' : 'text-on-secondary-fixed-variant hover:bg-surface-container-highest' }}" wire:navigate>
                    <span class="material-symbols-outlined">person</span>
                    {{ __('Perfil') }}
                </a>
                <a href="{{ route('security.edit') }}" class="flex items-center gap-3 rounded-lg px-4 py-3 font-label-md text-label-md {{ request()->routeIs('security.edit') ? 'bg-primary-fixed/30 text-on-primary-fixed-variant' : 'text-on-secondary-fixed-variant hover:bg-surface-container-highest' }}" wire:navigate>
                    <span class="material-symbols-outlined">lock</span>
                    {{ __('Segurança') }}
                </a>
                <a href="{{ route('appearance.edit') }}" class="flex items-center gap-3 rounded-lg px-4 py-3 font-label-md text-label-md {{ request()->routeIs('appearance.edit') ? 'bg-primary-fixed/30 text-on-primary-fixed-variant' : 'text-on-secondary-fixed-variant hover:bg-surface-container-highest' }}" wire:navigate>
                    <span class="material-symbols-outlined">palette</span>
                    {{ __('Aparência') }}
                </a>
            </nav>
        </aside>

        <section class="flex-1 max-w-2xl">
            <div class="keepsake-card rounded-2xl p-8">
                <h2 class="mb-2 font-headline-sm text-headline-sm text-primary">{{ __('Aparência') }}</h2>
                <p class="mb-8 font-body-md text-body-md text-on-surface-variant">{{ __('O produto usa apenas o tema claro por enquanto.') }}</p>

                <div class="rounded-lg border border-primary-container/30 bg-primary-container/10 p-4 font-body-md text-body-md text-on-primary-container">
                    {{ __('A aparência escura do Flux foi removida para manter a experiência visual consistente em todas as telas.') }}
                </div>
            </div>
        </section>
    </div>
</main>
