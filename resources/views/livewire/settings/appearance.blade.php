<x-settings.shell>
    <x-ui.card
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
        x-on:theme-changed.window="theme = $event.detail.theme"
    >
        <fieldset>
            <legend class="font-title text-subtitle">{{ __('Aparência') }}</legend>
            <p class="mt-1 mb-6 text-ink-2">{{ __('Vale para o painel e para as telas do Retro Friends neste navegador.') }}</p>

            <div class="grid gap-3 sm:grid-cols-3">
                <x-form.choice type="radio" name="theme" value="light" x-model="theme" label="{{ __('Claro') }}" description="{{ __('Padrão') }}" />
                <x-form.choice type="radio" name="theme" value="dark" x-model="theme" label="{{ __('Escuro') }}" description="{{ __('Melhor à noite') }}" />
                <x-form.choice type="radio" name="theme" value="system" x-model="theme" label="{{ __('Sistema') }}" description="{{ __('Segue o aparelho') }}" />
            </div>
        </fieldset>
    </x-ui.card>
</x-settings.shell>
