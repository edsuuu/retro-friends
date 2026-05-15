<div class="rounded-lg bg-gray-950 p-4">
    <pre class="max-h-[520px] overflow-auto whitespace-pre-wrap text-xs leading-relaxed text-green-300">{{ json_encode($record->payload, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) }}</pre>
</div>
