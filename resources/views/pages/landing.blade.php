<x-layout title="Eternize" layout="navbar">
    <main>
        <section class="eternize-container flex flex-col items-center py-section-gap text-center">
            <span class="mb-6 block font-label-md text-label-md uppercase tracking-wider text-primary">Páginas personalizadas para histórias reais</span>
            <h1 class="mb-8 max-w-4xl font-display-lg text-display-lg-mobile text-on-surface md:text-display-lg">
                Eternize momentos especiais em uma página pública, linda e fácil de compartilhar
            </h1>
            <p class="mb-12 max-w-2xl font-body-lg text-body-lg text-on-surface-variant">
                Crie uma experiência emocional com fotos, textos, datas importantes, contador de tempo, tema visual e QR Code para casais, amizades, aniversários e retrospectivas.
            </p>
            <div class="flex flex-col gap-gutter sm:flex-row">
                <x-ui.button href="{{ route('pages.create') }}">Criar minha página</x-ui.button>
                <x-ui.button variant="secondary" href="#exemplos">Ver exemplos</x-ui.button>
            </div>

            <div class="mt-section-gap w-full overflow-hidden rounded-xl border border-primary/10 bg-surface-container-lowest p-4 shadow-[0px_28px_80px_rgba(45,45,45,0.10)] dark:shadow-[0px_28px_80px_rgba(0,0,0,0.45)] md:p-8">
                <div class="grid overflow-hidden rounded-lg border border-outline-variant/20 bg-background md:grid-cols-2">
                    <img src="https://images.unsplash.com/photo-1519741497674-611481863552?auto=format&fit=crop&w=1400&q=80" alt="Exemplo de página pronta" class="h-full min-h-[360px] w-full object-cover">
                    <div class="flex flex-col justify-center p-8 text-left md:p-12">
                        <span class="mb-4 font-label-md text-label-md uppercase tracking-wider text-primary">Exemplo pronto</span>
                        <h2 class="mb-4 font-headline-md text-headline-md text-on-surface">Ana & Gabriel</h2>
                        <p class="mb-8 font-body-lg text-body-lg text-on-surface-variant">Uma página com contador desde o primeiro encontro, galeria afetiva, linha do tempo e QR Code para compartilhar.</p>
                        <div class="grid grid-cols-2 gap-4">
                            <div class="keepsake-card rounded-lg p-4 text-center">
                                <div class="font-headline-sm text-headline-sm text-primary">864</div>
                                <div class="font-caption text-caption text-secondary">dias juntos</div>
                            </div>
                            <div class="keepsake-card rounded-lg p-4 text-center">
                                <div class="font-headline-sm text-headline-sm text-primary">48</div>
                                <div class="font-caption text-caption text-secondary">fotos</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section class="bg-surface-container-low py-section-gap">
            <div class="eternize-container">
                <div class="mb-16 text-center">
                    <h2 class="eternize-section-title mb-4">Como funciona</h2>
                    <p class="font-body-md text-body-md text-on-surface-variant">Três passos simples para publicar uma memória premium.</p>
                </div>
                <div class="grid gap-gutter md:grid-cols-3">
                    @foreach([
                        ['palette', 'Escolha o tema', 'Selecione uma identidade visual que combine com casal, amizade, retrospectiva ou data sazonal.'],
                        ['auto_stories', 'Conte a história', 'Adicione nomes, data principal, mensagem, fotos, música e um slug personalizado.'],
                        ['share', 'Compartilhe', 'Revise a prévia, pague o plano e envie o link ou QR Code para quem importa.'],
                    ] as [$icon, $title, $text])
                        <article class="keepsake-card rounded-xl p-8 text-center">
                            <div class="mx-auto mb-8 flex h-16 w-16 items-center justify-center rounded-full bg-primary-container text-on-primary-container">
                                <span class="material-symbols-outlined text-[32px]">{{ $icon }}</span>
                            </div>
                            <h3 class="mb-4 font-headline-sm text-headline-sm text-on-surface">{{ $title }}</h3>
                            <p class="font-body-md text-body-md text-on-surface-variant">{{ $text }}</p>
                        </article>
                    @endforeach
                </div>
            </div>
        </section>

        <section
            id="exemplos"
            class="eternize-container py-section-gap"
            x-data="{
                move(direction) {
                    const track = this.$refs.track;
                    const reduced = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
                    track.scrollBy({ left: direction * track.clientWidth * 0.85, behavior: reduced ? 'auto' : 'smooth' });
                },
            }"
        >
            <div class="mb-12 flex flex-col justify-between gap-6 md:flex-row md:items-end">
                <div>
                    <h2 class="eternize-section-title mb-4">Exemplos de páginas</h2>
                    <p class="max-w-xl font-body-md text-body-md text-on-surface-variant">Cada tema tem seu próprio layout, ritmo e texto. Arraste para ver os quatro.</p>
                </div>

                <div class="flex gap-3">
                    <button
                        type="button"
                        @click="move(-1)"
                        aria-label="Ver exemplo anterior"
                        class="flex h-11 w-11 cursor-pointer items-center justify-center rounded-full border border-outline-variant/40 text-on-surface transition hover:border-primary-container hover:bg-primary-container/20 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary"
                    >
                        <span class="material-symbols-outlined">chevron_left</span>
                    </button>
                    <button
                        type="button"
                        @click="move(1)"
                        aria-label="Ver próximo exemplo"
                        class="flex h-11 w-11 cursor-pointer items-center justify-center rounded-full border border-outline-variant/40 text-on-surface transition hover:border-primary-container hover:bg-primary-container/20 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary"
                    >
                        <span class="material-symbols-outlined">chevron_right</span>
                    </button>
                </div>
            </div>

            <div
                x-ref="track"
                role="region"
                aria-label="Exemplos de páginas publicadas"
                tabindex="0"
                class="flex snap-x snap-mandatory gap-gutter overflow-x-auto pb-4 [scrollbar-width:none] focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-primary [&::-webkit-scrollbar]:hidden"
            >
                @foreach($examples as $example)
                    <article class="group relative w-[85%] shrink-0 snap-start overflow-hidden rounded-xl sm:w-[60%] lg:w-[38%]">
                        <img src="{{ $example['image'] }}" alt="Exemplo de página: {{ $example['title'] }}" class="h-[380px] w-full object-cover transition-transform duration-700 group-hover:scale-105">
                        <div class="absolute inset-0 flex flex-col justify-end bg-gradient-to-t from-black/75 via-black/20 to-transparent p-8">
                            <span class="mb-2 font-label-md text-label-md uppercase tracking-wider text-primary-container">{{ $example['tag'] }}</span>
                            <h3 class="mb-2 font-headline-sm text-headline-sm text-white">{{ $example['title'] }}</h3>
                            <p class="font-body-md text-body-md text-white/85">{{ $example['description'] }}</p>
                        </div>
                    </article>
                @endforeach
            </div>
        </section>

        <section id="planos" class="bg-surface-bright py-section-gap">
            <div class="eternize-container">
                <div class="mb-16 text-center">
                    <h2 class="eternize-section-title mb-4">Planos e preços</h2>
                    <p class="font-body-md text-body-md text-on-surface-variant">Escolha a duração e o limite de fotos ideal para sua história.</p>
                </div>
                <div class="grid gap-8 md:grid-cols-3">
                    @foreach($plans as $plan)
                        <x-ui.price-card :plan="$plan" :highlight="$plan->highlight" />
                    @endforeach
                </div>
            </div>
        </section>

        <section id="faq" class="mx-auto max-w-3xl px-margin-mobile py-section-gap">
            <h2 class="mb-10 text-center font-headline-md text-headline-md text-on-surface">Perguntas frequentes</h2>
            <x-ui.faq-item question="Por quanto tempo minha página fica no ar?">
                Depende do plano escolhido. Planos com duração definida exibem data de expiração; planos vitalícios ficam sem expiração programada.
            </x-ui.faq-item>
            <x-ui.faq-item question="Posso editar depois de pagar?">
                Sim. O cliente pode voltar ao painel, editar conteúdo, trocar fotos e pré-visualizar antes de compartilhar novamente.
            </x-ui.faq-item>
            <x-ui.faq-item question="A página tem QR Code?">
                Sim. Cada página publicada gera link público e QR Code para convites, presentes e redes sociais.
            </x-ui.faq-item>
        </section>

        <section class="eternize-container pb-section-gap">
            <div class="rounded-2xl bg-primary-container p-12 text-center md:p-20">
                <h2 class="mb-6 font-display-lg text-display-lg-mobile text-on-primary-container md:text-display-lg">Crie uma lembrança pronta para emocionar</h2>
                <p class="mx-auto mb-10 max-w-2xl font-body-lg text-body-lg text-on-primary-fixed-variant">Uma página personalizada leva poucos minutos para montar e pode virar presente, surpresa ou retrospectiva do ano.</p>
                <x-ui.button href="{{ route('pages.create') }}">Criar minha página agora</x-ui.button>
            </div>
        </section>
    </main>

    <x-ui.footer />
</x-layout>
