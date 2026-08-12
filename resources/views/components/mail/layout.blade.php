@props([
    'title',
    'preheader' => '',
    'rows' => [],
    'ctaUrl' => null,
    'ctaLabel' => null,
    'footNote' => null,
])

{{-- Tudo em <table> com estilo inline: Outlook e Gmail ignoram <style> externo e boa parte
     do CSS moderno, então largura fixa de 600px e nada de flex/grid. --}}
<table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" style="margin:0;padding:0;background-color:#fbf9f8;">
    <tr>
        <td align="center" style="padding:0;">
            @if ($preheader)
                {{-- Trecho de pré-visualização da caixa de entrada: escondido no corpo do e-mail. --}}
                <div style="display:none;max-height:0;overflow:hidden;mso-hide:all;font-size:1px;line-height:1px;color:#fbf9f8;">
                    {{ $preheader }}
                </div>
            @endif

            <table role="presentation" width="600" cellpadding="0" cellspacing="0" border="0" style="width:600px;max-width:600px;">
                <tr>
                    <td align="center" style="padding:32px 24px 24px 24px;font-family:Georgia,'Times New Roman',serif;font-size:22px;font-weight:bold;color:#795649;letter-spacing:0.5px;">
                        {{ config('app.name') }}
                    </td>
                </tr>

                <tr>
                    <td style="padding:0 24px;">
                        <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" style="background-color:#ffffff;border:1px solid #d4c3bd;border-radius:12px;">
                            {{-- Faixa em primary-container: é o acento pêssego que o keepsake-card
                                 usa no app. Sombra não sobrevive ao Gmail, então a barra faz esse papel. --}}
                            <tr>
                                <td bgcolor="#e5b8a8" style="height:6px;line-height:6px;font-size:0;border-radius:12px 12px 0 0;">&nbsp;</td>
                            </tr>

                            <tr>
                                <td style="padding:32px 32px 8px 32px;font-family:Georgia,'Times New Roman',serif;font-size:26px;line-height:1.3;color:#1b1c1b;">
                                    {{ $title }}
                                </td>
                            </tr>

                            <tr>
                                <td style="padding:8px 32px 0 32px;font-family:Arial,Helvetica,sans-serif;font-size:16px;line-height:1.6;color:#504440;">
                                    {{ $slot }}
                                </td>
                            </tr>

                            @if ($rows !== [])
                                <tr>
                                    <td style="padding:24px 32px 0 32px;">
                                        <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" style="background-color:#f5f3f2;border:1px solid #d4c3bd;border-radius:8px;">
                                            @foreach ($rows as $label => $value)
                                                <tr>
                                                    <td width="40%" style="padding:10px 16px;font-family:Arial,Helvetica,sans-serif;font-size:14px;color:#82746f;border-bottom:{{ $loop->last ? 'none' : '1px solid #efedec' }};">
                                                        {{ $label }}
                                                    </td>
                                                    <td style="padding:10px 16px;font-family:Arial,Helvetica,sans-serif;font-size:14px;color:#1b1c1b;word-break:break-word;border-bottom:{{ $loop->last ? 'none' : '1px solid #efedec' }};">
                                                        {{ $value === null || $value === '' ? '—' : $value }}
                                                    </td>
                                                </tr>
                                            @endforeach
                                        </table>
                                    </td>
                                </tr>
                            @endif

                            @if ($ctaUrl && $ctaLabel)
                                <tr>
                                    <td align="center" style="padding:28px 32px 8px 32px;">
                                        {{-- Botão como célula com bgcolor: <a> com padding some no Outlook. --}}
                                        <table role="presentation" cellpadding="0" cellspacing="0" border="0">
                                            <tr>
                                                <td align="center" bgcolor="#795649" style="border-radius:8px;">
                                                    <a href="{{ $ctaUrl }}" target="_blank" rel="noopener" style="display:inline-block;padding:14px 32px;font-family:Arial,Helvetica,sans-serif;font-size:16px;font-weight:bold;color:#ffffff;text-decoration:none;border-radius:8px;">
                                                        {{ $ctaLabel }}
                                                    </a>
                                                </td>
                                            </tr>
                                        </table>
                                    </td>
                                </tr>

                                <tr>
                                    <td align="center" style="padding:12px 32px 0 32px;font-family:Arial,Helvetica,sans-serif;font-size:12px;line-height:1.6;color:#82746f;word-break:break-all;">
                                        {{ __('Se o botão não funcionar, copie e cole este endereço:') }}<br>
                                        <a href="{{ $ctaUrl }}" target="_blank" rel="noopener" style="color:#795649;">{{ $ctaUrl }}</a>
                                    </td>
                                </tr>
                            @endif

                            <tr>
                                <td style="padding:32px;"></td>
                            </tr>
                        </table>
                    </td>
                </tr>

                <tr>
                    <td align="center" style="padding:24px;font-family:Arial,Helvetica,sans-serif;font-size:12px;line-height:1.6;color:#82746f;">
                        @if ($footNote)
                            {{ $footNote }}<br><br>
                        @endif
                        &copy; {{ now()->year }} {{ config('app.name') }}
                    </td>
                </tr>
            </table>
        </td>
    </tr>
</table>
