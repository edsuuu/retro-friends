{{-- Fecha a gaveta ao navegar; no desktop o "open" já é false e o clique não muda nada. --}}
<nav class="flex-1 space-y-2">
    <x-ui.nav-link :href="route('dashboard')" icon="dashboard" :active="request()->routeIs('dashboard')" @click="open = false">
        Dashboard
    </x-ui.nav-link>

    <x-ui.nav-link :href="route('client.payments')" icon="payments" :active="request()->routeIs('client.payments')" @click="open = false">
        Pagamentos
    </x-ui.nav-link>

    <x-ui.nav-link :href="route('tickets.index')" icon="support_agent" :active="request()->routeIs('tickets.*')" @click="open = false">
        Ajuda
    </x-ui.nav-link>

    <x-ui.nav-link
        :href="route('profile.edit')"
        icon="settings"
        :active="request()->routeIs('profile.edit', 'security.edit', 'appearance.edit')"
        @click="open = false"
    >
        Conta
    </x-ui.nav-link>
</nav>
