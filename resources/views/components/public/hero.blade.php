@props(['site', 'preview' => false])

@php
    $layout = $site->theme?->layout_key ?? 'classic-photo';
    $clean = $layout === 'clean';
@endphp

<section class="{{ $clean ? 'subtle-pattern border-b border-primary-container/20 py-section-gap' : 'relative flex h-[680px] items-center justify-center overflow-hidden md:h-[760px]' }}">
    @unless($clean)
        <img src="{{ $site->coverImageUrl() }}" alt="{{ $site->title }}" class="absolute inset-0 h-full w-full object-cover brightness-[0.72]">
    @endunless

    <div class="relative z-10 mx-auto max-w-3xl px-margin-mobile text-center {{ $clean ? 'text-on-surface' : 'text-white' }}">
        <span class="mb-6 block font-label-md text-label-md uppercase tracking-wider {{ $clean ? 'text-primary' : 'text-primary-container' }}">{{ $site->type->label() }}</span>
        <h1 class="mb-6 font-display-lg text-display-lg-mobile md:text-display-lg {{ $clean ? 'text-primary' : 'drop-shadow-lg' }}">{{ $site->title }}</h1>
        <p class="mx-auto max-w-xl font-body-lg text-body-lg {{ $clean ? 'text-on-surface-variant' : 'opacity-95' }}">
            {{ implode(' • ', $site->people_names ?? []) ?: 'Uma página feita para guardar uma história especial.' }}
        </p>
    </div>
</section>
