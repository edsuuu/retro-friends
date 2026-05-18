@props(['context' => 'public'])

@php
    $isCheckout = $context === 'checkout';
    $isAuth = $context === 'auth';
    $authBackground = 'md:bg-[linear-gradient(90deg,var(--color-surface-container-lowest)_0_50%,var(--color-background)_50%_100%)]';
@endphp

<header class="{{ $isAuth ? 'absolute inset-x-0 top-0 z-50 bg-background '.$authBackground : 'sticky top-0 z-50 border-b border-outline-variant/20 bg-background/85 backdrop-blur-md' }}">
    <nav class="eternize-container flex items-center justify-between py-base">
        <a href="{{ route('home') }}" class="font-headline-md text-headline-md text-primary" wire:navigate>
            Eternize
        </a>

        @if($isCheckout)
            <div class="flex items-center gap-2 font-label-md text-label-md text-on-surface-variant">
                <span class="material-symbols-outlined">lock</span>
                Checkout seguro
                <x-theme-toggle class="ml-2" />
            </div>
        @else
            <div class="hidden items-center gap-gutter md:flex">
                <a href="{{ url('/#exemplos') }}" class="font-label-md text-label-md text-on-surface-variant hover:text-primary" wire:navigate>Exemplos</a>
                <a href="{{ url('/#planos') }}" class="font-label-md text-label-md text-on-surface-variant hover:text-primary" wire:navigate>Planos</a>
                <a href="{{ url('/#faq') }}" class="font-label-md text-label-md text-on-surface-variant hover:text-primary" wire:navigate>FAQ</a>
            </div>

            <div class="flex items-center gap-3">
                <x-theme-toggle />

                @auth
                    <a href="{{ route('dashboard') }}" class="hidden font-label-md text-label-md text-primary hover:text-on-primary-container sm:inline-flex" wire:navigate>Painel</a>
                    @unless($isAuth)
                        <a href="{{ route('pages.create') }}" class="rounded-lg bg-primary-container px-5 py-3 font-label-md text-label-md text-on-primary-container hover:bg-primary hover:text-on-primary" wire:navigate>
                            Criar minha página
                        </a>
                    @endunless
                @else
                    @unless($isAuth)
                        <a href="{{ route('login') }}" class="hidden font-label-md text-label-md text-primary sm:inline-flex" wire:navigate>Entrar</a>
                    @endunless
                    <a href="{{ route('register') }}" class="rounded-lg bg-primary-container px-5 py-3 font-label-md text-label-md text-on-primary-container hover:bg-primary hover:text-on-primary" wire:navigate>
                        Criar minha página
                    </a>
                @endauth
            </div>
        @endif
    </nav>
</header>
