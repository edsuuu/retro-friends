<x-layout :title="__('Conta bloqueada')" layout="auth">
    <div class="flex min-h-screen items-center justify-center bg-background px-margin-mobile py-12 md:px-margin-desktop">
        <div class="w-full max-w-md text-center">
            <div class="mx-auto mb-6 flex h-16 w-16 items-center justify-center rounded-full bg-red-100">
                <svg class="h-9 w-9 text-red-600" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M18.364 18.364A9 9 0 1 0 5.636 5.636m12.728 12.728L5.636 5.636m12.728 12.728L5.636 5.636" />
                </svg>
            </div>

            <h1 class="mb-3 font-display-md text-display-md text-on-surface">Sua conta foi bloqueada</h1>

            <p class="mb-2 font-body-lg text-body-lg text-on-surface-variant">
                Detectamos que sua conta foi bloqueada e o acesso ao sistema não está mais disponível.
            </p>

            @if (! empty(session('blocked_reason')))
                <p class="mb-2 font-body-md text-body-md text-on-surface-variant">
                    <strong>Motivo:</strong> {{ session('blocked_reason') }}
                </p>
            @endif

            <p class="mb-8 font-body-md text-body-md text-on-surface-variant">
                Por favor, entre em contato com o suporte para mais informações.
            </p>

            <div class="space-y-3">
                <a href="mailto:suporte@eternize.com.br"
                   class="inline-flex w-full items-center justify-center rounded-lg bg-primary px-4 py-3 font-medium text-on-primary hover:bg-primary/90">
                    Falar com o suporte
                </a>

                <a href="{{ route('home') }}"
                   class="inline-flex w-full items-center justify-center rounded-lg border border-outline px-4 py-3 font-medium text-on-surface hover:bg-surface-container"
                   wire:navigate>
                    Voltar para o início
                </a>
            </div>
        </div>
    </div>
</x-layout>
