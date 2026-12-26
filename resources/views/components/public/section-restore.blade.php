@props(['editable' => false, 'section', 'label'])

@if ($editable)
    <div class="retro-container py-8">
        <button type="button" wire:click="toggleSection('{{ $section }}')" class="photo-empty min-h-20 !flex-row">
            <span class="material-symbols-outlined" aria-hidden="true">undo</span>
            {{ $label }} removida. Restaurar
        </button>
    </div>
@endif
