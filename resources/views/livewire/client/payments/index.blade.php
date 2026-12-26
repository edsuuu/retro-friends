<main class="retro-container py-8 md:py-12">
    <header class="mb-6 md:mb-8">
        <h1 class="font-title text-title">Pagamentos</h1>
        <p class="mt-2 max-w-prose text-ink-2">Suas cobranças, quando cada página foi ao ar e até quando ela fica.</p>
    </header>

    @if (session('status'))
        <x-ui.notice tone="success" class="mb-6">{{ session('status') }}</x-ui.notice>
    @endif

    @if ($payments->isEmpty())
        <x-ui.empty title="Nenhum pagamento ainda" icon="payments">
            Quando você publicar uma página, a cobrança aparece aqui.

            <x-slot:action>
                <x-ui.button href="{{ route('dashboard') }}">Ver minhas páginas</x-ui.button>
            </x-slot:action>
        </x-ui.empty>
    @else
        <ul class="space-y-4">
            @foreach ($payments as $payment)
                <li class="card !p-5" wire:key="pagamento-{{ $payment->id }}">
                    <div class="flex flex-wrap items-start justify-between gap-x-4 gap-y-2">
                        <h2 class="min-w-0 font-title text-subtitle [overflow-wrap:anywhere]">{{ $payment->coupleSite->title ?: 'Rascunho sem título' }}</h2>
                        <x-ui.status-badge :status="$payment->status" />
                    </div>

                    {{-- A expiração é a da página, não a do checkout: Payment.expires_at
                         é a validade do PIX e nunca chega a ser preenchida. --}}
                    <dl class="mt-4 grid grid-cols-2 gap-x-4 gap-y-3 border-t pt-4 md:grid-cols-5">
                        @foreach ([
                            'Valor' => $payment->formattedAmount(),
                            'Plano' => $payment->plan->name,
                            'Método' => $payment->payment_method ?: '-',
                            'No ar desde' => $payment->paid_at?->format('d/m/Y') ?: '-',
                            'Fica até' => $payment->coupleSite->expires_at?->format('d/m/Y') ?: ($payment->paid_at ? 'Sem expiração' : '-'),
                        ] as $label => $value)
                            <div>
                                <dt class="text-small text-ink-2">{{ $label }}</dt>
                                <dd class="font-medium">{{ $value }}</dd>
                            </div>
                        @endforeach
                    </dl>
                </li>
            @endforeach
        </ul>
    @endif
</main>
