{{-- O conteúdo vem em texto cru (entre as diretivas de verbatim) e é desenhado aqui: o exemplo na
     tela e o trecho para copiar são sempre o mesmo código. --}}
@props(['title', 'note' => null])

<section {{ $attributes->class('min-w-0') }}>
    <h3 class="text-lg font-semibold">{{ $title }}</h3>

    @if ($note)
        <p class="mt-1 max-w-prose text-ink-2">{{ $note }}</p>
    @endif

    <div class="mt-4 rounded-card border bg-paper p-4 md:p-6">{!! Blade::render(trim((string) $slot)) !!}</div>

    <details class="mt-2" x-data="{ copied: false }">
        <summary class="text-link">Ver o código</summary>

        <div class="relative rounded-control bg-paper-2">
            <pre x-ref="code" tabindex="0" class="overflow-x-auto p-4 pt-16 font-mono text-small text-ink sm:pr-32 sm:pt-4">{{ trim((string) $slot) }}</pre>

            <button
                type="button"
                class="btn btn-secondary absolute top-2 right-2"
                x-on:click="navigator.clipboard.writeText($refs.code.textContent).then(() => { copied = true; setTimeout(() => copied = false, 2000) })"
            >
                <span x-text="copied ? 'Copiado' : 'Copiar'" aria-live="polite">Copiar</span>
            </button>
        </div>
    </details>
</section>
