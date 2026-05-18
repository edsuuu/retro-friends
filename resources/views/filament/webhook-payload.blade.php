<div class="w-full max-w-full overflow-hidden rounded-lg bg-gray-950 p-4">
    <pre
        class="max-h-[520px] w-full max-w-full overflow-auto text-xs leading-relaxed text-green-300"
        style="min-width: 0; white-space: pre-wrap; overflow-wrap: anywhere; word-break: break-word;"
    >{{ json_encode($record->payload, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) }}</pre>
</div>
