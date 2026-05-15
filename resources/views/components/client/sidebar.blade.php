<aside class="fixed left-0 top-0 z-40 hidden h-screen w-64 flex-col border-r border-outline-variant/20 bg-surface-container-low p-gutter md:flex">
    <div class="mb-10">
        <a href="{{ route('dashboard') }}" class="font-headline-sm text-headline-sm text-primary" wire:navigate>Eternize</a>
        <p class="font-label-md text-label-md text-secondary">Minhas memórias</p>
    </div>

    <nav class="flex-1 space-y-2">
        <a href="{{ route('dashboard') }}" class="flex items-center gap-3 rounded-lg px-4 py-3 font-label-md text-label-md {{ request()->routeIs('dashboard') ? 'bg-primary-fixed/30 text-on-primary-fixed-variant' : 'text-on-secondary-fixed-variant hover:bg-surface-container-highest' }}" wire:navigate>
            <span class="material-symbols-outlined">dashboard</span>
            Dashboard
        </a>
        <a href="{{ route('pages.create') }}" class="flex items-center gap-3 rounded-lg px-4 py-3 font-label-md text-label-md {{ request()->routeIs('pages.*') ? 'bg-primary-fixed/30 text-on-primary-fixed-variant' : 'text-on-secondary-fixed-variant hover:bg-surface-container-highest' }}" wire:navigate>
            <span class="material-symbols-outlined">auto_stories</span>
            Minhas páginas
        </a>
        <a href="{{ route('client.payments') }}" class="flex items-center gap-3 rounded-lg px-4 py-3 font-label-md text-label-md {{ request()->routeIs('client.payments') ? 'bg-primary-fixed/30 text-on-primary-fixed-variant' : 'text-on-secondary-fixed-variant hover:bg-surface-container-highest' }}" wire:navigate>
            <span class="material-symbols-outlined">payments</span>
            Pagamentos
        </a>
        <a href="{{ route('profile.edit') }}" class="flex items-center gap-3 rounded-lg px-4 py-3 font-label-md text-label-md text-on-secondary-fixed-variant hover:bg-surface-container-highest" wire:navigate>
            <span class="material-symbols-outlined">settings</span>
            Conta
        </a>
    </nav>

    <div class="mt-auto space-y-4 border-t border-outline-variant/20 pt-gutter">
        <x-ui.button class="w-full" href="{{ route('pages.create') }}">
            <span class="material-symbols-outlined">add</span>
            Nova página
        </x-ui.button>
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button class="flex w-full items-center gap-3 rounded-lg px-4 py-3 font-label-md text-label-md text-on-secondary-fixed-variant hover:bg-surface-container-highest" type="submit">
                <span class="material-symbols-outlined">logout</span>
                Sair
            </button>
        </form>
    </div>
</aside>
