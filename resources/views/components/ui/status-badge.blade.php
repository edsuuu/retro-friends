@props(['status'])

<span {{ $attributes->class([
    'inline-flex items-center gap-2 rounded-full border px-3 py-1 font-caption text-caption',
    'border-emerald-200 bg-emerald-50 text-emerald-700' => $status->tone() === 'success',
    'border-amber-200 bg-amber-50 text-amber-700' => $status->tone() === 'warning',
    'border-red-200 bg-red-50 text-red-700' => $status->tone() === 'danger',
    'border-outline-variant/40 bg-surface-container text-secondary' => ! in_array($status->tone(), ['success', 'warning', 'danger'], true),
]) }}>
    <span class="h-1.5 w-1.5 rounded-full bg-current"></span>
    {{ $status->label() }}
</span>
