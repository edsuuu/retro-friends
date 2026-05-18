@props(['class' => ''])

<button
    type="button"
    aria-label="{{ __('Alternar tema') }}"
    title="{{ __('Alternar tema') }}"
    x-data="{
        theme: localStorage.getItem('theme') || 'light',
        init() {
            this.apply(this.theme, false);
            this.$watch('theme', value => this.apply(value, true));
        },
        toggle() {
            this.theme = this.isDark() ? 'light' : 'dark';
        },
        isDark() {
            if (this.theme === 'dark') return true;
            if (this.theme === 'system') return window.matchMedia('(prefers-color-scheme: dark)').matches;
            return false;
        },
        apply(value, persist) {
            const dark = value === 'dark' || (value === 'system' && window.matchMedia('(prefers-color-scheme: dark)').matches);
            document.documentElement.classList.toggle('dark', dark);
            document.documentElement.dataset.theme = dark ? 'dark' : 'light';
            try {
                localStorage.setItem('flux.appearance', dark ? 'dark' : 'light');
                if (persist) localStorage.setItem('theme', value);
            } catch (e) {}
            window.dispatchEvent(new CustomEvent('theme-changed', { detail: { theme: value, dark } }));
        },
    }"
    x-on:click="toggle()"
    x-on:theme-changed.window="theme = $event.detail.theme"
    {{ $attributes->merge(['class' => 'inline-flex h-10 w-10 items-center justify-center rounded-full text-on-surface-variant transition-colors hover:bg-surface-container-high hover:text-primary focus:outline-none focus-visible:ring-2 focus-visible:ring-primary '.$class]) }}
>
    <span class="material-symbols-outlined" x-show="!isDark()" x-cloak>light_mode</span>
    <span class="material-symbols-outlined" x-show="isDark()" x-cloak>dark_mode</span>
</button>
