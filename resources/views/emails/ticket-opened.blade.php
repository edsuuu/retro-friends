<x-mail.layout
    :title="__('Novo chamado de :name', ['name' => $ticket->user->name])"
    :preheader="$ticket->subject"
    :cta-url="$panelUrl"
    :cta-label="__('Abrir no painel')"
    :foot-note="__('Você recebeu este e-mail porque administra o suporte do :app.', ['app' => config()->string('app.name')])"
>
    <p style="margin:0 0 16px 0;"><strong>{{ $ticket->subject }}</strong></p>

    <p style="margin:0 0 16px 0;white-space:pre-line;">{{ $body }}</p>

    <p style="margin:0;">{{ __('Cliente: :email', ['email' => $ticket->user->email]) }}</p>
</x-mail.layout>
