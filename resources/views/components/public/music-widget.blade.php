@props(['site'])

{{-- O link vem do cliente: só http e https viram botão. --}}
@if (Str::isUrl((string) $site->music_url, ['http', 'https']))
    <aside aria-label="Música" class="border-y bg-card">
        <div class="page-width flex min-h-16 flex-wrap items-center justify-between gap-x-4 py-2">
            <p class="flex items-center gap-3 font-medium">
                <x-ui.icon name="music_note" class="!text-2xl text-stamp" />
                {{ $site->typeCopy('music', 'Nossa música') }}
            </p>

            <a href="{{ $site->music_url }}" target="_blank" rel="noopener noreferrer" class="text-link">
                Ouvir<span class="sr-only">, abre em outra aba</span>
                <x-ui.icon name="open_in_new" class="ml-1" />
            </a>
        </div>
    </aside>
@endif
