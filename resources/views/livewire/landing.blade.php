<div>
    <main>
        <section class="retro-container py-8 md:py-14">
            <h1 class="max-w-6xl font-title text-hero">{{ $content['hero']['title'] }}</h1>

            <div class="mt-6 grid gap-8 md:mt-10 lg:grid-cols-12 lg:gap-12">
                <figure class="photo-frame lg:order-2 lg:col-span-7" style="--turn: 1">
                    <x-public.template-thumb :site="$example" class="template-thumb-lg aspect-[4/5] sm:aspect-auto sm:h-96 lg:h-[28rem]" />

                    <figcaption>
                        <span>Exemplo: modelo Polaroid</span>
                        <a href="{{ route('templates.show', ['couple', 'polaroid']) }}" class="text-link" wire:navigate>Abrir inteiro</a>
                    </figcaption>
                </figure>

                <div class="lg:order-1 lg:col-span-5">
                    <p class="max-w-prose text-subtitle font-normal text-ink-2">{{ $content['hero']['text'] }}</p>

                    <div class="mt-6 flex flex-col gap-3 sm:flex-row sm:flex-wrap md:mt-8">
                        <x-ui.button href="{{ route('dashboard') }}">{{ $content['hero']['primary'] }}</x-ui.button>
                        <x-ui.button variant="secondary" href="{{ route('templates.index') }}">{{ $content['hero']['secondary'] }}</x-ui.button>
                    </div>
                </div>
            </div>
        </section>

        <section id="exemplos" class="album-sheet page-section text-on-album">
            <div class="retro-container">
                <h2 class="font-title text-title">{{ $content['models']['title'] }}</h2>
                <p class="mt-3 max-w-prose text-subtitle font-normal">{{ $content['models']['text'] }}</p>

                <ul class="mt-8 grid grid-cols-2 gap-3 sm:gap-6 md:mt-12 lg:grid-cols-4">
                    @foreach ($types as $type)
                        <li class="photo-frame relative !p-2 hover:z-10 md:!p-3" style="--turn: {{ [-2, 1.5, -1, 2.5][$loop->index] }}">
                            <img src="{{ $type['image'] }}" alt="" class="aspect-square">
                            <a href="{{ $type['url'] }}" class="flex min-h-tap items-center justify-between gap-1 px-1 pt-2 font-semibold text-ink after:absolute after:inset-0" wire:navigate>
                                {{ $type['label'] }}
                                <span class="material-symbols-outlined text-stamp max-sm:!hidden" aria-hidden="true">arrow_forward</span>
                            </a>
                        </li>
                    @endforeach
                </ul>
            </div>
        </section>

        <section class="page-section">
            <div class="retro-container">
                <h2 class="font-title text-title">{{ $content['steps']['title'] }}</h2>
                <p class="mt-3 max-w-prose text-ink-2 md:text-lg">{{ $content['steps']['text'] }}</p>

                <ol class="mt-8 grid gap-8 md:mt-12 md:grid-cols-3 md:gap-10">
                    @foreach ($content['steps']['items'] as $step)
                        <li class="border-t-4 border-stamp pt-4">
                            <p class="font-mono text-title text-stamp" aria-hidden="true">{{ $loop->iteration }}</p>
                            <h3 class="mt-3 font-title text-subtitle">{{ $step['title'] }}</h3>
                            <p class="mt-2 max-w-prose text-ink-2 md:text-lg">{{ $step['text'] }}</p>
                        </li>
                    @endforeach
                </ol>
            </div>
        </section>

        <section id="planos" class="page-section scroll-mt-16 bg-paper-2">
            <div class="retro-container">
                <h2 class="font-title text-title">{{ $content['plans']['title'] }}</h2>
                <p class="mt-3 max-w-prose text-ink-2 md:text-lg">{{ $content['plans']['text'] }}</p>

                <div class="mt-8 grid gap-6 md:mt-12 lg:grid-cols-3">
                    @foreach ($plans as $plan)
                        <x-ui.price-card :plan="$plan" :badge="$plan->highlight ? $content['plans']['badge'] : null" />
                    @endforeach
                </div>
            </div>
        </section>

        <section id="faq" class="page-section scroll-mt-16">
            <div class="retro-container grid gap-6 lg:grid-cols-12 lg:gap-12">
                <h2 class="font-title text-title lg:col-span-4">{{ $content['faq']['title'] }}</h2>

                <div class="border-t lg:col-span-8">
                    @foreach ($content['faq']['items'] as $item)
                        <x-ui.faq-item :question="$item['question']">{{ $item['answer'] }}</x-ui.faq-item>
                    @endforeach
                </div>
            </div>
        </section>

        <section class="album-sheet page-section text-on-album">
            <div class="retro-container flex flex-col gap-8 lg:flex-row lg:items-end lg:justify-between lg:gap-16">
                <div>
                    <h2 class="max-w-4xl font-title text-hero">{{ $content['closing']['title'] }}</h2>
                    <p class="mt-5 max-w-prose text-subtitle font-normal">{{ $content['closing']['text'] }}</p>
                </div>

                <x-ui.button variant="secondary" href="{{ route('dashboard') }}" class="shrink-0">{{ $content['closing']['button'] }}</x-ui.button>
            </div>
        </section>
    </main>

    <x-ui.footer />
</div>
