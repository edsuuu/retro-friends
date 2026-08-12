<x-mail.layout
    :title="__('Seu chamado foi encerrado')"
    :preheader="$ticket->subject"
    :cta-url="$ticketsUrl"
    :cta-label="__('Ver meus chamados')"
    :foot-note="__('Precisando de mais alguma coisa, é só abrir um novo chamado.')"
>
    <p style="margin:0 0 16px 0;"><strong>{{ $ticket->subject }}</strong></p>

    <p style="margin:0;">
        {{ __('Consideramos este atendimento concluído. A conversa continua disponível para consulta, mas não aceita novas respostas — se precisar, abra um novo chamado.') }}
    </p>
</x-mail.layout>
