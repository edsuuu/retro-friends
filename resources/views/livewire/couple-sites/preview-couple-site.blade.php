<div>
    {{-- Aviso e menu grudam juntos: dois sticky no mesmo top-0 se sobrepunham. --}}
    <div class="sticky top-0 z-50">
        @unless ($site->isPubliclyVisible())
            <div class="border-b border-amber-200 bg-amber-50 px-margin-mobile py-3 text-center font-label-md text-label-md text-amber-800">
                Esta página é uma prévia e ainda não está publicada.
            </div>
        @endunless

        <div class="border-b border-outline-variant/20 bg-background/90 backdrop-blur">
            <div class="retro-container flex flex-col justify-between gap-3 py-4 md:flex-row md:items-center">
                <a href="{{ route('pages.edit', $site) }}" class="font-label-md text-label-md text-primary" wire:navigate>Editar</a>
                @unless ($site->isPubliclyVisible())
                    <div class="flex flex-wrap gap-3">
                        @foreach ($plans as $plan)
                            <a href="{{ route('checkout', [$site, $plan]) }}" class="rounded-lg border border-primary-container px-4 py-2 font-caption text-caption text-primary hover:bg-primary-container/20" wire:navigate>
                                {{ $plan->name }} · {{ $plan->formattedPrice() }}
                            </a>
                        @endforeach
                    </div>
                @endunless
            </div>
        </div>
    </div>

    <x-public.template-preview :site="$site" />
</div>
