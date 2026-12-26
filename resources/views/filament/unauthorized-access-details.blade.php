{{-- O foco começa na primeira linha: sem isso a janela abre rolada até o primeiro controle, que fica no fim. --}}
<table class="detail-table">
    <tbody>
        @foreach ($record->detailRows() as $label => $value)
            <tr>
                <th scope="row" @if ($loop->first) tabindex="-1" autofocus @endif>{{ $label }}</th>
                <td>{{ $value ?: '-' }}</td>
            </tr>
        @endforeach
    </tbody>
</table>

@foreach (['Headers' => $record->headers, 'Query' => $record->query, 'Payload' => $record->payload, 'Cookies' => $record->cookies, 'Server' => $record->server] as $title => $data)
    @if (! empty($data))
        <div>
            <h3 class="detail-title">{{ $title }}</h3>
            <pre class="detail-code" tabindex="0" role="region" aria-label="{{ $title }}">{{ json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) }}</pre>
        </div>
    @endif
@endforeach
