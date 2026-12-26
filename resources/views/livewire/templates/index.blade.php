<div>
    <main class="retro-container py-8 md:py-14">
        <h1 class="font-title text-hero">Modelos</h1>
        <p class="mt-4 max-w-prose text-subtitle font-normal text-ink-2">Abra um modelo para ver a página inteira. Textos, datas e imagens são de exemplo e dão lugar aos seus.</p>

        <nav aria-label="Tipos de página" class="mt-6 flex flex-wrap gap-2">
            @foreach ($groups as $group)
                <a href="#{{ $group['type'] }}" class="btn btn-secondary">{{ $group['label'] }}</a>
            @endforeach
        </nav>

        @foreach ($groups as $group)
            <section id="{{ $group['type'] }}" class="mt-12 scroll-mt-20 md:mt-20">
                <h2 class="mb-5 font-title text-title md:mb-8">{{ $group['label'] }}</h2>

                <ul class="grid gap-6 md:grid-cols-2 lg:grid-cols-3 lg:gap-8">
                    @foreach ($group['templates'] as $template)
                        <li class="photo-frame relative">
                            <x-public.template-thumb :site="$template['site']" class="aspect-[4/5]" />

                            {{-- O link cobre o cartão inteiro. --}}
                            <a href="{{ $template['url'] }}" class="flex min-h-tap items-center justify-between gap-3 px-1 pt-2 text-lg font-semibold after:absolute after:inset-0" wire:navigate>
                                <span>{{ $template['name'] }}<span class="sr-only">, {{ $group['label'] }}</span></span>
                                <span class="material-symbols-outlined !text-2xl text-stamp" aria-hidden="true">arrow_forward</span>
                            </a>
                        </li>
                    @endforeach
                </ul>
            </section>
        @endforeach
    </main>

    <x-ui.footer />
</div>
