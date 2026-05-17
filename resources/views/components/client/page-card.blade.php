@props(['site'])

<article class="keepsake-card rounded-xl transition-all duration-300 hover:-translate-y-1">
    <div class="relative aspect-[4/3] overflow-hidden">
        <img src="{{ $site->coverImageUrl() }}" alt="{{ $site->title }}" class="h-full w-full object-cover transition-transform duration-700 hover:scale-105">
        <div class="absolute right-4 top-4">
            <x-ui.status-badge :status="$site->status" />
        </div>
    </div>

    <div class="p-6">
        <div class="mb-3 flex items-start justify-between gap-3">
            <div>
                <p class="font-caption text-caption uppercase tracking-wider text-primary">{{ $site->type->label() }}</p>
            </div>
            @if($site->plan)
                <div x-data="{ open: false }" class="relative">
                    <button
                        @click="open = !open"
                        class="cursor-pointer inline-flex items-center gap-1 rounded-full px-2 py-1 text-xs font-semibold transition-colors whitespace-nowrap"
                        :class="open ? 'bg-primary text-on-primary' : 'bg-primary-container/30 text-primary hover:bg-primary-container/50'"
                        title="{{ $site->plan->name }}"
                        type="button"
                    >
                        <span class="material-symbols-outlined text-sm">info</span>
                        <span>{{ $site->plan->name }}</span>
                    </button>

                    <div
                        x-show="open"
                        @click.away="open = false"
                        x-cloak
                        class="absolute right-0 top-full z-50 mt-2 w-64 rounded-lg border border-outline-variant/30 bg-surface-container-high p-4 shadow-lg"
                    >
                        <h4 class="mb-2 font-label-md text-label-md text-primary">{{ $site->plan->name }}</h4>
                        <ul class="space-y-1">
                            @foreach($site->plan->features as $feature)
                                <li class="flex items-start gap-2 text-sm text-on-surface-variant">
                                    <span class="material-symbols-outlined text-xs text-primary mt-0.5">check_circle</span>
                                    <span>{{ $feature }}</span>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            @endif
        </div>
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
