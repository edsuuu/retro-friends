<div class="space-y-4">
    <div class="overflow-hidden rounded-lg border border-gray-200 dark:border-white/10">
        <table class="w-full text-sm">
            <tbody class="divide-y divide-gray-200 dark:divide-white/10">
                @foreach ($record->detailRows() as $label => $value)
                    <tr>
                        <td class="bg-gray-50 px-3 py-2 font-medium text-gray-700 dark:bg-white/5 dark:text-gray-300" style="width:30%">{{ $label }}</td>
                        <td class="px-3 py-2 text-gray-900 break-all dark:text-gray-100">{{ $value ?? '-' }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    @if (! empty($record->headers))
        <div>
            <h3 class="mb-1 text-sm font-semibold text-gray-700 dark:text-gray-300">Headers relevantes</h3>
            <div class="rounded-lg bg-gray-950 p-3">
                <pre class="max-h-72 overflow-auto whitespace-pre-wrap text-xs leading-relaxed text-green-300">{{ json_encode($record->headers, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) }}</pre>
            </div>
        </div>
    @endif
</div>
