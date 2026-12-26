@props(['site'])

<article {{ $attributes->class('flex flex-col rounded-card border bg-card p-4 shadow-short') }}>
    <a href="{{ route('pages.edit', $site) }}" class="block overflow-hidden rounded-photo" wire:navigate tabindex="-1" aria-hidden="true">
        <img src="{{ $site->coverImageUrl() }}" alt="" loading="lazy" class="aspect-[16/9] w-full object-cover">
    </a>

    <div class="mt-4 flex flex-wrap items-center justify-between gap-2">
        <span class="font-medium text-ink-2">{{ $site->type->label() }}</span>
        <x-ui.status-badge :status="$site->status" />
    </div>

    <h2 class="mt-2 line-clamp-2 font-title text-subtitle [overflow-wrap:anywhere]">{{ $site->title ?: 'Rascunho sem título' }}</h2>

    <p class="mt-1 mb-4 text-small text-ink-2">
        Atualizada em {{ $site->updated_at?->translatedFormat('d \d\e M \d\e Y') }}@if ($site->plan), plano {{ $site->plan->name }}@endif
    </p>

    <div class="mt-auto flex items-center gap-1 border-t pt-4">
        <x-ui.button variant="secondary" href="{{ route('pages.edit', $site) }}" class="flex-1 px-3">
            Editar<span class="sr-only"> {{ $site->title }}</span>
        </x-ui.button>

        <x-ui.button variant="ghost" icon="visibility" label="Ver prévia" href="{{ route('pages.preview', $site) }}" />

        @if ($site->isPubliclyVisible())
            <x-ui.button variant="ghost" icon="share" label="Compartilhar" href="{{ route('pages.share', $site) }}" />
        @else
            <x-ui.button variant="ghost" icon="rocket_launch" label="Escolher plano para publicar" wire:click="choosePlanFor({{ $site->id }})" />
        @endif

        <x-ui.button variant="ghost" icon="delete" label="Excluir página" class="!text-danger" wire:click="confirmDelete({{ $site->id }})" />
    </div>
</article>
