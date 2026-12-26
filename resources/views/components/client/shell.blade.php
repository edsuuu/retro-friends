{{-- Casca da área do cliente: barra embaixo no celular, lateral a partir de 1024 px. --}}
@props(['links' => [
    ['route' => 'dashboard', 'match' => ['dashboard', 'pages.*'], 'icon' => 'photo_library', 'label' => 'Páginas'],
    ['route' => 'client.payments', 'match' => ['client.payments'], 'icon' => 'payments', 'label' => 'Pagamentos'],
    ['route' => 'tickets.index', 'match' => ['tickets.*'], 'icon' => 'support_agent', 'label' => 'Ajuda'],
    ['route' => 'profile.edit', 'match' => ['profile.edit', 'security.edit', 'appearance.edit'], 'icon' => 'account_circle', 'label' => 'Conta'],
]])

<header class="client-header flex items-center justify-between gap-2 border-b bg-paper py-2 pr-2 pl-edge lg:hidden">
    <a href="{{ route('dashboard') }}" class="brand" wire:navigate>Retro Friends</a>

    <div class="flex items-center">
        <x-theme-toggle />

        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="flex min-h-tap items-center rounded-control px-3 font-medium text-ink-2 hover:text-ink">Sair</button>
        </form>
    </div>
</header>

<aside class="side-nav fixed top-0 left-0 hidden h-screen w-64 flex-col border-r bg-paper-2 p-4 lg:flex">
    <a href="{{ route('dashboard') }}" class="brand mb-6 px-4" wire:navigate>Retro Friends</a>

    <nav aria-label="Menu principal" class="flex-1 space-y-1">
        @foreach ($links as $link)
            <x-ui.nav-link :href="route($link['route'])" :icon="$link['icon']" :active="request()->routeIs(...$link['match'])">{{ $link['label'] }}</x-ui.nav-link>
        @endforeach
    </nav>

    <div class="border-t pt-4">
        <div class="mb-1 flex items-center justify-between gap-2 pl-4">
            <p class="truncate font-medium text-ink">{{ auth()->user()?->shortName() }}</p>
            <x-theme-toggle />
        </div>

        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="nav-item w-full">
                <span class="material-symbols-outlined" aria-hidden="true">logout</span>
                Sair
            </button>
        </form>
    </div>
</aside>

<button
    type="button"
    onclick="document.documentElement.classList.toggle('sidebar-hidden'); localStorage.setItem('sidebar', document.documentElement.classList.contains('sidebar-hidden') ? 'hidden' : 'shown')"
    class="sidebar-toggle hidden size-11 items-center justify-center rounded-control text-ink-2 hover:bg-card hover:text-ink lg:inline-flex"
    aria-label="Mostrar ou ocultar o menu"
>
    <span class="material-symbols-outlined" aria-hidden="true">menu</span>
</button>

<div class="app-content min-w-0 flex-1">
    {{ $slot }}
</div>

<nav aria-label="Menu principal" class="tabbar lg:hidden">
    @foreach ($links as $link)
        <a href="{{ route($link['route']) }}" wire:navigate @if (request()->routeIs(...$link['match'])) aria-current="page" @endif>
            <span class="material-symbols-outlined" aria-hidden="true">{{ $link['icon'] }}</span>
            {{ $link['label'] }}
        </a>
    @endforeach
</nav>
