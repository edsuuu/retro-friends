<nav class="space-y-2">
    <x-ui.nav-link :href="route('profile.edit')" icon="person" :active="request()->routeIs('profile.edit')">
        {{ __('Perfil') }}
    </x-ui.nav-link>

    <x-ui.nav-link :href="route('security.edit')" icon="lock" :active="request()->routeIs('security.edit')">
        {{ __('Segurança') }}
    </x-ui.nav-link>

    <x-ui.nav-link :href="route('appearance.edit')" icon="palette" :active="request()->routeIs('appearance.edit')">
        {{ __('Aparência') }}
    </x-ui.nav-link>
</nav>
