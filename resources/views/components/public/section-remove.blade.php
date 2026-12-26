@props(['editable' => false, 'section', 'label' => 'Remover seção'])

@if ($editable)
    <button
        type="button"
        wire:click="askConfirm('toggleSection', '{{ $section }}', '{{ $label }}?', 'Dá para restaurar depois, no mesmo lugar.')"
        class="btn btn-secondary shrink-0"
    >
        <span class="material-symbols-outlined" aria-hidden="true">delete</span>
        {{ $label }}
    </button>
@endif
