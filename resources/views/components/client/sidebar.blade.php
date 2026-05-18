@php
    $user = auth()->user();
    $nameParts = explode(' ', $user->name ?? '');
    $displayName = trim(implode(' ', array_slice($nameParts, 0, 2)));
@endphp

<div x-data="{ open: false }">
    {{-- Mobile top bar --}}
    <div class="fixed inset-x-0 top-0 z-40 flex items-center justify-between border-b border-outline-variant/20 bg-surface-container-low px-4 py-3 md:hidden">
        <div>
            <a href="{{ route('dashboard') }}" class="font-headline-sm text-headline-sm text-primary" wire:navigate>Eternize</a>
            <p class="font-label-md text-label-md text-secondary leading-none">Minhas memórias</p>
        </div>
        <button @click="open = true" type="button" aria-label="Abrir menu" class="cursor-pointer rounded-lg p-2 text-on-secondary-fixed-variant hover:bg-surface-container-highest">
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
            <button @click="open = false" type="button" class="cursor-pointer rounded-lg p-1 text-on-secondary-fixed-variant hover:bg-surface-container-highest">
                <span class="material-symbols-outlined">close</span>
            </button>
        </div>

        <div class="mb-8 flex items-center gap-3 rounded-lg border border-outline-variant/20 bg-surface-container p-3">
            <div class="flex h-10 w-10 items-center justify-center rounded-full bg-primary-container text-on-primary-container">
                <span class="material-symbols-outlined">account_circle</span>
            </div>
            <div class="min-w-0 flex-1">
                <p class="truncate font-label-md text-label-md text-primary">{{ $displayName }}</p>
            </div>
            <x-theme-toggle class="h-9 w-9" />
        </div>

        <nav class="flex-1 space-y-2">
            <a @click="open = false" href="{{ route('dashboard') }}" class="cursor-pointer flex items-center gap-3 rounded-lg px-4 py-3 font-label-md text-label-md {{ request()->routeIs('dashboard') ? 'bg-primary-fixed/30 text-on-primary-fixed-variant dark:bg-primary/20 dark:text-white' : 'text-on-secondary-fixed-variant hover:bg-surface-container-highest' }}" wire:navigate>
                <span class="material-symbols-outlined">dashboard</span>
                Dashboard
            </a>
            <a @click="open = false" href="{{ route('client.payments') }}" class="cursor-pointer flex items-center gap-3 rounded-lg px-4 py-3 font-label-md text-label-md {{ request()->routeIs('client.payments') ? 'bg-primary-fixed/30 text-on-primary-fixed-variant dark:bg-primary/20 dark:text-white' : 'text-on-secondary-fixed-variant hover:bg-surface-container-highest' }}" wire:navigate>
                <span class="material-symbols-outlined">payments</span>
                Pagamentos
            </a>
            <a @click="open = false" href="{{ route('profile.edit') }}" class="cursor-pointer flex items-center gap-3 rounded-lg px-4 py-3 font-label-md text-label-md {{ request()->routeIs('profile.edit', 'security.edit', 'appearance.edit') ? 'bg-primary-fixed/30 text-on-primary-fixed-variant dark:bg-primary/20 dark:text-white' : 'text-on-secondary-fixed-variant hover:bg-surface-container-highest' }}" wire:navigate>
                <span class="material-symbols-outlined">settings</span>
                Conta
            </a>
        </nav>

        <div class="mt-auto space-y-4 border-t border-outline-variant/20 pt-gutter">
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button class="cursor-pointer flex w-full items-center gap-3 rounded-lg px-4 py-3 font-label-md text-label-md text-on-secondary-fixed-variant hover:bg-surface-container-highest" type="submit">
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

        <div class="mb-8 flex items-center gap-3 rounded-lg border border-outline-variant/20 bg-surface-container p-3">
            <div class="flex h-10 w-10 items-center justify-center rounded-full bg-primary-container text-on-primary-container flex-shrink-0">
                <span class="material-symbols-outlined">account_circle</span>
            </div>
            <div class="min-w-0 flex-1">
                <p class="truncate font-label-md text-label-md text-primary">{{ $displayName }}</p>
            </div>
        </div>

        <nav class="flex-1 space-y-2">
            <a href="{{ route('dashboard') }}" class="cursor-pointer flex items-center gap-3 rounded-lg px-4 py-3 font-label-md text-label-md {{ request()->routeIs('dashboard') ? 'bg-primary-fixed/30 text-on-primary-fixed-variant dark:bg-primary/20 dark:text-white' : 'text-on-secondary-fixed-variant hover:bg-surface-container-highest' }}" wire:navigate>
                <span class="material-symbols-outlined">dashboard</span>
                Dashboard
            </a>
            <a href="{{ route('client.payments') }}" class="cursor-pointer flex items-center gap-3 rounded-lg px-4 py-3 font-label-md text-label-md {{ request()->routeIs('client.payments') ? 'bg-primary-fixed/30 text-on-primary-fixed-variant dark:bg-primary/20 dark:text-white' : 'text-on-secondary-fixed-variant hover:bg-surface-container-highest' }}" wire:navigate>
                <span class="material-symbols-outlined">payments</span>
                Pagamentos
            </a>
            <a href="{{ route('profile.edit') }}" class="cursor-pointer flex items-center gap-3 rounded-lg px-4 py-3 font-label-md text-label-md {{ request()->routeIs('profile.edit', 'security.edit', 'appearance.edit') ? 'bg-primary-fixed/30 text-on-primary-fixed-variant dark:bg-primary/20 dark:text-white' : 'text-on-secondary-fixed-variant hover:bg-surface-container-highest' }}" wire:navigate>
                <span class="material-symbols-outlined">settings</span>
                Conta
            </a>
        </nav>

        <div class="mt-auto space-y-4 border-t border-outline-variant/20 pt-gutter">
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button class="cursor-pointer flex w-full items-center gap-3 rounded-lg px-4 py-3 font-label-md text-label-md text-on-secondary-fixed-variant hover:bg-surface-container-highest" type="submit">
                    <span class="material-symbols-outlined">logout</span>
                    Sair
                </button>
            </form>
        </div>
    </aside>
</div>
