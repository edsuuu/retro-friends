@props(['editable' => false, 'section', 'label'])

@if ($editable)
    <div class="retro-container py-8">
        <button
            type="button"
            wire:click="toggleSection('{{ $section }}')"
            class="flex w-full cursor-pointer items-center justify-center gap-2 rounded-xl border border-dashed border-outline-variant/50 py-6 font-label-md text-label-md text-on-surface-variant hover:border-primary-container hover:text-primary"
        >
            <span class="material-symbols-outlined">undo</span>
            {{ $label }} removida — restaurar
        </button>
    </div>
@endif
