{{-- Moldura das telas de conta: título, menu e conteúdo. No celular o menu é uma faixa. --}}
<main class="retro-container py-8 md:py-12">
    <h1 class="mb-6 font-title text-title md:mb-8">{{ __('Sua conta') }}</h1>

    <div class="grid gap-6 lg:grid-cols-12 lg:items-start lg:gap-10">
        <nav aria-label="{{ __('Configurações') }}" class="min-w-0 lg:sticky lg:top-6 lg:col-span-3">
            <div class="chips lg:mx-0 lg:flex-col lg:px-0">
                @foreach (['profile.edit' => __('Perfil'), 'security.edit' => __('Segurança'), 'appearance.edit' => __('Aparência')] as $route => $label)
                    <a href="{{ route($route) }}" class="chip" wire:navigate @if (request()->routeIs($route)) aria-current="page" @endif>{{ $label }}</a>
                @endforeach
            </div>
        </nav>

        <div class="min-w-0 max-w-3xl space-y-6 lg:col-span-9 lg:space-y-8">
            {{ $slot }}
        </div>
    </div>
</main>
