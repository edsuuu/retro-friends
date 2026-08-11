@props([
    'site',
    'field' => null,
    'column' => null,
    'value' => null,
    'default' => '',
    'editable' => false,
    'tag' => 'span',
    'section' => null,
])

<{{ $tag }}
    {{ $attributes->class([
        'cursor-text rounded outline-dashed outline-2 outline-offset-4 outline-transparent hover:outline-primary-container focus:outline-primary-container' => $editable,
    ]) }}
    @if ($editable)
        contenteditable="plaintext-only"
        x-on:focus="$dispatch('abrir-secao', { secao: '{{ $section ?? match (true) {
            $column === 'message' => 'mensagem',
            ! is_null($column) => 'capa',
            str_contains((string) $field, 'gallery') => 'galeria',
            str_contains((string) $field, 'timeline') => 'timeline',
            str_contains((string) $field, 'counter') => 'contador',
            default => 'capa',
        } }}' })"
        x-on:blur="$wire.{{ is_null($column) ? "setText('".$field."'" : "saveField('".$column."'" }}, $event.target.innerText.trim())"
    @endif
>{{ is_null($column) ? $site->text($field, $default) : ($value ?: $default) }}</{{ $tag }}>
