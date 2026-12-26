<main>
    <div class="sticky top-[var(--sandbox-bar,0px)] z-50 border-b bg-card">
        <div class="retro-container flex min-h-16 items-center justify-between gap-3 py-2">
            <x-ui.button variant="secondary" href="{{ route('pages.edit', [$site, 'publicar']) }}" class="shrink-0">Voltar</x-ui.button>

            <p class="text-right font-medium">
                {{ $site->isPubliclyVisible() ? 'Prévia. A página está no ar.' : 'Prévia. A página ainda não foi publicada.' }}
            </p>
        </div>
    </div>

    @if (session('status'))
        <div class="retro-container py-4">
            <x-ui.notice tone="success">{{ session('status') }}</x-ui.notice>
        </div>
    @endif

    <x-public.template-preview :site="$site" />
</main>
