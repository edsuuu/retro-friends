@props([
    'id',
    'icon',
    'title',
    'open' => false,
])

{{-- Não usa <details>: com x-collapse a abertura e o fechamento ficam suaves. --}}
<div
    x-cloak
    class="retro-accordion"
    x-data="{ open: @js((bool) $open) }"
    x-on:abrir-secao.window="if ($event.detail.secao === '{{ $id }}') { open = true; $nextTick(() => $el.scrollIntoView({ block: 'start', behavior: 'smooth' })) }"
>
    <button type="button" class="retro-accordion-summary" x-on:click="open = ! open" x-bind:aria-expanded="open">
        <span class="flex items-center gap-2">
            <span class="material-symbols-outlined text-primary">{{ $icon }}</span>
            {{ $title }}
        </span>
        <span class="material-symbols-outlined" x-text="open ? 'expand_less' : 'expand_more'">expand_more</span>
    </button>

    {{-- x-cloak fica no bloco de fora: aqui dentro o display:none !important dele
         impediria o x-collapse de medir a altura da seção. --}}
    <div x-show="open" x-collapse>
        <div class="space-y-4 px-4 py-5">
            {{ $slot }}
        </div>
    </div>
</div>
