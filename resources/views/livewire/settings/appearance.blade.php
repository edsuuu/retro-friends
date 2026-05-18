<main class="min-h-screen p-margin-mobile md:p-margin-desktop">
    <header class="mb-12">
        <h1 class="mb-2 font-display-lg text-display-lg-mobile text-primary md:text-display-lg">{{ __('Configurações') }}</h1>
        <p class="max-w-xl font-body-lg text-body-lg text-on-surface-variant">{{ __('Gerencie suas informações de perfil e conta.') }}</p>
    </header>

    <div class="flex items-start max-md:flex-col gap-10">
        <aside class="w-full md:w-[240px]">
            <nav class="space-y-2">
                <a href="{{ route('profile.edit') }}" class="flex items-center gap-3 rounded-lg px-4 py-3 font-label-md text-label-md {{ request()->routeIs('profile.edit') ? 'bg-primary-fixed/30 text-on-primary-fixed-variant dark:bg-primary/20 dark:text-white' : 'text-on-secondary-fixed-variant hover:bg-surface-container-highest' }}" wire:navigate>
                    <span class="material-symbols-outlined">person</span>
                    {{ __('Perfil') }}
                </a>
                <a href="{{ route('security.edit') }}" class="flex items-center gap-3 rounded-lg px-4 py-3 font-label-md text-label-md {{ request()->routeIs('security.edit') ? 'bg-primary-fixed/30 text-on-primary-fixed-variant dark:bg-primary/20 dark:text-white' : 'text-on-secondary-fixed-variant hover:bg-surface-container-highest' }}" wire:navigate>
                    <span class="material-symbols-outlined">lock</span>
                    {{ __('Segurança') }}
                </a>
                <a href="{{ route('appearance.edit') }}" class="flex items-center gap-3 rounded-lg px-4 py-3 font-label-md text-label-md {{ request()->routeIs('appearance.edit') ? 'bg-primary-fixed/30 text-on-primary-fixed-variant dark:bg-primary/20 dark:text-white' : 'text-on-secondary-fixed-variant hover:bg-surface-container-highest' }}" wire:navigate>
                    <span class="material-symbols-outlined">palette</span>
                    {{ __('Aparência') }}
                </a>
            </nav>
        </aside>

        <section class="flex-1 max-w-2xl">
            <div class="keepsake-card rounded-2xl p-8"
                 x-data="{
                    theme: localStorage.getItem('theme') || 'light',
                    apply(value) {
                        const dark = value === 'dark' || (value === 'system' && window.matchMedia('(prefers-color-scheme: dark)').matches);
                        document.documentElement.classList.toggle('dark', dark);
                        document.documentElement.dataset.theme = dark ? 'dark' : 'light';
                        try {
                            localStorage.setItem('theme', value);
                            localStorage.setItem('flux.appearance', dark ? 'dark' : 'light');
                        } catch (e) {}
                        window.dispatchEvent(new CustomEvent('theme-changed', { detail: { theme: value, dark } }));
                    },
                    init() {
                        this.$watch('theme', value => this.apply(value));
                    },
                 }"
                 x-on:theme-changed.window="theme = $event.detail.theme">
                <h2 class="mb-2 font-headline-sm text-headline-sm text-primary">{{ __('Aparência') }}</h2>
                <p class="mb-8 font-body-md text-body-md text-on-surface-variant">{{ __('Escolha como o Eternize aparece para você. O tema claro é o padrão; o escuro é opcional.') }}</p>

                <div class="grid grid-cols-1 gap-4 sm:grid-cols-3">
                    <label class="cursor-pointer">
                        <input type="radio" x-model="theme" value="light" class="peer sr-only">
                        <div class="rounded-xl border-2 border-outline-variant/40 bg-surface-container-lowest p-4 transition-all hover:border-primary peer-checked:border-primary peer-checked:bg-primary-fixed/20">
                            <div class="mb-3 flex items-center justify-center">
                                <span class="material-symbols-outlined text-3xl text-primary">light_mode</span>
                            </div>
                            <div class="text-center">
                                <div class="font-label-md text-label-md text-on-surface">{{ __('Claro') }}</div>
                                <div class="font-caption text-caption text-on-surface-variant">{{ __('Padrão') }}</div>
                            </div>
                        </div>
                    </label>

                    <label class="cursor-pointer">
                        <input type="radio" x-model="theme" value="dark" class="peer sr-only">
                        <div class="rounded-xl border-2 border-outline-variant/40 bg-surface-container-lowest p-4 transition-all hover:border-primary peer-checked:border-primary peer-checked:bg-primary-fixed/20">
                            <div class="mb-3 flex items-center justify-center">
                                <span class="material-symbols-outlined text-3xl text-primary">dark_mode</span>
                            </div>
                            <div class="text-center">
                                <div class="font-label-md text-label-md text-on-surface">{{ __('Escuro') }}</div>
                                <div class="font-caption text-caption text-on-surface-variant">{{ __('Opcional') }}</div>
                            </div>
                        </div>
                    </label>

                    <label class="cursor-pointer">
                        <input type="radio" x-model="theme" value="system" class="peer sr-only">
                        <div class="rounded-xl border-2 border-outline-variant/40 bg-surface-container-lowest p-4 transition-all hover:border-primary peer-checked:border-primary peer-checked:bg-primary-fixed/20">
                            <div class="mb-3 flex items-center justify-center">
                                <span class="material-symbols-outlined text-3xl text-primary">desktop_windows</span>
                            </div>
                            <div class="text-center">
                                <div class="font-label-md text-label-md text-on-surface">{{ __('Sistema') }}</div>
                                <div class="font-caption text-caption text-on-surface-variant">{{ __('Segue o SO') }}</div>
                            </div>
                        </div>
                    </label>
                </div>

                <p class="mt-6 font-caption text-caption text-on-surface-variant">
                    {{ __('Sua escolha é salva neste navegador e aplicada em todas as páginas.') }}
                </p>
            </div>
        </section>
    </div>
</main>
