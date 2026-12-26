<footer class="mt-auto border-t bg-paper-2">
    <div class="retro-container flex flex-col items-center justify-between gap-5 py-8 text-center sm:flex-row sm:text-left">
        <div>
            <div class="brand">Retro Friends</div>
            <p class="text-small text-ink-2">© {{ now()->year }} Retro Friends. {{ App\Models\SiteContent::value('footer.text') }}</p>
        </div>

        <nav aria-label="Rodapé" class="flex flex-wrap justify-center gap-x-5 sm:justify-end">
            <a href="{{ route('templates.index') }}" class="inline-flex min-h-tap min-w-tap items-center justify-center text-base text-ink-2 hover:text-stamp" wire:navigate>Modelos</a>

            @foreach (App\Models\SiteContent::value('footer.links') as $link)
                @if (filled($link['url'] ?? null))
                    <a href="{{ $link['url'] }}" class="inline-flex min-h-tap min-w-tap items-center justify-center text-base text-ink-2 hover:text-stamp">{{ $link['label'] }}</a>
                @endif
            @endforeach
        </nav>
    </div>
</footer>
