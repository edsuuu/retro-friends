@props(['site'])

<article class="keepsake-card overflow-hidden rounded-xl transition-all duration-300 hover:-translate-y-1">
    <div class="relative aspect-[4/3] overflow-hidden">
        <img src="{{ $site->coverImageUrl() }}" alt="{{ $site->title }}" class="h-full w-full object-cover transition-transform duration-700 hover:scale-105">
        <div class="absolute right-4 top-4">
            <x-ui.status-badge :status="$site->status" />
        </div>
    </div>

    <div class="p-6">
        <p class="mb-2 font-caption text-caption uppercase tracking-wider text-primary">{{ $site->type->label() }}</p>
        <h3 class="mb-5 font-headline-sm text-headline-sm text-on-surface">{{ $site->title }}</h3>

        <div class="flex items-center justify-between border-t border-outline-variant/20 pt-5">
            <div class="flex gap-4">
                <a href="{{ route('pages.edit', $site) }}" class="flex items-center gap-1 font-label-md text-label-md text-secondary hover:text-primary" wire:navigate>
                    <span class="material-symbols-outlined text-[20px]">edit</span>
                    Editar
                </a>
                <a href="{{ route('pages.preview', $site) }}" class="flex items-center gap-1 font-label-md text-label-md text-secondary hover:text-primary" wire:navigate>
                    <span class="material-symbols-outlined text-[20px]">visibility</span>
                    Ver
                </a>
            </div>
            @if($site->isPubliclyVisible())
                <a href="{{ route('pages.share', $site) }}" class="text-secondary hover:text-primary" wire:navigate title="Compartilhar">
                    <span class="material-symbols-outlined">share</span>
                </a>
            @else
                <a href="{{ route('pages.preview', $site) }}" class="text-outline hover:text-primary" wire:navigate title="Pagar para compartilhar">
                    <span class="material-symbols-outlined">lock</span>
                </a>
            @endif
        </div>
    </div>
</article>
