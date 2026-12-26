{{-- O foco começa na primeira linha: sem isso a janela abre rolada até o primeiro controle, que fica no fim. --}}
<table class="detail-table">
    <tbody>
        @foreach ($record->detailRows() as $label => $value)
            <tr>
                <th scope="row" @if ($loop->first) tabindex="-1" autofocus @endif>{{ $label }}</th>
                <td>{{ $value ?? '-' }}</td>
            </tr>
        @endforeach
    </tbody>
</table>

@if (! empty($record->headers))
    <div>
        <h3 class="detail-title">Headers relevantes</h3>
        <pre class="detail-code" tabindex="0" role="region" aria-label="Headers relevantes">{{ json_encode($record->headers, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) }}</pre>
    </div>
@endif
