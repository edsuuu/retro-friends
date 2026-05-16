<div x-data="{ open: false }">
    {{-- Mobile top bar --}}
    <div class="fixed inset-x-0 top-0 z-40 flex items-center justify-between border-b border-outline-variant/20 bg-surface-container-low px-4 py-3 md:hidden">
        <div>
            <a href="{{ route('dashboard') }}" class="font-headline-sm text-headline-sm text-primary" wire:navigate>Eternize</a>
            <p class="font-label-md text-label-md text-secondary leading-none">Minhas memórias</p>
        </div>
        <button @click="open = true" type="button" aria-label="Abrir menu" class="rounded-lg p-2 text-on-secondary-fixed-variant hover:bg-surface-container-highest">
            <span class="material-symbols-outlined">menu</span>
        </button>
    </div>

    {{-- Mobile backdrop --}}
    <div
        x-show="open"
        x-cloak
        @click="open = false"
        x-transition:enter="transition-opacity ease-out duration-200"
        x-transition:enter-start="opacity-0"
        x-transition:enter-end="opacity-100"
        x-transition:leave="transition-opacity ease-in duration-150"
        x-transition:leave-start="opacity-100"
        x-transition:leave-end="opacity-0"
        class="fixed inset-0 z-50 bg-black/50 md:hidden"
    ></div>

    {{-- Mobile drawer --}}
    <aside
        x-show="open"
        x-cloak
        @keydown.escape.window="open = false"
        x-transition:enter="transition-transform ease-out duration-200"
        x-transition:enter-start="-translate-x-full"
        x-transition:enter-end="translate-x-0"
        x-transition:leave="transition-transform ease-in duration-150"
        x-transition:leave-start="translate-x-0"
        x-transition:leave-end="-translate-x-full"
        class="fixed left-0 top-0 z-[60] flex h-screen w-64 flex-col border-r border-outline-variant/20 bg-surface-container-low p-gutter md:hidden"
    >
        <div class="mb-10 flex items-start justify-between">
            <div>
                <a href="{{ route('dashboard') }}" class="font-headline-sm text-headline-sm text-primary" wire:navigate>Eternize</a>
                <p class="font-label-md text-label-md text-secondary">Minhas memórias</p>
            </div>
            <button @click="open = false" type="button" class="rounded-lg p-1 text-on-secondary-fixed-variant hover:bg-surface-container-highest">
                <span class="material-symbols-outlined">close</span>
            </button>
        </div>

        <nav class="flex-1 space-y-2">
            <a @click="open = false" href="{{ route('dashboard') }}" class="flex items-center gap-3 rounded-lg px-4 py-3 font-label-md text-label-md {{ request()->routeIs('dashboard') ? 'bg-primary-fixed/30 text-on-primary-fixed-variant' : 'text-on-secondary-fixed-variant hover:bg-surface-container-highest' }}" wire:navigate>
                <span class="material-symbols-outlined">dashboard</span>
                Dashboard
            </a>
            <a @click="open = false" href="{{ route('pages.create') }}" class="flex items-center gap-3 rounded-lg px-4 py-3 font-label-md text-label-md {{ request()->routeIs('pages.*') ? 'bg-primary-fixed/30 text-on-primary-fixed-variant' : 'text-on-secondary-fixed-variant hover:bg-surface-container-highest' }}" wire:navigate>
                <span class="material-symbols-outlined">auto_stories</span>
                Minhas páginas
            </a>
            <a @click="open = false" href="{{ route('client.payments') }}" class="flex items-center gap-3 rounded-lg px-4 py-3 font-label-md text-label-md {{ request()->routeIs('client.payments') ? 'bg-primary-fixed/30 text-on-primary-fixed-variant' : 'text-on-secondary-fixed-variant hover:bg-surface-container-highest' }}" wire:navigate>
                <span class="material-symbols-outlined">payments</span>
                Pagamentos
            </a>
            <a @click="open = false" href="{{ route('profile.edit') }}" class="flex items-center gap-3 rounded-lg px-4 py-3 font-label-md text-label-md text-on-secondary-fixed-variant hover:bg-surface-container-highest" wire:navigate>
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

    {{-- Desktop sidebar --}}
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
</div>
