<div class="flex flex-col gap-3">
    @foreach($messages as $message)
        <div @class([
            'rounded-lg border p-3 text-sm',
            'border-primary-300 bg-primary-50 dark:border-primary-700 dark:bg-primary-950' => $message->from_admin,
            'border-gray-200 bg-gray-50 dark:border-gray-700 dark:bg-gray-900' => ! $message->from_admin,
        ])>
            <p class="mb-1 text-xs text-gray-500 dark:text-gray-400">
                {{ $message->from_admin ? 'Equipe' : $message->user->name }}
                · {{ $message->created_at->format('d/m/Y H:i') }}
            </p>
            <p class="whitespace-pre-line text-gray-900 dark:text-gray-100">{{ $message->body }}</p>
        </div>
    @endforeach
</div>
