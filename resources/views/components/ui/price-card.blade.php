{{-- Com "badge", o plano ganha o selo e a borda de destaque. --}}
@props(['plan', 'badge' => null])

<article {{ $attributes->class(['card relative flex h-full flex-col', '!border-2 !border-stamp shadow-lift' => $badge]) }}>
    <div class="flex flex-wrap items-center justify-between gap-2">
        <h3 class="font-title text-subtitle">{{ $plan->name }}</h3>

        @if ($badge)
            <span class="rounded-photo bg-stamp px-2.5 py-1 text-small font-semibold text-on-stamp">{{ $badge }}</span>
        @endif
    </div>

    <p class="mt-4 font-title text-title whitespace-nowrap">{{ $plan->formattedPrice() }}</p>
    <p class="text-ink-2">pagamento único</p>

    <ul class="my-6 space-y-3 border-t pt-6">
        @foreach ($plan->displayFeatures() as $feature)
            <li class="flex items-start gap-3">
                <span class="material-symbols-outlined mt-0.5 !text-xl text-film" aria-hidden="true">check</span>
                {{ $feature }}
            </li>
        @endforeach
    </ul>

    <x-ui.button class="mt-auto w-full" :variant="$badge ? 'primary' : 'secondary'" href="{{ route('dashboard') }}">
        Escolher plano<span class="sr-only"> {{ $plan->name }}</span>
    </x-ui.button>
</article>
