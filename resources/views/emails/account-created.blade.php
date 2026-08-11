<x-mail.layout
    :title="__('Bem-vindo(a), :name!', ['name' => $user->name])"
    :preheader="__('Sua conta foi criada. Comece a montar sua página agora.')"
    :cta-url="$dashboardUrl"
    :cta-label="__('Acessar meu painel')"
    :foot-note="__('Você recebeu este e-mail porque uma conta foi criada com este endereço.')"
>
    <p style="margin:0 0 16px 0;">
        {{ __('Sua conta foi criada com sucesso. A partir do painel você monta sua página, escolhe o tema, sobe as fotos e compartilha o link com quem quiser.') }}
    </p>

    <p style="margin:0;">
        {{ __('Qualquer dúvida, é só responder este e-mail.') }}
    </p>
</x-mail.layout>
