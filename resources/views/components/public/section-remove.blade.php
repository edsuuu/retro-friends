@props(['editable' => false, 'section', 'label' => 'Remover seção'])

@if ($editable)
    <button
        type="button"
        wire:click="askConfirm('toggleSection', '{{ $section }}', '{{ $label }}?', 'Dá para restaurar depois, no mesmo lugar.')"
        class="btn btn-secondary shrink-0"
    >
        <x-ui.icon name="delete" />
        {{ $label }}
    </button>
@endif
