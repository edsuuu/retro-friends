<main class="min-h-screen p-margin-mobile md:p-margin-desktop">
    <header class="mb-10">
        <h1 class="mb-2 font-display-lg text-display-lg-mobile text-primary md:text-display-lg">Pagamentos</h1>
        <p class="font-body-lg text-body-lg text-on-surface-variant">Histórico de cobranças, status de ativação e expiração das suas páginas.</p>
    </header>

    @if(session('status'))
        <div class="mb-8 rounded-lg border border-primary-container/40 bg-primary-container/20 p-4 font-body-md text-body-md text-on-primary-container">
            {{ session('status') }}
        </div>
    @endif

    <section class="keepsake-card overflow-hidden rounded-xl">
        <div class="overflow-x-auto">
            <table class="w-full text-left">
                <thead class="bg-surface-container-low font-label-md text-label-md uppercase tracking-wider text-secondary">
                    <tr>
                        <th class="px-gutter py-4">Página</th>
                        <th class="px-gutter py-4">Plano</th>
                        <th class="px-gutter py-4">Método</th>
                        <th class="px-gutter py-4">Valor</th>
                        <th class="px-gutter py-4">Status</th>
                        <th class="px-gutter py-4">Ativação</th>
                        <th class="px-gutter py-4">Expiração</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-outline-variant/10">
                    @forelse($payments as $payment)
                        <tr>
	                            <td class="px-gutter py-4 font-body-md text-body-md text-on-surface">{{ $payment->coupleSite->title }}</td>
	                            <td class="px-gutter py-4 font-body-md text-body-md text-on-surface-variant">{{ $payment->plan->name }}</td>
	                            <td class="px-gutter py-4 font-body-md text-body-md text-on-surface-variant">{{ $payment->payment_method ?: '-' }}</td>
	                            <td class="px-gutter py-4 font-body-md text-body-md text-on-surface">{{ $payment->formattedAmount() }}</td>
                            <td class="px-gutter py-4"><x-ui.status-badge :status="$payment->status" /></td>
                            <td class="px-gutter py-4 font-caption text-caption text-secondary">{{ $payment->paid_at?->format('d/m/Y') ?: '-' }}</td>
                            {{-- A expiração é a da página, não a do checkout: Payment.expires_at
                                 é a validade do PIX e nunca chega a ser preenchida. --}}
                            <td class="px-gutter py-4 font-caption text-caption text-secondary">{{ $payment->coupleSite->expires_at?->format('d/m/Y') ?: 'Sem expiração' }}</td>
                        </tr>
                    @empty
                        <tr>
	                       <td colspan="7" class="px-gutter py-12 text-center font-body-md text-body-md text-on-surface-variant">Nenhum pagamento encontrado.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
</main>
