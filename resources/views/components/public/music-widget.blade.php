@props(['site'])

@if($site->music_url)
    <a href="{{ $site->music_url }}" target="_blank" rel="noreferrer" class="fixed bottom-[calc(var(--tabbar)+1rem)] left-[calc(var(--rail)+1rem)] z-40 flex max-w-xs items-center gap-4 rounded-xl border bg-card p-4 shadow-lg">
        <div class="flex h-12 w-12 items-center justify-center rounded-lg bg-primary-container text-on-primary-container">
            <span class="material-symbols-outlined">music_note</span>
        </div>
        <div>
            <div class="font-label-md text-label-md text-on-surface">Nossa música</div>
            <div class="font-caption text-caption text-on-surface-variant">Abrir link externo</div>
        </div>
    </a>
@endif
