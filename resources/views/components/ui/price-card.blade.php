@props(['plan', 'highlight' => false])

<article @class([
    'keepsake-card relative flex h-full flex-col rounded-xl p-8',
    'scale-[1.02] border-2 border-primary-container shadow-[0px_20px_48px_rgba(45,45,45,0.08)]' => $highlight,
])>
    @if ($highlight)
        <span class="absolute -top-4 left-1/2 -translate-x-1/2 rounded-full bg-primary-container px-4 py-1 font-caption text-caption text-on-primary-container">MAIS ESCOLHIDO</span>
    @endif

    <span class="mb-4 font-label-md text-label-md uppercase tracking-wider text-primary">{{ $plan->name }}</span>
    <div class="mb-8 flex items-end gap-2">
        <span class="font-headline-md text-headline-md text-on-surface">{{ $plan->formattedPrice() }}</span>
        <span class="pb-1 font-caption text-caption text-on-surface-variant">pagamento único</span>
    </div>

    <ul class="mb-8 space-y-3">
        @foreach ($plan->displayFeatures() as $feature)
            <li class="flex items-center gap-3 font-body-md text-body-md text-on-surface-variant">
                <span class="material-symbols-outlined text-primary">check_circle</span>
                {{ $feature }}
            </li>
        @endforeach
    </ul>

    <x-ui.button class="mt-auto w-full" href="{{ route('pages.create') }}">
        Escolher plano
    </x-ui.button>
</article>
