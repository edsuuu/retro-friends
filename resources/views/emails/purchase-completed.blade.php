<x-mail.layout
    :title="__('Pagamento aprovado — sua página está no ar!')"
    :preheader="__('Compra confirmada. O link da sua página já está pronto para compartilhar.')"
    :rows="$rows"
    :cta-url="$siteUrl"
    :cta-label="__('Ver minha página')"
    :foot-note="__('Guarde este e-mail: ele tem o link da sua página.')"
>
    <p style="margin:0 0 16px 0;">
        {{ __('Recebemos seu pagamento e sua página já está publicada. É só clicar no botão abaixo ou compartilhar o link com quem você quiser.') }}
    </p>

    <p style="margin:0;">
        {{ __('Obrigado, :name!', ['name' => $user->name]) }}
    </p>
</x-mail.layout>
