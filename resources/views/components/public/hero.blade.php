@props(['site', 'preview' => false])

<section class="relative flex h-[680px] items-center justify-center overflow-hidden md:h-[760px]">
    <img src="{{ $site->coverImageUrl() }}" alt="{{ $site->title }}" class="absolute inset-0 h-full w-full object-cover brightness-[0.72]">

    <div class="relative z-10 mx-auto max-w-3xl px-margin-mobile text-center text-white">
        <span class="mb-6 block font-label-md text-label-md uppercase tracking-wider text-primary-container">{{ $site->type->label() }}</span>
        <h1 class="mb-6 font-display-lg text-display-lg-mobile drop-shadow-lg md:text-display-lg">{{ $site->title }}</h1>
        <p class="mx-auto max-w-xl font-body-lg text-body-lg opacity-95">
            {{ implode(' • ', $site->people_names ?? []) ?: 'Uma página feita para guardar uma história especial.' }}
        </p>
    </div>
</section>
