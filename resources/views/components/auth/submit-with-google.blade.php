@props([
    'label',
    'googleLabel' => __('Continuar com o Google'),
    'dataTest' => null,
    'target' => null,
])

{{-- Máscara raio 27 centrada em -12px, com o botão puxado 11px: esse centro cai sobre o centro do
     círculo do Google (raio 23), então a folga é de 4px em todo o contorno, inclusive nas pontas.
     Em y=0 a curva encosta no canto, ou seja, cima e baixo seguem retos. --}}
<div
    x-data="googleAuth({
        popupUrl: @js(route('auth.google.redirect', ['popup' => 1])),
        redirectUrl: @js(route('auth.google.redirect')),
        fallbackUrl: @js(route('dashboard')),
    })"
    {{ $attributes->merge(['class' => 'flex flex-col gap-2']) }}
>
    <div class="flex items-center">
        <a
            href="{{ route('auth.google.redirect') }}"
            x-on:click="start($event)"
            x-bind:class="loading && 'pointer-events-none opacity-70'"
            x-bind:aria-busy="loading"
            aria-label="{{ $googleLabel }}"
            class="group/google relative z-10 inline-flex h-[46px] shrink-0 items-center justify-center rounded-full border border-outline-variant/50 bg-surface-container-lowest px-[13px] text-on-surface transition-all duration-500 ease-out hover:border-transparent hover:bg-primary-container/10 hover:shadow-md"
        >
            <svg class="h-5 w-5 shrink-0" x-bind:class="loading && 'animate-pulse'" viewBox="0 0 48 48" aria-hidden="true">
                <path fill="#EA4335" d="M24 9.5c3.54 0 6.71 1.22 9.21 3.6l6.85-6.85C35.9 2.38 30.47 0 24 0 14.62 0 6.51 5.38 2.56 13.22l7.98 6.19C12.43 13.72 17.74 9.5 24 9.5z"/>
                <path fill="#4285F4" d="M46.98 24.55c0-1.57-.15-3.09-.38-4.55H24v9.02h12.94c-.58 2.96-2.26 5.48-4.78 7.18l7.73 6c4.51-4.18 7.09-10.36 7.09-17.65z"/>
                <path fill="#FBBC05" d="M10.53 28.59A14.5 14.5 0 0 1 9.77 24c0-1.6.28-3.15.76-4.59l-7.98-6.19A23.94 23.94 0 0 0 0 24c0 3.88.93 7.54 2.56 10.78l7.97-6.19z"/>
                <path fill="#34A853" d="M24 48c6.48 0 11.93-2.13 15.89-5.81l-7.73-6c-2.15 1.45-4.92 2.3-8.16 2.3-6.26 0-11.57-4.22-13.47-9.91l-7.98 6.19C6.51 42.62 14.62 48 24 48z"/>
            </svg>

            {{-- grid-cols 0fr→1fr anima a largura real do texto, então a abertura acompanha o
                 conteúdo em vez de correr até um max-width chutado. --}}
            <span
                aria-hidden="true"
                class="grid grid-cols-[0fr] opacity-0 transition-all duration-500 ease-out pointer-fine:group-hover/google:ml-2 pointer-fine:group-hover/google:grid-cols-[1fr] pointer-fine:group-hover/google:opacity-100"
            >
                <span class="overflow-hidden whitespace-nowrap font-label-md text-label-md">{{ $googleLabel }}</span>
            </span>
        </a>

        <button
            type="submit"
            @if ($dataTest) data-test="{{ $dataTest }}" @endif
            @if ($target) wire:target="{{ $target }}" wire:loading.attr="disabled" @endif
            class="relative z-10 -ml-[11px] inline-flex h-12 flex-1 items-center justify-center gap-2 rounded-r-full bg-primary-container pl-9 pr-6 font-label-md text-label-md text-on-primary-container shadow-sm transition-all duration-500 ease-out [-webkit-mask-image:radial-gradient(circle_27px_at_-12px_center,transparent_26px,#000_27px)] [mask-image:radial-gradient(circle_27px_at_-12px_center,transparent_26px,#000_27px)] hover:bg-primary hover:text-on-primary hover:shadow-md disabled:cursor-not-allowed disabled:opacity-60"
        >
            @if ($target)
                <span wire:loading wire:target="{{ $target }}" class="h-4 w-4 animate-spin rounded-full border-2 border-current border-r-transparent"></span>
            @endif

            {{ $label }}
        </button>
    </div>

</div>
