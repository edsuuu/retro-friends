<main class="retro-container grid gap-6 py-8 lg:h-[calc(100dvh-60px)] lg:grid-cols-12 lg:items-center lg:overflow-hidden lg:py-0">
    <section class="space-y-3 lg:col-span-7">
        <header>
            <button type="button" x-data x-on:click="history.length > 1 ? history.back() : window.location.assign(@js(route('dashboard')))" title="Voltar para a página anterior" class="mb-2 inline-flex items-center gap-1 font-label-md text-label-md text-secondary hover:text-primary">
                <span class="material-symbols-outlined text-[20px]">arrow_back</span>
                Voltar
            </button>

            <h1 class="mb-1 font-headline-sm text-headline-sm text-on-surface">Finalize sua página</h1>
            <p class="font-caption text-caption text-secondary">Pagamento simples para publicar sua memória.</p>
        </header>

        @if (session('status'))
            <div class="rounded-lg border border-primary-container/50 bg-primary-container/20 p-4 font-body-md text-body-md text-on-primary-container">
                {{ session('status') }}
            </div>
        @endif

        @if ($createdPayment && ! $createdPayment->checkout_url)
            <section class="keepsake-card rounded-lg p-5">
                <div class="mb-4 flex items-center gap-3">
                    <span class="material-symbols-outlined rounded-full bg-primary-container/20 p-2 text-primary">qr_code_2</span>
                    <div>
                        <h2 class="font-label-md text-label-md uppercase tracking-wider text-on-surface">Pagamento gerado</h2>
                        <p class="font-caption text-caption text-on-surface-variant">Conclua o pagamento para publicar sua página.</p>
                    </div>
                </div>

                @if ($createdPayment->pix_qr_code_base64)
                    <img src="{{ $createdPayment->pix_qr_code_base64 }}" alt="QR Code PIX" class="mx-auto mb-4 size-44 rounded-lg border border-outline-variant/20 bg-white p-3">
                @endif

                @if ($createdPayment->pix_code)
                    <textarea readonly class="retro-input retro-locked min-h-20 text-sm">{{ $createdPayment->pix_code }}</textarea>
                @endif

                <div class="mt-4 flex flex-col gap-3 sm:flex-row">
                    <x-ui.button href="{{ route('client.payments') }}" variant="secondary" class="justify-center">Ver pagamentos</x-ui.button>
                    <x-ui.button href="{{ route('pages.preview', $site) }}" class="justify-center">Voltar ao preview</x-ui.button>
                </div>
            </section>
        @endif

        <form wire:submit="submit" class="space-y-3">
            <section class="keepsake-card rounded-lg p-5">
                <div class="mb-4 flex items-center gap-3">
                    <span class="material-symbols-outlined rounded-full bg-primary-container/20 p-2 text-primary">person</span>
                    <h2 class="font-label-md text-label-md uppercase tracking-wider text-on-surface">Dados do comprador</h2>
                </div>
                <div class="grid gap-gutter md:grid-cols-2">
                    {{-- Nome completo já cadastrado é o da conta e não se edita aqui. Faltando
                         o sobrenome, o campo abre e o que for digitado vai para o cadastro. --}}
                    <x-form.input
                        id="buyer_name"
                        label="Nome completo"
                        wire="buyer_name"
                        type="text"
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
                </div>
            </section>

            @if ($this->slugPending)
                <section class="keepsake-card rounded-lg p-5">
                    <div class="mb-4 flex items-center gap-3">
                        <span class="material-symbols-outlined rounded-full bg-primary-container/20 p-2 text-primary">link</span>
                        <h2 class="font-label-md text-label-md uppercase tracking-wider text-on-surface">Endereço da página</h2>
                    </div>

                    <p class="mb-4 font-body-md text-body-md text-on-surface-variant">
                        O endereço abaixo foi gerado a partir do título. Confirme ou escolha como prefere que ele fique — depois da publicação ele não muda.
                    </p>

                    <x-form.input
                        id="site_slug"
                        label="Endereço"
                        wire="site_slug"
                        type="text"
                        live
                        required
                        placeholder="ana-e-joao"
                        :help_text="url('/p').'/'.($site_slug ?: '...')"
                    />

                    @if ($this->slugTaken)
                        <div class="mt-4 rounded-lg border border-outline-variant/60 p-4">
                            <p class="font-body-md text-body-md text-on-surface">
                                Este endereço já pertence a outra página. Deseja usar
                                <strong>{{ $this->slugSuggestion }}</strong>?
                            </p>

                            <x-ui.button type="button" variant="secondary" wire:click="useSuggestedSlug" class="mt-3">
                                Usar {{ $this->slugSuggestion }}
                            </x-ui.button>
                        </div>
                    @endif
                </section>
            @endif

            <section class="keepsake-card rounded-lg p-5">
                <div class="mb-4 flex items-center gap-3">
                    <span class="material-symbols-outlined rounded-full bg-primary-container/20 p-2 text-primary">account_balance_wallet</span>
                    <h2 class="font-label-md text-label-md uppercase tracking-wider text-on-surface">Método de pagamento</h2>
                </div>

                <div class="grid gap-4 sm:grid-cols-2">
                    <label @class(['relative cursor-pointer rounded-lg border-2 p-4', 'border-primary-container bg-primary-container/10' => $payment_method === 'pix', 'border-outline-variant/30' => $payment_method !== 'pix'])>
                        <input wire:model.live="payment_method" value="pix" type="radio" class="absolute right-4 top-4 text-primary">
                        <span class="material-symbols-outlined mb-2 text-primary">qr_code_2</span>
                        <span class="block font-label-md text-label-md">PIX</span>
                        <span class="font-caption text-caption text-secondary">Aprovação na hora</span>
                    </label>

                    <label @class(['relative cursor-pointer rounded-lg border-2 p-4', 'border-primary-container bg-primary-container/10' => $payment_method === 'credit_card', 'border-outline-variant/30' => $payment_method !== 'credit_card'])>
                        <input wire:model.live="payment_method" value="credit_card" type="radio" class="absolute right-4 top-4 text-primary">
                        <span class="material-symbols-outlined mb-2 text-primary">credit_card</span>
                        <span class="block font-label-md text-label-md">Cartão de crédito</span>
                        <span class="font-caption text-caption text-secondary">Com parcelamento</span>
                    </label>
                </div>

                <div class="mt-4 border-t border-outline-variant/20 pt-4">
                    <label for="coupon" class="retro-label">Cupom de desconto</label>
                    <div class="flex items-end gap-3">
                        <div class="retro-field flex-1">
                            <input id="coupon" type="text" wire:model="coupon" wire:keydown.enter.prevent="applyCoupon" placeholder="Digite o código" class="retro-input uppercase">
                        </div>
                        <x-ui.button variant="secondary" type="button" wire:click="applyCoupon" title="Conferir se o cupom é válido">Verificar</x-ui.button>
                    </div>

                    @if ($couponMessage)
                        <p @class(['mt-2 font-caption text-caption', 'text-primary' => $discountCents > 0, 'text-error' => $discountCents === 0])>{{ $couponMessage }}</p>
                    @endif
                </div>
            </section>

            <x-ui.button type="submit" target="submit" class="w-full lg:hidden">Ir para o pagamento</x-ui.button>
        </form>
    </section>

    <aside class="lg:col-span-5">
        <div class="keepsake-card rounded-lg p-8">
            <h2 class="mb-6 font-headline-sm text-headline-sm text-primary">Resumo do plano</h2>
            <div class="mb-6 flex items-center gap-4 rounded-lg border border-outline-variant/20 bg-background p-4">
                <img src="{{ $site->coverImageUrl() }}" alt="{{ $site->title }}" class="h-16 w-16 rounded object-cover">
                <div>
                    <p class="font-caption text-caption text-secondary">Projeto</p>
                    <h3 class="font-headline-sm text-[18px]">{{ $site->title ?: 'Rascunho sem título' }}</h3>
                    <p class="font-caption text-caption text-primary">Plano {{ $plan->name }} · {{ $plan->photoLabel() }}</p>
                </div>
            </div>
            <div class="space-y-3 border-t border-outline-variant/20 pt-6">
                <div class="flex justify-between">
                    <span class="font-body-md text-body-md text-on-surface-variant">Subtotal</span>
                    <span class="font-label-md text-label-md">{{ $plan->formattedPrice() }}</span>
                </div>

                @if ($discountCents > 0)
                    <div class="flex justify-between">
                        <span class="font-body-md text-body-md text-on-surface-variant">Desconto</span>
                        <span class="font-label-md text-label-md text-primary">- {{ $this->formattedDiscount() }}</span>
                    </div>
                @endif
            </div>

            <div class="mt-6 border-t-2 border-primary-container/20 pt-6">
                <div class="flex items-end justify-between">
                    <span class="font-headline-sm text-headline-sm">Total</span>
                    <span class="font-display-lg text-[26px] text-primary">{{ $this->formattedTotal() }}</span>
                </div>
            </div>
            <x-ui.button type="button" wire:click="submit" class="mt-8 w-full">Ir para o pagamento</x-ui.button>
        </div>
    </aside>
</main>
