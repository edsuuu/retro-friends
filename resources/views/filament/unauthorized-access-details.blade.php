@php
    /** @var \App\Models\UnauthorizedAccessLog $record */
    $rows = [
        'Data' => $record->created_at?->format('d/m/Y H:i:s'),
        'IP' => $record->ip,
        'Usuário' => $record->user?->email ?? 'Anônimo',
        'Método' => $record->method,
        'Status' => $record->status_code,
        'Motivo' => $record->reason,
        'URL' => $record->url,
        'Rota nomeada' => $record->route_name,
        'Referer' => $record->referer,
        'Navegador' => $record->browser,
        'Plataforma' => $record->platform,
        'Dispositivo' => $record->device,
        'Bot' => $record->is_bot ? 'Sim' : 'Não',
        'País' => $record->country,
        'User Agent' => $record->user_agent,
        'Session ID' => $record->session_id,
    ];
@endphp

<div class="space-y-4">
    <div class="overflow-hidden rounded-lg border border-gray-200 dark:border-white/10">
        <table class="w-full text-sm">
            <tbody class="divide-y divide-gray-200 dark:divide-white/10">
                @foreach ($rows as $label => $value)
                    <tr>
                        <td class="bg-gray-50 px-3 py-2 font-medium text-gray-700 dark:bg-white/5 dark:text-gray-300" style="width:30%">{{ $label }}</td>
                        <td class="px-3 py-2 text-gray-900 break-all dark:text-gray-100">{{ $value ?: '-' }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    @foreach (['Headers' => $record->headers, 'Query' => $record->query, 'Payload' => $record->payload, 'Cookies' => $record->cookies, 'Server' => $record->server] as $title => $data)
        @if (! empty($data))
            <div>
                <h3 class="mb-1 text-sm font-semibold text-gray-700 dark:text-gray-300">{{ $title }}</h3>
                <div class="rounded-lg bg-gray-950 p-3">
                    <pre class="max-h-72 overflow-auto whitespace-pre-wrap text-xs leading-relaxed text-green-300">{{ json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) }}</pre>
                </div>
            </div>
        @endif
    @endforeach
</div>
