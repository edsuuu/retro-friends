{{-- Pares de número e rótulo; "singular|plural" no rótulo escolhe pelo número; item nulo não aparece. --}}
@props(['items'])

<dl {{ $attributes->class('stats') }}>
    @foreach (array_filter($items) as [$value, $label])
        <div>
            <dt>{{ trans_choice($label, $value) }}</dt>
            <dd>{{ number_format($value, 0, ',', '.') }}</dd>
        </div>
    @endforeach
</dl>
