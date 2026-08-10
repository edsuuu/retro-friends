@props(['site', 'preview' => false])

@if($site->photos->isNotEmpty() || $preview)
    <section class="eternize-container py-section-gap">
        <div class="mb-12 flex flex-col justify-between gap-base md:flex-row md:items-end">
            <div>
                <span class="font-label-md text-label-md uppercase tracking-wider text-primary">{{ $site->type->galleryEyebrow() }}</span>
                <h2 class="font-headline-md text-headline-md text-on-surface">{{ $site->type->galleryTitle() }}</h2>
            </div>
        </div>

        <div class="grid auto-rows-[280px] grid-cols-1 gap-gutter md:grid-cols-12">
            @forelse($site->photos->take(4) as $photo)
                <div @class([
                    'overflow-hidden rounded-xl bg-surface-container-highest',
                    'md:col-span-8' => $loop->first || $loop->last,
                    'md:col-span-4' => ! $loop->first && ! $loop->last,
                ])>
                    <img src="{{ $photo->url() }}" alt="{{ $photo->caption ?: $site->title }}" class="h-full w-full object-cover transition-transform duration-700 hover:scale-105">
                </div>
            @empty
                <div class="flex flex-col items-center justify-center gap-2 rounded-xl border border-dashed border-outline-variant/50 bg-surface-container-low p-8 text-center md:col-span-12">
                    <span class="material-symbols-outlined text-4xl text-outline">add_photo_alternate</span>
                    <p class="font-body-md text-body-md text-on-surface-variant">Envie fotos na edição e elas aparecem aqui.</p>
                </div>
            @endforelse
        </div>
    </section>
@endif
