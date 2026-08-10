@props(['site'])

@if($site->music_url)
    <a href="{{ $site->music_url }}" target="_blank" rel="noreferrer" class="fixed bottom-gutter left-gutter z-40 flex max-w-xs items-center gap-4 rounded-xl border border-primary-container/20 bg-surface-container-lowest/90 p-4 shadow-lg backdrop-blur">
        <div class="flex h-12 w-12 items-center justify-center rounded-lg bg-primary-container text-on-primary-container">
            <span class="material-symbols-outlined">music_note</span>
        </div>
        <div>
            <div class="font-label-md text-label-md text-on-surface">{{ $site->type->musicTitle() }}</div>
            <div class="font-caption text-caption text-on-surface-variant">Abrir link externo</div>
        </div>
    </a>
@endif
