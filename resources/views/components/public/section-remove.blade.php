@props(['editable' => false, 'section', 'label' => 'Remover seção'])

@if ($editable)
    <button
        type="button"
        wire:click="askConfirm('toggleSection', '{{ $section }}', '{{ $label }}?', 'Dá para restaurar depois, no mesmo lugar.')"
        class="inline-flex shrink-0 items-center gap-1 rounded-full border border-outline-variant/40 px-3 py-1 font-caption text-caption text-on-surface-variant hover:border-error hover:text-error"
    >
        <span class="material-symbols-outlined text-[18px]">delete</span>
        {{ $label }}
    </button>
@endif
