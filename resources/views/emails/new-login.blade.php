<x-mail.layout
    :title="__('Novo acesso à sua conta')"
    :preheader="__('Detectamos um login de um dispositivo ou local novo.')"
    :rows="$rows"
    :cta-url="$profileUrl"
    :cta-label="__('Revisar minha conta')"
    :foot-note="__('Enviamos este alerta sempre que sua conta é acessada de um lugar que ainda não conhecíamos.')"
>
    <p style="margin:0 0 16px 0;">
        {{ __('Olá, :name. Sua conta foi acessada de um dispositivo ou local que ainda não tínhamos registrado.', ['name' => $user->name]) }}
    </p>

    <p style="margin:0;">
        {{ __('Se foi você, pode ignorar este e-mail. Se não reconhece este acesso, troque sua senha agora mesmo.') }}
    </p>
</x-mail.layout>
