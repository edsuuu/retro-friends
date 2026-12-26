<x-mail.layout
    :title="__('Crie uma senha nova')"
    :preheader="__('O link vale por :count minutos.', ['count' => $minutes])"
    :cta-url="$resetUrl"
    :cta-label="__('Criar senha nova')"
    :foot-note="__('Se você não pediu a troca, ignore este e-mail: sua senha continua a mesma.')"
>
    <p style="margin:0 0 16px 0;">
        {{ __('Recebemos um pedido para trocar a senha da sua conta. Clique no botão abaixo para escolher a nova.') }}
    </p>

    <p style="margin:0;">
        {{ __('O link vale por :count minutos.', ['count' => $minutes]) }}
    </p>
</x-mail.layout>
