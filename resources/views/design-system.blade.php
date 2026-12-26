<x-layout title="Design system">
    <main class="page-width py-10 md:py-14">
        <header class="mb-10 grid gap-8 lg:grid-cols-12 lg:items-end">
            <div class="lg:col-span-7">
                <h1 class="font-title text-hero">Papel e carimbo</h1>
                <p class="mt-4 max-w-prose text-subtitle font-normal text-ink-2">
                    O Retro Friends guarda lembranças. O visual vem do álbum de fotos: papel, foto na moldura e data
                    carimbada. Uma cor só pede ação.
                </p>
            </div>

            <div class="album-sheet hidden rounded-card p-6 sm:block lg:col-span-5">
                <div class="mx-auto grid max-w-md grid-cols-2 items-start gap-4">
                    <x-ui.photo-frame src="/images/album/estrada.svg" caption="Amizade" turn="-3" />
                    <x-ui.photo-frame class="mt-8" src="/images/album/praia.svg" caption="Casal" turn="2" />
                </div>
            </div>
        </header>

        <div class="lg:grid lg:grid-cols-12 lg:gap-8">
            <nav aria-label="Nesta página" class="mb-10 lg:sticky lg:top-20 lg:col-span-3 lg:mb-0 lg:self-start">
                <ul class="flex flex-wrap gap-x-5 lg:flex-col">
                    @foreach (['cores' => 'Cores', 'letra' => 'Letra', 'espaco' => 'Espaço, raio e sombra', 'movimento' => 'Movimento', 'botoes' => 'Botões', 'campos' => 'Campos', 'papel' => 'Papel e foto', 'avisos' => 'Avisos e selos', 'navegacao' => 'Navegação', 'janela' => 'Janela e lista vazia', 'modelos' => 'Páginas e modelos'] as $id => $label)
                        <li><a href="#{{ $id }}" class="text-link">{{ $label }}</a></li>
                    @endforeach
                </ul>
            </nav>

            <div class="min-w-0 lg:col-span-9">
                <x-design.section id="cores" title="Cores">
                    <x-slot:intro>O contraste é medido agora, neste navegador, contra o fundo indicado. Texto pede 4,5 para 1; borda de controle, 3 para 1.</x-slot:intro>

                    <div class="grid gap-4 md:grid-cols-2">
                        @foreach (['light' => 'Claro', 'dark' => 'Escuro'] as $theme => $themeLabel)
                            <div
                                data-theme="{{ $theme }}"
                                class="rounded-card border bg-paper p-4 text-ink md:p-6"
                                x-data="{
                                    read(name) { return getComputedStyle($root).getPropertyValue(name).trim() },
                                    light(name) {
                                        const [red, green, blue] = this.read(name).match(/[0-9a-f]{2}/gi)
                                            .map((part) => parseInt(part, 16) / 255)
                                            .map((part) => part <= 0.04045 ? part / 12.92 : ((part + 0.055) / 1.055) ** 2.4);

                                        return 0.2126 * red + 0.7152 * green + 0.0722 * blue;
                                    },
                                    contrast(front, back) {
                                        const [low, high] = [this.light(front), this.light(back)].sort((a, b) => a - b);

                                        return ((high + 0.05) / (low + 0.05)).toLocaleString('pt-BR', { maximumFractionDigits: 1 });
                                    },
                                }"
                            >
                                <h3 class="mb-4 text-lg font-semibold">{{ $themeLabel }}</h3>

                                <ul class="space-y-3">
                                    @foreach ([
                                        ['paper', 'Fundo da página', null],
                                        ['paper-2', 'Faixa e fundo de apoio', null],
                                        ['card', 'Cartão, campo e moldura', null],
                                        ['ink', 'Texto', 'paper'],
                                        ['ink-2', 'Texto de apoio', 'paper'],
                                        ['line', 'Borda de controle', 'paper'],
                                        ['stamp', 'Ação e data carimbada', 'paper'],
                                        ['on-stamp', 'Texto sobre a ação', 'stamp'],
                                        ['film', 'Etapa feita', 'paper'],
                                        ['ok', 'Deu certo', 'card'],
                                        ['warn', 'Atenção', 'card'],
                                        ['danger', 'Erro e exclusão', 'card'],
                                        ['date', 'Só enfeite, nunca texto', null],
                                        ['album', 'Folha do álbum', null],
                                        ['on-album', 'Texto sobre a folha do álbum', 'album'],
                                    ] as [$token, $use, $back])
                                        <li class="flex items-center gap-3">
                                            <span class="size-11 shrink-0 rounded-control border border-line" style="background-color: var(--{{ $token }})"></span>
                                            <span class="min-w-0 flex-1">
                                                <span class="block font-mono text-small font-medium">--{{ $token }} <span class="text-ink-2" x-text="read('--{{ $token }}')"></span></span>
                                                <span class="block text-small text-ink-2">{{ $use }}</span>
                                            </span>
                                            @if ($back)
                                                <span class="shrink-0 text-right font-mono text-small" title="Contraste sobre --{{ $back }}"><span x-text="contrast('--{{ $token }}', '--{{ $back }}')"></span> : 1</span>
                                            @endif
                                        </li>
                                    @endforeach
                                </ul>
                            </div>
                        @endforeach
                    </div>
                </x-design.section>

                <x-design.section id="letra" title="Letra">
                    <x-slot:intro>Bricolage Grotesque nos títulos, Instrument Sans no texto e DM Mono em data e número. O tamanho cresce com a tela e nunca fica abaixo de 14 px.</x-slot:intro>

                    <dl class="space-y-6">
                        @foreach ([
                            ['font-title text-hero', '36 a 72 px', 'Guarde momentos'],
                            ['font-title text-title', '28 a 44 px', 'Sua primeira história'],
                            ['font-title text-subtitle', '20 a 26 px', 'Título de cartão'],
                            ['text-body', '16 a 18 px', 'Texto corrido, com linha de até 65 letras para a leitura não cansar.'],
                            ['text-small', '14 px, o piso', 'Ajuda de campo e legenda curta.'],
                            ['font-mono text-body', '16 a 18 px', '0123456789 / R$ : %'],
                        ] as [$classes, $size, $sample])
                            <div class="border-b pb-5">
                                <dt class="mb-2 flex flex-wrap justify-between gap-x-4 font-mono text-small text-ink-2"><span>{{ $classes }}</span><span>{{ $size }}</span></dt>
                                <dd class="{{ $classes }} break-words">{{ $sample }}</dd>
                            </div>
                        @endforeach
                    </dl>
                </x-design.section>

                <x-design.section id="espaco" title="Espaço, raio e sombra">
                    <div class="grid gap-10 md:grid-cols-2">
                        <ul class="space-y-2">
                            @foreach ([1 => 4, 2 => 8, 3 => 12, 4 => 16, 5 => 24, 6 => 32, 7 => 48, 8 => 64, 9 => 96] as $step => $pixels)
                                <li class="flex items-center gap-4 font-mono text-small">
                                    <span class="w-24 shrink-0">--space-{{ $step }}</span>
                                    <span class="h-4 rounded-photo bg-film" style="width: var(--space-{{ $step }})"></span>
                                    <span class="text-ink-2">{{ $pixels }} px</span>
                                </li>
                            @endforeach
                        </ul>

                        <ul class="grid grid-cols-2 gap-4 font-mono text-small sm:grid-cols-3 md:grid-cols-2 lg:grid-cols-3">
                            <li class="flex min-h-28 items-end rounded-photo border border-line bg-card p-3">photo, 4 px</li>
                            <li class="flex min-h-28 items-end rounded-control border border-line bg-card p-3">control, 10 px</li>
                            <li class="flex min-h-28 items-end rounded-card border border-line bg-card p-3">card, 16 px</li>
                            <li class="flex min-h-28 items-end rounded-card bg-card p-3 shadow-short">shadow-short</li>
                            <li class="flex min-h-28 items-end rounded-card bg-card p-3 shadow-lift">shadow-lift</li>
                        </ul>
                    </div>
                </x-design.section>

                <x-design.section id="movimento" title="Movimento">
                    <x-slot:intro>Três tempos e uma curva só, cubic-bezier(.2, .7, .2, 1). Com movimento reduzido no aparelho, tudo vira zero e nada anda.</x-slot:intro>

                    <div x-data="{ replay() { $root.querySelectorAll('.slide-demo').forEach((box) => box.getAnimations().forEach((move) => { move.cancel(); move.play() })) } }">
                        <ul class="space-y-4">
                            @foreach (['fast' => '120 ms, toque', 'mid' => '240 ms, painel', 'slow' => '480 ms, entrada'] as $token => $use)
                                <li>
                                    <p class="mb-1 font-mono text-small">--{{ $token }} <span class="text-ink-2">{{ $use }}</span></p>
                                    <div class="rounded-control bg-paper-2 p-2">
                                        <div class="slide-demo flex justify-end" style="animation-duration: var(--{{ $token }})"><span class="size-10 rounded-photo bg-stamp"></span></div>
                                    </div>
                                </li>
                            @endforeach
                        </ul>

                        <button type="button" class="btn btn-secondary mt-4" x-on:click="replay()">
                            <x-ui.icon name="replay" />
                            Repetir
                        </button>
                    </div>
                </x-design.section>

                <x-design.section id="botoes" title="Botões">
                    <div class="space-y-10">
                        <x-design.demo title="Variantes" note="Um primário por tela. O perigo só aparece em ação que apaga algo.">@verbatim
<div class="flex flex-wrap gap-3">
    <x-ui.button>Criar página</x-ui.button>
    <x-ui.button variant="secondary">Ver exemplos</x-ui.button>
    <x-ui.button variant="ghost">Agora não</x-ui.button>
    <x-ui.button variant="danger">Excluir</x-ui.button>
</div>
                        @endverbatim</x-design.demo>

                        <x-design.demo title="Estados" note="Com target, o botão trava sozinho enquanto a ação do Livewire roda.">@verbatim
<div class="flex flex-wrap gap-3">
    <x-ui.button loading>Salvando</x-ui.button>
    <x-ui.button disabled>Desabilitado</x-ui.button>
    <x-ui.button variant="secondary" disabled>Desabilitado</x-ui.button>
</div>
                        @endverbatim</x-design.demo>

                        <x-design.demo title="Só ícone" note="O texto de label é lido em voz alta e aparece ao passar o mouse.">@verbatim
<div class="flex flex-wrap gap-3">
    <x-ui.button icon="edit" label="Editar página" />
    <x-ui.button variant="secondary" icon="visibility" label="Ver prévia" />
    <x-ui.button variant="ghost" icon="share" label="Compartilhar" />
    <x-ui.button variant="danger" icon="delete" label="Excluir página" />
</div>
                        @endverbatim</x-design.demo>

                        <x-design.demo title="Ícone" note="Segue a cor e o tamanho da letra. Os disponíveis estão em public/images/icons.svg.">@verbatim
<p class="flex items-center gap-4">
    <x-ui.icon name="photo_camera" />
    <x-ui.icon name="photo_camera" class="!text-3xl text-stamp" />
    <x-ui.icon name="photo_camera" class="!text-5xl text-film" />
</p>
                        @endverbatim</x-design.demo>
                    </div>
                </x-design.section>

                <x-design.section id="campos" title="Campos">
                    <div class="grid gap-10 md:grid-cols-2 md:gap-x-6">
                        <x-design.demo title="Texto">@verbatim
<x-form.input
    id="demo-title"
    label="Título da página"
    placeholder="Nossa viagem"
    help_text="Aparece no topo da página."
    required
/>
                        @endverbatim</x-design.demo>

                        <x-design.demo title="Senha">@verbatim
<x-form.input
    id="demo-password"
    type="password"
    label="Senha"
    autocomplete="off"
    required
/>
                        @endverbatim</x-design.demo>

                        <x-design.demo title="Com erro" note="Borda mais grossa e mensagem que diz o que fazer.">@verbatim
<x-form.input
    id="demo-error"
    label="E-mail"
    value="ana@"
    error="Falta o final do e-mail, como em ana@exemplo.com."
    required
/>
                        @endverbatim</x-design.demo>

                        <x-design.demo title="Travado" note="Mostra o valor, mas não recebe foco.">@verbatim
<x-form.input
    id="demo-locked"
    label="E-mail da conta"
    value="ana@exemplo.com"
    readonly
/>
                        @endverbatim</x-design.demo>

                        <x-design.demo title="Texto longo" note="Sem required, o rótulo avisa que é opcional.">@verbatim
<x-form.textarea
    id="demo-message"
    label="Mensagem"
    rows="4"
    placeholder="Conte como vocês se conheceram"
/>
                        @endverbatim</x-design.demo>

                        <x-design.demo title="Enviar arquivo">@verbatim
<x-form.file-upload
    id="demo-photos"
    label="Fotos"
    multiple
/>
                        @endverbatim</x-design.demo>

                        <x-design.demo title="Escolha única">@verbatim
<fieldset class="space-y-2">
    <legend class="field-label">Tipo da página</legend>
    <x-form.choice type="radio" name="demo-type" value="couple" label="Casal" checked />
    <x-form.choice type="radio" name="demo-type" value="friendship" label="Amizade" />
    <x-form.choice type="radio" name="demo-type" value="off" label="Travado" disabled />
</fieldset>
                        @endverbatim</x-design.demo>

                        <x-design.demo title="Caixa de seleção">@verbatim
<div class="space-y-2">
    <x-form.choice label="Mostrar a galeria" checked />
    <x-form.choice
        label="Mostrar a linha do tempo"
        description="Os capítulos continuam salvos se você esconder."
    />
</div>
                        @endverbatim</x-design.demo>
                    </div>
                </x-design.section>

                <x-design.section id="papel" title="Papel e foto">
                    <div class="grid gap-10 md:grid-cols-2 md:gap-x-6">
                        <x-design.demo title="Cartão">@verbatim
<x-ui.card>
    <h4 class="font-title text-subtitle">Contas vinculadas</h4>
    <p class="mt-2 text-ink-2">Papel mais claro que o fundo, borda fina e sombra curta.</p>
</x-ui.card>
                        @endverbatim</x-design.demo>

                        <x-design.demo title="Foto na moldura" note="Toda foto entra na moldura. O giro some no celular e com movimento reduzido.">@verbatim
<x-ui.photo-frame
    src="/images/album/praia.svg"
    alt="Ilustração de um casal sentado na praia"
    caption="Primeira viagem"
    :date="now()->format('d/m/Y')"
    turn="-2"
/>
                        @endverbatim</x-design.demo>
                    </div>
                </x-design.section>

                <x-design.section id="avisos" title="Avisos e selos">
                    <div class="space-y-10">
                        <x-design.demo title="Aviso">@verbatim
<div class="space-y-3">
    <x-ui.notice tone="success">Página salva.</x-ui.notice>
    <x-ui.notice tone="warning">Esta página é uma prévia e ainda não foi publicada.</x-ui.notice>
    <x-ui.notice tone="danger">A foto passa de 5 MB. Escolha uma menor.</x-ui.notice>
    <x-ui.notice>O comprovante vai para o e-mail da sua conta.</x-ui.notice>
</div>
                        @endverbatim</x-design.demo>

                        <x-design.demo title="Selo de situação" note="A cor vem da situação; o texto diz o mesmo sem depender dela.">@verbatim
<div class="flex flex-wrap gap-2">
    @foreach (App\Enums\CoupleSiteStatus::cases() as $status)
        <x-ui.status-badge :status="$status" />
    @endforeach
</div>
                        @endverbatim</x-design.demo>
                    </div>
                </x-design.section>

                <x-design.section id="navegacao" title="Navegação">
                    <div class="space-y-10">
                        <x-design.demo title="Etapas" note="Uma faixa. Em tela estreita ficam só os números: o nome da etapa é o título da tela. Com action, o clique grava antes de trocar.">@verbatim
<x-ui.steps
    :current="2"
    :steps="[
        ['label' => 'Modelo', 'href' => '#navegacao'],
        ['label' => 'Capa', 'href' => '#navegacao'],
        ['label' => 'Fotos', 'href' => '#navegacao'],
        ['label' => 'Momentos', 'href' => '#navegacao'],
        ['label' => 'Publicar', 'href' => '#navegacao'],
    ]"
/>
                        @endverbatim</x-design.demo>

                        <x-design.demo title="Item de menu">@verbatim
<div class="max-w-xs space-y-1 rounded-card bg-paper-2 p-3">
    <x-ui.nav-link href="#navegacao" icon="photo_library" active>Páginas</x-ui.nav-link>
    <x-ui.nav-link href="#navegacao" icon="payments">Pagamentos</x-ui.nav-link>
</div>
                        @endverbatim</x-design.demo>

                        <x-design.demo title="Pergunta que abre">@verbatim
<x-ui.faq-item question="Posso editar depois de publicar?" open>
    Sim. A mudança aparece no mesmo endereço.
</x-ui.faq-item>
<x-ui.faq-item question="A página tem QR Code?">
    Tem. Ele sai junto com o link quando a página é publicada.
</x-ui.faq-item>
                        @endverbatim</x-design.demo>
                    </div>
                </x-design.section>

                <x-design.section id="janela" title="Janela e lista vazia">
                    <div class="space-y-10">
                        <x-design.demo title="Janela" note="Sobe do rodapé no celular e fica no centro no resto. O navegador prende o foco e fecha no Esc.">@verbatim
<x-ui.button variant="secondary" onclick="document.getElementById('demo-modal').showModal()">
    Excluir página
</x-ui.button>

<x-ui.modal id="demo-modal" title="Excluir esta página?">
    <p class="text-ink-2">Não dá para desfazer. Fotos e textos vão junto.</p>

    <x-slot:actions>
        <x-ui.button variant="secondary" onclick="this.closest('dialog').close()">Cancelar</x-ui.button>
        <x-ui.button variant="danger" onclick="this.closest('dialog').close()">Excluir</x-ui.button>
    </x-slot:actions>
</x-ui.modal>
                        @endverbatim</x-design.demo>

                        <x-design.demo title="Lista vazia">@verbatim
<x-ui.empty title="Nenhuma página ainda">
    Escolha um tipo, conte a história e veja a prévia antes de pagar.

    <x-slot:action>
        <x-ui.button>Criar página</x-ui.button>
    </x-slot:action>
</x-ui.empty>
                        @endverbatim</x-design.demo>
                    </div>
                </x-design.section>

                <x-design.section id="modelos" title="Páginas e modelos">
                    <x-slot:intro>Peças da página inicial e dos 12 modelos que o cliente publica.</x-slot:intro>

                    <div class="space-y-10">
                        <x-design.demo title="Miniatura de modelo" note="A página de verdade, reduzida e parada. Fica fora do teclado e do leitor de tela: o link vem embaixo.">@verbatim
<div class="photo-frame max-w-sm">
    <x-public.template-thumb
        class="aspect-[4/5]"
        :site="App\Models\CoupleSite::example(App\Enums\CoupleSiteType::Friendship, 'mural')"
    />
</div>
                        @endverbatim</x-design.demo>

                        <x-design.demo title="Cartão de plano" note="O selo só aparece no plano marcado como destaque no painel.">@verbatim
<div class="max-w-sm">
    <x-ui.price-card
        badge="Recomendado"
        :plan="new App\Models\Plan(['name' => 'Plano de exemplo', 'price_cents' => 0, 'photo_limit' => 5])"
    />
</div>
                        @endverbatim</x-design.demo>

                        <x-design.demo title="Número com rótulo" note="Lista em página estreita, colunas a partir de 672 px. O rótulo escolhe singular ou plural.">@verbatim
<div class="@container">
    <x-public.stats :items="[[1, 'pessoa|pessoas'], [30, 'dia|dias'], [720, 'hora|horas']]" />
</div>
                        @endverbatim</x-design.demo>

                        <div class="grid gap-10 md:grid-cols-2 md:gap-x-6">
                            <x-design.demo title="Carta" note="A pauta e a linha do texto têm o mesmo passo.">@verbatim
<div class="letter">
    <p>Uma página feita para guardar a história de vocês.</p>
</div>
                            @endverbatim</x-design.demo>

                            <x-design.demo title="Bilhete">@verbatim
<div class="sticky-note" style="--turn: 1.5">
    <p>Fotos, viagens e cenas pequenas.</p>
</div>
                            @endverbatim</x-design.demo>
                        </div>

                        <x-design.demo title="Botão em cima da foto" note="No editor. Com mouse aparece ao passar por cima; no toque fica sempre visível.">@verbatim
<div class="photo-tile photo-slot aspect-[4/3] max-w-sm">
    <img src="/images/placeholders/amizade-pizza.svg" alt="Ilustração de uma pizza na mesa">
    <button type="button" class="photo-action absolute right-4 bottom-4">
        <x-ui.icon name="swap_horiz" />
        Trocar
    </button>
</div>
                        @endverbatim</x-design.demo>
                    </div>
                </x-design.section>
            </div>
        </div>
    </main>
</x-layout>
