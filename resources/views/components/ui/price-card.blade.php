@props(['plan', 'highlight' => false])

@php
    $features = $plan instanceof \App\Models\Plan ? $plan->displayFeatures() : data_get($plan, 'features', []);
    $name = $plan instanceof \App\Models\Plan ? $plan->name : data_get($plan, 'name');
    $price = $plan instanceof \App\Models\Plan ? $plan->formattedPrice() : data_get($plan, 'price');
@endphp

<article class="keepsake-card relative flex h-full flex-col rounded-xl p-8 {{ $highlight ? 'scale-[1.02] border-2 border-primary-container shadow-[0px_20px_48px_rgba(45,45,45,0.08)]' : '' }}">
    @if($highlight)
        <span class="absolute -top-4 left-1/2 -translate-x-1/2 rounded-full bg-primary-container px-4 py-1 font-caption text-caption text-on-primary-container">MAIS ESCOLHIDO</span>
    @endif

    <span class="mb-4 font-label-md text-label-md uppercase tracking-wider text-primary">{{ $name }}</span>
    <div class="mb-8 flex items-end gap-2">
        <span class="font-headline-md text-headline-md text-on-surface">{{ $price }}</span>
        <span class="pb-1 font-caption text-caption text-on-surface-variant">pagamento único</span>
    </div>

    <ul class="mb-8 space-y-3">
        @foreach($features as $feature)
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
