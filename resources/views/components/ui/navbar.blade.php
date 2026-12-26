@props(['context' => 'public'])

<header class="sticky top-0 z-50 border-b bg-paper">
    <nav aria-label="Menu principal" class="page-width flex min-h-16 items-center justify-between gap-2">
        <a href="{{ route('home') }}" class="brand" wire:navigate>Retro Friends</a>

        @if ($context === 'checkout')
            <div class="flex items-center gap-2 font-medium text-ink-2">
                <span class="material-symbols-outlined" aria-hidden="true">lock</span>
                <span class="max-sm:sr-only">Checkout seguro</span>
                <x-theme-toggle />
            </div>
        @elseif ($context === 'auth')
            <x-theme-toggle />
        @else
            <div class="hidden items-center lg:flex">
                <a href="{{ route('templates.index') }}" class="nav-item" wire:navigate>Modelos</a>
                <a href="{{ url('/#planos') }}" class="nav-item" wire:navigate>Planos</a>
                <a href="{{ url('/#faq') }}" class="nav-item" wire:navigate>Perguntas</a>
            </div>

            <div class="flex items-center gap-1 sm:gap-3">
                <x-theme-toggle />

                {{-- No celular cabe um botão só, e quem já tem conta não acha a entrada em outro lugar. --}}
                @auth
                    <x-ui.button variant="secondary" href="{{ route('dashboard') }}">Painel</x-ui.button>
                    <x-ui.button href="{{ route('dashboard') }}" class="max-sm:hidden">Criar minha página</x-ui.button>
                @else
                    <x-ui.button variant="secondary" href="{{ route('login') }}">Entrar</x-ui.button>
                    <x-ui.button href="{{ route('register') }}" class="max-sm:hidden">Criar minha página</x-ui.button>
                @endauth
            </div>
        @endif
    </nav>
</header>
