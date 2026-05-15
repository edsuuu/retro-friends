<main class="mx-auto max-w-[1000px] px-margin-mobile py-section-gap md:px-margin-desktop">
    <header class="mb-section-gap text-center">
        <span class="material-symbols-outlined mb-3 text-5xl text-primary" style="font-variation-settings: 'FILL' 1;">check_circle</span>
        <h1 class="mb-4 font-display-lg text-display-lg-mobile text-on-surface md:text-display-lg">
            {{ $site->isPubliclyVisible() ? 'Sua página está pronta para compartilhar' : 'Finalize o pagamento para compartilhar' }}
        </h1>
        <p class="mx-auto max-w-2xl font-body-lg text-body-lg text-on-surface-variant">
            {{ $site->isPubliclyVisible() ? 'Copie o link, use o QR Code ou envie pelas redes sociais.' : 'O link público e o QR Code só ficam disponíveis depois da confirmação do pagamento.' }}
        </p>
    </header>

    @unless($site->isPubliclyVisible())
        <section class="keepsake-card mb-gutter rounded-xl p-8 text-center">
            <p class="mx-auto mb-6 max-w-2xl font-body-md text-body-md text-on-surface-variant">
                Sua página ainda está em {{ mb_strtolower($site->status->label()) }}. Você pode revisar a prévia, editar os dados ou escolher um plano para publicar.
            </p>
            <div class="flex flex-col justify-center gap-3 sm:flex-row">
                <x-ui.button variant="secondary" href="{{ route('pages.preview', $site) }}">Voltar ao preview</x-ui.button>
                <x-ui.button href="{{ route('pages.preview', $site) }}">Escolher plano e pagar</x-ui.button>
            </div>
        </section>
    @endunless

    <div class="grid gap-gutter md:grid-cols-12 {{ $site->isPubliclyVisible() ? '' : 'pointer-events-none opacity-50' }}">
        <section class="space-y-gutter md:col-span-7">
            <div class="keepsake-card flex flex-col items-center gap-gutter rounded-xl p-8 md:flex-row">
                @if($site->isPubliclyVisible())
                    <img src="{{ $qrCode }}" alt="QR Code" class="h-48 w-48 rounded-lg border border-outline-variant/30 bg-white p-2">
                @else
                    <div class="flex h-48 w-48 items-center justify-center rounded-lg border border-dashed border-outline-variant/50 bg-surface-container-low">
                        <span class="material-symbols-outlined text-5xl text-outline">lock</span>
                    </div>
                @endif
                <div>
                    <h2 class="mb-3 font-headline-sm text-headline-sm text-primary">QR Code</h2>
                    <p class="font-body-md text-body-md text-on-surface-variant">{{ $site->isPubliclyVisible() ? 'Use em convites, presentes, cartões ou telas para abrir a página instantaneamente.' : 'Disponível somente após a publicação.' }}</p>
                </div>
            </div>

            <div class="keepsake-card rounded-xl p-8">
                <h2 class="mb-4 font-label-md text-label-md uppercase tracking-wider text-on-surface-variant">Link público</h2>
                <div class="flex flex-col gap-base sm:flex-row">
                    <input readonly value="{{ $site->isPubliclyVisible() ? $site->publicLink() : 'Link liberado após pagamento aprovado' }}" class="eternize-input flex-1">
                    @if($site->isPubliclyVisible())
                        <x-ui.button x-data x-on:click="navigator.clipboard?.writeText('{{ $site->publicLink() }}')">Copiar link</x-ui.button>
                    @endif
                </div>
            </div>

            <div class="keepsake-card rounded-xl p-8">
                <h2 class="mb-4 font-label-md text-label-md uppercase tracking-wider text-on-surface-variant">Redes sociais</h2>
                <div class="flex flex-wrap gap-3">
                    @if($site->isPubliclyVisible())
                        <a href="https://wa.me/?text={{ urlencode($site->publicLink()) }}" target="_blank" class="rounded-full border border-outline-variant/40 px-5 py-3 font-label-md text-label-md text-on-surface hover:bg-surface-container-low">WhatsApp</a>
                        <button class="rounded-full border border-outline-variant/40 px-5 py-3 font-label-md text-label-md text-on-surface hover:bg-surface-container-low" type="button">Instagram</button>
                        <button x-data x-on:click="navigator.clipboard?.writeText('{{ $site->publicLink() }}')" class="rounded-full border border-outline-variant/40 px-5 py-3 font-label-md text-label-md text-on-surface hover:bg-surface-container-low" type="button">Copiar</button>
                    @else
                        <button class="rounded-full border border-outline-variant/40 px-5 py-3 font-label-md text-label-md text-on-surface" type="button" disabled>WhatsApp</button>
                        <button class="rounded-full border border-outline-variant/40 px-5 py-3 font-label-md text-label-md text-on-surface" type="button" disabled>Instagram</button>
                        <button class="rounded-full border border-outline-variant/40 px-5 py-3 font-label-md text-label-md text-on-surface" type="button" disabled>Copiar</button>
                    @endif
                </div>
            </div>
        </section>

        <aside class="md:col-span-5">
            <div class="keepsake-card sticky top-24 overflow-hidden rounded-xl">
                <img src="{{ $site->coverImageUrl() }}" alt="{{ $site->title }}" class="aspect-video w-full object-cover">
                <div class="p-6">
                    <p class="mb-2 font-caption text-caption uppercase tracking-wider text-primary">Prévia do link</p>
                    <h2 class="mb-2 font-headline-sm text-headline-sm text-on-surface">{{ $site->title }}</h2>
                    <p class="line-clamp-3 font-body-md text-body-md text-on-surface-variant">{{ $site->message }}</p>
                </div>
            </div>
        </aside>
    </div>

    <div class="mt-section-gap flex flex-col items-center gap-4 text-center">
        <h2 class="font-headline-sm text-headline-sm text-primary">Deseja fazer algum ajuste final?</h2>
        <div class="flex gap-gutter">
            <x-ui.button variant="secondary" href="{{ route('pages.edit', $site) }}">Voltar para edição</x-ui.button>
            <x-ui.button href="{{ $site->isPubliclyVisible() ? route('public-sites.show', $site->slug) : route('pages.preview', $site) }}">
                {{ $site->isPubliclyVisible() ? 'Visualizar página' : 'Voltar ao preview' }}
            </x-ui.button>
        </div>
    </div>
</main>
