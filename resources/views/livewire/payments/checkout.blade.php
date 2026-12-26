<main class="page-width py-6 md:py-10">
    <header class="mb-8">
        <button type="button" x-data x-on:click="history.length > 1 ? history.back() : window.location.assign(@js(route('dashboard')))" class="btn btn-ghost !px-0">
            <x-ui.icon name="arrow_back" />
            Voltar
        </button>

        <h1 class="mt-2 font-title text-title">Finalize sua página</h1>
        <p class="mt-2 text-ink-2">Pagamento único. A página vai para o ar quando ele é confirmado.</p>
    </header>

    <div class="grid gap-6 lg:grid-cols-12 lg:items-start lg:gap-10">
        <div class="min-w-0 space-y-6 lg:col-span-7">
            @if (session('status'))
                <x-ui.notice tone="success">{{ session('status') }}</x-ui.notice>
            @endif

            @if ($createdPayment && ! $createdPayment->checkout_url)
                <x-ui.card>
                    <h2 class="font-title text-subtitle">Pagamento gerado</h2>
                    <p class="mt-1 text-ink-2">Conclua o pagamento para publicar sua página.</p>

                    @if ($createdPayment->pix_qr_code_base64)
                        <img src="{{ $createdPayment->pix_qr_code_base64 }}" alt="QR Code do PIX" class="mt-5 size-52 rounded-photo border bg-white p-3">
                    @endif

                    @if ($createdPayment->pix_code)
                        <label for="pix-code" class="field-label mt-5">PIX copia e cola</label>
                        <textarea id="pix-code" readonly rows="4" class="field-control font-mono" x-data x-on:focus="$el.select()">{{ $createdPayment->pix_code }}</textarea>
                    @endif

                    <div class="mt-6 flex flex-col gap-3 sm:flex-row">
                        <x-ui.button href="{{ route('client.payments') }}">Ver pagamentos</x-ui.button>
                        <x-ui.button variant="secondary" href="{{ route('pages.preview', $site) }}">Voltar para a prévia</x-ui.button>
                    </div>
                </x-ui.card>
            @endif

            <form id="checkout-form" wire:submit="submit" class="space-y-6">
                <x-ui.card class="space-y-6">
                    <h2 class="font-title text-subtitle">Quem está comprando</h2>

                    {{-- Nome completo já cadastrado é o da conta e não se edita aqui. Faltando
                         o sobrenome, o campo abre e o que for digitado vai para o cadastro. --}}
                    <x-form.input
                        id="buyer_name"
                        label="Nome completo"
                        wire="buyer_name"
                        autocomplete="name"
                        :readonly="$this->nameLocked"
                        :required="! $this->nameLocked"
                        :help_text="$this->nameLocked ? null : 'Informe nome e sobrenome. Salvamos no seu cadastro.'"
                        placeholder="Nome e sobrenome"
                    />

                    <x-form.input
                        id="buyer_email"
                        label="E-mail"
                        wire="buyer_email"
                        type="email"
                        readonly
                        help_text="O comprovante vai para o e-mail da sua conta."
                    />
                </x-ui.card>

                @if ($this->slugPending)
                    <x-ui.card>
                        <h2 class="font-title text-subtitle">Endereço da página</h2>
                        <p class="mt-1 mb-5 text-ink-2">Ele saiu do título. Confirme ou escolha outro.</p>

                        <x-form.input
                            id="site_slug"
                            label="Endereço"
                            wire="site_slug"
                            live
                            required
                            maxlength="120"
                            autocapitalize="none"
                            spellcheck="false"
                            placeholder="ana-e-joao"
                            :help_text="'Sua página vai ficar em '.$publicUrl"
                        />

                        @if ($this->slugTaken)
                            <x-ui.notice tone="warning" class="mt-4">
                                Este endereço já é de outra página sua.

                                <x-ui.button variant="secondary" wire:click="useSuggestedSlug" class="mt-3 flex [overflow-wrap:anywhere]">
                                    Usar {{ $this->slugSuggestion }}
                                </x-ui.button>
                            </x-ui.notice>
                        @endif
                    </x-ui.card>
                @endif

                <x-ui.card>
                    <fieldset>
                        <legend class="mb-4 font-title text-subtitle">Como você quer pagar</legend>

                        <div class="grid gap-3 sm:grid-cols-2">
                            <x-form.choice type="radio" name="payment_method" value="pix" wire:model.live="payment_method" label="PIX" description="Aprovação na hora" />
                            <x-form.choice type="radio" name="payment_method" value="credit_card" wire:model.live="payment_method" label="Cartão de crédito" description="Com parcelamento" />
                        </div>

                        <x-ui.input-error for="payment_method" />
                    </fieldset>
                </x-ui.card>
            </form>
        </div>

        <aside class="lg:sticky lg:top-24 lg:col-span-5" aria-label="Resumo">
            <x-ui.card>
                <h2 class="font-title text-subtitle">Resumo</h2>

                <div class="mt-5 flex items-center gap-4">
                    <img src="{{ $site->coverImageUrl() }}" alt="" class="size-20 shrink-0 rounded-photo object-cover">
                    <div class="min-w-0">
                        <p class="font-semibold [overflow-wrap:anywhere]">{{ $site->title ?: 'Rascunho sem título' }}</p>
                        <p class="text-ink-2">Plano {{ $plan->name }}</p>
                    </div>
                </div>

                <ul class="mt-5 space-y-2 border-t pt-5">
                    @foreach ($plan->displayFeatures() as $feature)
                        <li class="flex items-start gap-3">
                            <x-ui.icon name="check" class="mt-0.5 !text-xl text-film" />
                            {{ $feature }}
                        </li>
                    @endforeach
                </ul>

                <p class="mt-5 flex flex-wrap items-baseline justify-between gap-x-4 border-t pt-5">
                    <span class="font-semibold">Total</span>
                    <span class="font-title text-title whitespace-nowrap">{{ $price }}</span>
                </p>

                @if ($offSale)
                    <x-ui.notice tone="danger" class="mt-5">
                        O plano {{ $plan->name }} está fora de venda no momento.
                        {{ $canChangePlan ? 'Tente de novo mais tarde ou escolha outro plano.' : 'Tente de novo mais tarde.' }}

                        @if ($canChangePlan)
                            <x-ui.button variant="secondary" href="{{ route('pages.edit', [$site, 'publicar']) }}" class="mt-3 flex">Escolher outro plano</x-ui.button>
                        @endif
                    </x-ui.notice>
                @elseif ($previousPrice)
                    <x-ui.notice tone="danger" class="mt-5">
                        O preço deste plano mudou de {{ $previousPrice }} para {{ $price }}. Nada foi cobrado. Confirme para continuar.
                    </x-ui.notice>
                @endif

                <x-ui.button type="submit" form="checkout-form" target="submit" class="mt-5 w-full">
                    @if ($offSale)
                        Tentar de novo
                    @elseif ($previousPrice)
                        Confirmar e pagar {{ $price }}
                    @else
                        Ir para o pagamento
                    @endif
                </x-ui.button>
            </x-ui.card>
        </aside>
    </div>
</main>
