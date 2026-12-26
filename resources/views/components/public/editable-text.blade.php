@props([
    'site',
    'field' => null,
    'column' => null,
    'value' => null,
    'default' => '',
    'editable' => false,
    'tag' => 'span',
])

<{{ $tag }}
    {{ $attributes->class(['editable' => $editable]) }}
    @if ($editable)
        contenteditable="plaintext-only"
        x-on:focus="$el.before = $el.innerText"
        x-on:blur="$el.innerText !== $el.before && $wire.{{ is_null($column) ? "setText('".$field."'" : "saveField('".$column."'" }}, $event.target.innerText.trim())"
    @endif
>{{ is_null($column) ? $site->text($field, $default) : ($value ?: $default) }}</{{ $tag }}>
