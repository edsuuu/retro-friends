@props(['site'])

@php
    $photos = $site->photos->take(4);
    $fallbacks = [
        'https://images.unsplash.com/photo-1519741497674-611481863552?auto=format&fit=crop&w=1200&q=80',
        'https://images.unsplash.com/photo-1529156069898-49953e39b3ac?auto=format&fit=crop&w=1200&q=80',
        'https://images.unsplash.com/photo-1511285560929-80b456fea0bc?auto=format&fit=crop&w=1200&q=80',
        'https://images.unsplash.com/photo-1529634597503-139d3726fed5?auto=format&fit=crop&w=1200&q=80',
    ];
@endphp

<section class="eternize-container py-section-gap">
    <div class="mb-12 flex flex-col justify-between gap-base md:flex-row md:items-end">
        <div>
            <span class="font-label-md text-label-md uppercase tracking-wider text-primary">Galeria de afetos</span>
            <h2 class="font-headline-md text-headline-md text-on-surface">Momentos eternizados</h2>
        </div>
    </div>

    <div class="grid auto-rows-[280px] grid-cols-1 gap-gutter md:grid-cols-12">
        @forelse($photos as $photo)
            <div class="{{ $loop->first || $loop->last ? 'md:col-span-8' : 'md:col-span-4' }} overflow-hidden rounded-xl bg-surface-container-highest">
                <img src="{{ $photo->url() }}" alt="{{ $photo->caption ?: $site->title }}" class="h-full w-full object-cover transition-transform duration-700 hover:scale-105">
            </div>
        @empty
            @foreach($fallbacks as $image)
                <div class="{{ $loop->first || $loop->last ? 'md:col-span-8' : 'md:col-span-4' }} overflow-hidden rounded-xl bg-surface-container-highest">
                    <img src="{{ $image }}" alt="Memória especial" class="h-full w-full object-cover transition-transform duration-700 hover:scale-105">
                </div>
            @endforeach
        @endforelse
    </div>
</section>
