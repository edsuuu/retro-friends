@props(['site'])

{{-- O link vem do cliente: só http e https viram botão. --}}
@if (Str::isUrl((string) $site->music_url, ['http', 'https']))
    <aside aria-label="Música" class="border-y bg-card">
        <div class="retro-container flex min-h-16 flex-wrap items-center justify-between gap-x-4 py-2">
            <p class="flex items-center gap-3 font-medium">
                <span class="material-symbols-outlined !text-2xl text-stamp" aria-hidden="true">music_note</span>
                {{ $site->typeCopy('music', 'Nossa música') }}
            </p>

            <a href="{{ $site->music_url }}" target="_blank" rel="noopener noreferrer" class="text-link">
                Ouvir<span class="sr-only">, abre em outra aba</span>
                <span class="material-symbols-outlined ml-1" aria-hidden="true">open_in_new</span>
            </a>
        </div>
    </aside>
@endif
