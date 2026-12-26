@foreach($messages as $message)
    <div @class(['detail-message', 'detail-message-team' => $message->from_admin])>
        <p class="detail-message-author">
            {{ $message->from_admin ? 'Equipe' : $message->user->name }}
            · {{ $message->created_at->format('d/m/Y H:i') }}
        </p>
        <p class="detail-message-body">{{ $message->body }}</p>
    </div>
@endforeach
