<div>
    @if($site->status !== \App\Enums\CoupleSiteStatus::Active)
        <div class="sticky top-0 z-50 border-b border-amber-200 bg-amber-50 px-margin-mobile py-3 text-center font-label-md text-label-md text-amber-800">
            Esta página é uma prévia e ainda não está publicada.
        </div>
    @endif

    <div class="sticky top-0 z-40 border-b border-outline-variant/20 bg-background/90 backdrop-blur">
        <div class="eternize-container flex flex-col justify-between gap-3 py-4 md:flex-row md:items-center">
            <a href="{{ route('pages.edit', $site) }}" class="font-label-md text-label-md text-primary" wire:navigate>Editar</a>
            @unless($site->status === \App\Enums\CoupleSiteStatus::Active)
                <div class="flex flex-wrap gap-3">
                    @forelse($plans as $plan)
                        <a href="{{ route('checkout', [$site, $plan]) }}" class="rounded-lg border border-primary-container px-4 py-2 font-caption text-caption text-primary hover:bg-primary-container/20" wire:navigate>
                            {{ $plan->name }} · {{ $plan->formattedPrice() }}
                        </a>
                    @empty
                        <span class="font-caption text-caption text-on-surface-variant">Os planos estão indisponíveis no momento. Tente novamente em alguns minutos.</span>
                    @endforelse
                </div>
            @endunless
        </div>
    </div>

    <x-public.hero :site="$site" preview />
    <x-public.counter :site="$site" />
    <section class="bg-surface-container-low py-section-gap">
        <div class="mx-auto max-w-3xl px-margin-mobile text-center">
            <p class="font-headline-sm text-headline-sm italic text-primary break-words whitespace-pre-wrap">"{{ $site->message ?: 'Sua mensagem aparecerá aqui.' }}"</p>
        </div>
    </section>
    <x-public.gallery :site="$site" />
    <x-public.timeline :site="$site" />
    <x-ui.footer />
</div>
