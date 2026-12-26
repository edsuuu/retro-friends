@props(['editable' => false, 'section', 'label'])

@if ($editable)
    <div class="page-width py-8">
        <button type="button" wire:click="toggleSection('{{ $section }}')" class="photo-empty min-h-20 !flex-row">
            <x-ui.icon name="undo" />
            {{ $label }} removida. Restaurar
        </button>
    </div>
@endif
