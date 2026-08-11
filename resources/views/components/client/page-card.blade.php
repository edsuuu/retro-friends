@props(['site'])

<article class="keepsake-card flex flex-col gap-4 rounded-xl p-4 transition-colors duration-300 hover:border-primary-container/60 sm:flex-row sm:items-center sm:gap-6">
    <a href="{{ route('pages.edit', $site) }}" class="relative aspect-[16/9] w-full shrink-0 overflow-hidden rounded-lg sm:aspect-[4/3] sm:w-40" wire:navigate title="Editar página">
        <img src="{{ $site->coverImageUrl() }}" alt="{{ $site->title }}" class="h-full w-full object-cover">
    </a>

    <div class="min-w-0 flex-1">
        <div class="mb-1 flex flex-wrap items-center gap-2">
            <p class="font-caption text-caption uppercase tracking-wider text-primary">{{ $site->type->label() }}</p>
            <x-ui.status-badge :status="$site->status" />

            @if ($site->plan)
                <div x-data="{ open: false }" class="relative">
                    <button
                        type="button"
                        x-on:click="open = ! open"
                        x-bind:class="open ? 'bg-primary text-on-primary' : 'bg-primary-container/30 text-primary hover:bg-primary-container/50'"
                        class="inline-flex cursor-pointer items-center gap-1 whitespace-nowrap rounded-full px-2 py-1 font-caption text-caption transition-colors"
                    >
                        <span class="material-symbols-outlined text-sm">info</span>
                        {{ $site->plan->name }}
                    </button>

                    <div
                        x-cloak
                        x-show="open"
                        x-on:click.away="open = false"
                        class="absolute left-0 top-full z-50 mt-2 w-64 rounded-lg border border-outline-variant/30 bg-surface-container-high p-4 shadow-lg"
                    >
                        <h4 class="mb-2 font-label-md text-label-md text-primary">{{ $site->plan->name }}</h4>
                        <ul class="space-y-1">
                            @foreach ($site->plan->features as $feature)
                                <li class="flex items-start gap-2 font-caption text-caption text-on-surface-variant">
                                    <span class="material-symbols-outlined mt-0.5 text-xs text-primary">check_circle</span>
                                    <span>{{ $feature }}</span>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            @endif
        </div>

        <h3 class="truncate font-headline-sm text-headline-sm text-on-surface">{{ $site->title ?: 'Rascunho sem título' }}</h3>

        <p class="mt-1 font-caption text-caption text-on-surface-variant">
            Atualizada em {{ $site->updated_at?->translatedFormat('d \d\e M \d\e Y') }}
        </p>
    </div>

    <div class="flex shrink-0 items-center gap-1 border-t border-outline-variant/20 pt-4 sm:border-l sm:border-t-0 sm:pl-6 sm:pt-0">
        <a href="{{ route('pages.edit', $site) }}" class="inline-flex h-10 w-10 items-center justify-center rounded-full text-secondary hover:bg-surface-container-high hover:text-primary" wire:navigate title="Editar">
            <span class="material-symbols-outlined">edit</span>
        </a>
        <a href="{{ route('pages.preview', $site) }}" class="inline-flex h-10 w-10 items-center justify-center rounded-full text-secondary hover:bg-surface-container-high hover:text-primary" wire:navigate title="Ver prévia">
            <span class="material-symbols-outlined">visibility</span>
        </a>

        <button
            type="button"
            wire:click="confirmDelete({{ $site->id }})"
            class="inline-flex h-10 w-10 cursor-pointer items-center justify-center rounded-full text-secondary hover:bg-error-container hover:text-error"
            title="Excluir página"
        >
            <span class="material-symbols-outlined">delete</span>
        </button>

        @if ($site->isPubliclyVisible())
            <a href="{{ route('pages.share', $site) }}" class="inline-flex h-10 w-10 items-center justify-center rounded-full text-secondary hover:bg-surface-container-high hover:text-primary" wire:navigate title="Compartilhar">
                <span class="material-symbols-outlined">share</span>
            </a>
        @else
            <button
                type="button"
                wire:click="choosePlanFor({{ $site->id }})"
                class="inline-flex h-10 w-10 cursor-pointer items-center justify-center rounded-full text-outline hover:bg-surface-container-high hover:text-primary"
                title="Escolher plano para publicar"
            >
                <span class="material-symbols-outlined">lock</span>
            </button>
        @endif
    </div>
</article>
