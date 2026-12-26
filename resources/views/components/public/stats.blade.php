{{-- Pares de número e rótulo; "singular|plural" no rótulo escolhe pelo número. --}}
@props(['items'])

<dl {{ $attributes->class('stats') }}>
    @foreach ($items as [$value, $label])
        <div>
            <dt>{{ trans_choice($label, $value) }}</dt>
            <dd>{{ number_format($value, 0, ',', '.') }}</dd>
        </div>
    @endforeach
</dl>
