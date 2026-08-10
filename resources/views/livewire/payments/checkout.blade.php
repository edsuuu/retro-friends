<main class="eternize-container grid gap-gutter py-section-gap lg:grid-cols-12">
    <section class="space-y-gutter lg:col-span-7">
        <header>
            <h1 class="mb-2 font-display-lg text-display-lg-mobile text-on-surface md:text-display-lg">Finalize sua página</h1>
            <p class="font-body-lg text-body-lg text-secondary">Pagamento simples para publicar sua memória com segurança.</p>
        </header>

        @if (session('status'))
            <div class="rounded-lg border border-primary-container/50 bg-primary-container/20 p-4 font-body-md text-body-md text-on-primary-container">
                {{ session('status') }}
            </div>
        @endif

        @error('payment')
            <div class="rounded-lg border border-red-300 bg-red-50 p-4 font-body-md text-body-md text-red-800 dark:border-red-500/40 dark:bg-red-500/10 dark:text-red-200">
                {{ $message }}
            </div>
        @enderror

        @if($createdPayment && ! $createdPayment->checkout_url)
            <section class="keepsake-card rounded-lg p-gutter">
                <div class="mb-6 flex items-center gap-4">
                    <span class="material-symbols-outlined rounded-full bg-primary-container/20 p-2 text-primary">qr_code_2</span>
                    <div>
                        <h2 class="font-headline-sm text-headline-sm">Pagamento Abacate Pay gerado</h2>
                        <p class="font-body-md text-body-md text-on-surface-variant">Conclua o pagamento para publicar sua página.</p>
                    </div>
                </div>

                @if($createdPayment->pix_qr_code_base64)
                    <img src="{{ $createdPayment->pix_qr_code_base64 }}" alt="QR Code PIX" class="mx-auto mb-6 size-56 rounded-lg border border-outline-variant/20 bg-white p-3">
                @endif

                @if($createdPayment->pix_code)
                    <textarea readonly class="eternize-input min-h-28 text-sm">{{ $createdPayment->pix_code }}</textarea>
                @endif

                <div class="mt-6 flex flex-col gap-3 sm:flex-row">
                    <x-ui.button href="{{ route('client.payments') }}" variant="secondary" class="justify-center">Ver pagamentos</x-ui.button>
                    <x-ui.button href="{{ route('pages.preview', $site) }}" class="justify-center">Voltar ao preview</x-ui.button>
                </div>
            </section>
        @endif

        <form wire:submit="submit" class="space-y-gutter">
            <section class="keepsake-card rounded-lg p-gutter">
                <div class="mb-8 flex items-center gap-4">
                    <span class="material-symbols-outlined rounded-full bg-primary-container/20 p-2 text-primary">person</span>
                    <h2 class="font-headline-sm text-headline-sm">Dados do comprador</h2>
                </div>
                <div class="grid gap-gutter md:grid-cols-2">
                    <x-form.input
                        id="buyer_name"
                        label="Nome completo"
                        wire="buyer_name"
                        type="text"
                    />
                    <x-form.input
                        id="buyer_email"
                        label="E-mail"
                        wire="buyer_email"
                        type="email"
                    />
                </div>
            </section>

            <section class="keepsake-card rounded-lg p-gutter">
                <div class="mb-8 flex items-center gap-4">
                    <span class="material-symbols-outlined rounded-full bg-primary-container/20 p-2 text-primary">account_balance_wallet</span>
                    <h2 class="font-headline-sm text-headline-sm">Método de pagamento</h2>
                </div>
                <div class="grid gap-4">
                    <label class="relative cursor-pointer rounded-lg border-2 p-6 {{ $payment_method === 'pix' ? 'border-primary-container bg-primary-container/10' : 'border-outline-variant/30' }}">
                        <input wire:model="payment_method" value="pix" type="radio" class="absolute right-4 top-4 text-primary">
                        <span class="material-symbols-outlined mb-2 text-primary">qr_code_2</span>
                        <span class="block font-label-md text-label-md">PIX com Abacate Pay</span>
                        <span class="font-caption text-caption text-secondary">Você será levado ao checkout seguro da Abacate Pay</span>
                    </label>

                    <label class="relative cursor-pointer rounded-lg border-2 p-6 {{ $payment_method === 'credit_card' ? 'border-primary-container bg-primary-container/10' : 'border-outline-variant/30' }}">
                        <input wire:model="payment_method" value="credit_card" type="radio" class="absolute right-4 top-4 text-primary">
                        <span class="material-symbols-outlined mb-2 text-primary">credit_card</span>
                        <span class="block font-label-md text-label-md">Cartão de crédito</span>
                        <span class="font-caption text-caption text-secondary">Pagamento seguro com parcelamento na Abacate Pay</span>
                    </label>

                    <label class="flex items-start gap-3 rounded-lg border border-outline-variant/30 p-4">
                        <input wire:model="save_payment_details" type="checkbox" class="mt-1 rounded border-outline text-primary">
                        <span>
                            <span class="block font-label-md text-label-md">Deseja salvar seus dados para pagamentos futuros?</span>
                            <span class="font-caption text-caption text-secondary">A Eternize salva apenas sua preferência; dados sensíveis ficam protegidos pela Abacate Pay.</span>
                        </span>
                    </label>
                </div>
            </section>

            <x-ui.button type="submit" class="w-full lg:hidden">Ir para pagamento seguro</x-ui.button>
        </form>
    </section>

    <aside class="lg:col-span-5">
        <div class="keepsake-card sticky top-24 rounded-lg p-8">
            <h2 class="mb-6 font-headline-sm text-headline-sm text-primary">Resumo do plano</h2>
            <div class="mb-6 flex items-center gap-4 rounded-lg border border-outline-variant/20 bg-background p-4">
                <img src="{{ $site->coverImageUrl() }}" alt="{{ $site->title }}" class="h-16 w-16 rounded object-cover">
                <div>
                    <p class="font-caption text-caption text-secondary">Projeto</p>
                    <h3 class="font-headline-sm text-[18px]">{{ $site->title }}</h3>
                </div>
            </div>
            <div class="space-y-4 border-t border-outline-variant/20 pt-6">
                <div class="flex justify-between">
                    <span class="font-body-md text-body-md text-on-surface-variant">{{ $plan->name }}</span>
                    <span class="font-label-md text-label-md">{{ $plan->formattedPrice() }}</span>
                </div>
                <div class="flex justify-between">
                    <span class="font-body-md text-body-md text-on-surface-variant">Limite de fotos</span>
                    <span class="font-label-md text-label-md">{{ $plan->photoLimit() }}</span>
                </div>
            </div>
            <div class="mt-6 border-t-2 border-primary-container/20 pt-6">
                <div class="flex items-end justify-between">
                    <span class="font-headline-sm text-headline-sm">Total</span>
                    <span class="font-display-lg text-[32px] text-primary">{{ $plan->formattedPrice() }}</span>
                </div>
            </div>
            <x-ui.button type="button" wire:click="submit" class="mt-8 w-full">Ir para pagamento seguro</x-ui.button>
            <p class="mt-4 text-center font-caption text-caption text-secondary">PIX e cartão são processados pela Abacate Pay. A publicação acontece pelo webhook de confirmação.</p>
        </div>
    </aside>
</main>
