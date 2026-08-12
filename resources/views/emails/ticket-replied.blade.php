<x-mail.layout
    :title="__('Nova resposta no seu chamado')"
    :preheader="$ticket->subject"
    :cta-url="$ticketUrl"
    :cta-label="__('Ver conversa')"
    :foot-note="__('Você recebeu este e-mail porque participa deste chamado.')"
>
    <p style="margin:0 0 16px 0;"><strong>{{ $ticket->subject }}</strong></p>

    <p style="margin:0 0 16px 0;white-space:pre-line;">{{ $body }}</p>

    @unless ($fromAdmin)
        <p style="margin:0;">{{ __('Cliente: :email', ['email' => $ticket->user->email]) }}</p>
    @endunless
</x-mail.layout>
