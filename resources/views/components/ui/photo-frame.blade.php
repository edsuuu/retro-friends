@props([
    'src',
    'alt' => '',
    'caption' => null,
    // Data já escrita, como 25/12/2026.
    'date' => null,
    // Giro em graus. Só aparece a partir de 768 px e some com movimento reduzido.
    'turn' => 0,
    'ratio' => '4 / 3',
])

<figure {{ $attributes->class('photo-frame')->style(['--turn: '.$turn]) }}>
    <img src="{{ $src }}" alt="{{ $alt }}" style="aspect-ratio: {{ $ratio }}">

    @if ($caption || $date)
        <figcaption>
            <span>{{ $caption }}</span>

            @if ($date)
                <span class="date-stamp">{{ $date }}</span>
            @endif
        </figcaption>
    @endif
</figure>
