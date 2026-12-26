@props([
    'title',
    'preheader' => '',
    'rows' => [],
    'ctaUrl' => null,
    'ctaLabel' => null,
    'footNote' => null,
])

{{-- Tudo em <table> com estilo inline: Outlook e Gmail ignoram <style> externo e boa parte do CSS moderno, então nada
     de flex, grid ou variável. As cores são as do tema claro de resources/css/tokens.css, escritas por extenso. --}}
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="color-scheme" content="light">
    <title>{{ $title }}</title>
</head>
<body style="margin:0;padding:0;background-color:#f6f1e7;">
<table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" bgcolor="#f6f1e7" style="margin:0;padding:0;background-color:#f6f1e7;">
    <tr>
        <td align="center" style="padding:24px 16px;">
            @if ($preheader)
                {{-- Trecho de pré-visualização da caixa de entrada: escondido no corpo do e-mail. --}}
                <div style="display:none;max-height:0;overflow:hidden;mso-hide:all;font-size:1px;line-height:1px;color:#f6f1e7;">
                    {{ $preheader }}
                </div>
            @endif

            {{-- O Outlook não entende max-width: para ele a largura vem desta tabela por fora. --}}
            <!--[if mso]><table role="presentation" width="600" cellpadding="0" cellspacing="0" border="0"><tr><td><![endif]-->
            <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" style="width:100%;max-width:600px;">
                <tr>
                    <td style="padding:0 0 16px 0;">
                        <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0">
                            <tr>
                                <td align="left" style="font-family:'Bricolage Grotesque','Instrument Sans',Arial,Helvetica,sans-serif;font-size:22px;line-height:1.2;font-weight:800;color:#1f1a17;letter-spacing:-0.5px;">
                                    {{ config('app.name') }}
                                </td>
                                <td align="right">
                                    <span style="display:inline-block;padding:0 6px;border:2px solid #b3361a;border-radius:4px;font-family:'DM Mono',Menlo,Consolas,'Courier New',monospace;font-size:14px;line-height:1.5;font-weight:500;color:#b3361a;white-space:nowrap;">{{ now()->format('d/m/Y') }}</span>
                                </td>
                            </tr>
                        </table>
                    </td>
                </tr>

                <tr>
                    <td bgcolor="#fffdf8" style="padding:32px 24px;background-color:#fffdf8;border:1px solid #d0cac2;border-radius:16px;">
                        <h1 style="margin:0 0 16px 0;font-family:'Bricolage Grotesque','Instrument Sans',Arial,Helvetica,sans-serif;font-size:26px;line-height:1.2;font-weight:800;color:#1f1a17;letter-spacing:-0.5px;">{{ $title }}</h1>

                        <div style="font-family:'Instrument Sans',Arial,Helvetica,sans-serif;font-size:16px;line-height:1.6;color:#1f1a17;word-break:break-word;">
                            {{ $slot }}
                        </div>

                        @if ($rows !== [])
                            <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" style="margin-top:24px;border-top:1px solid #d0cac2;">
                                @foreach ($rows as $label => $value)
                                    <tr>
                                        <td width="34%" valign="top" style="padding:10px 12px 10px 0;border-bottom:1px solid #d0cac2;font-family:'Instrument Sans',Arial,Helvetica,sans-serif;font-size:14px;line-height:1.5;color:#5a4f47;">
                                            {{ $label }}
                                        </td>
                                        <td valign="top" style="padding:10px 0;border-bottom:1px solid #d0cac2;font-family:'Instrument Sans',Arial,Helvetica,sans-serif;font-size:14px;line-height:1.5;color:#1f1a17;word-break:break-word;">
                                            {{ $value === null || $value === '' ? '—' : $value }}
                                        </td>
                                    </tr>
                                @endforeach
                            </table>
                        @endif

                        @if ($ctaUrl && $ctaLabel)
                            {{-- Botão como célula com bgcolor: <a> com padding some no Outlook. A borda de dentro é o filete do carimbo. --}}
                            <table role="presentation" cellpadding="0" cellspacing="0" border="0" style="margin-top:28px;">
                                <tr>
                                    <td align="center" bgcolor="#b3361a" style="padding:3px;background-color:#b3361a;border-radius:10px;">
                                        <a href="{{ $ctaUrl }}" target="_blank" rel="noopener" style="display:inline-block;padding:12px 24px;border:1px solid #d5907e;border-radius:7px;font-family:'Instrument Sans',Arial,Helvetica,sans-serif;font-size:16px;line-height:1.25;font-weight:600;color:#fffdf8;text-decoration:none;">{{ $ctaLabel }}</a>
                                    </td>
                                </tr>
                            </table>

                            <p style="margin:20px 0 0 0;font-family:'Instrument Sans',Arial,Helvetica,sans-serif;font-size:14px;line-height:1.5;color:#5a4f47;word-break:break-all;">
                                {{ __('Se o botão não funcionar, copie e cole este endereço:') }}<br>
                                <a href="{{ $ctaUrl }}" target="_blank" rel="noopener" style="color:#b3361a;">{{ $ctaUrl }}</a>
                            </p>
                        @endif
                    </td>
                </tr>

                <tr>
                    <td style="padding:20px 24px 0 24px;font-family:'Instrument Sans',Arial,Helvetica,sans-serif;font-size:14px;line-height:1.5;color:#5a4f47;">
                        @if ($footNote)
                            {{ $footNote }}<br><br>
                        @endif
                        &copy; {{ now()->year }} {{ config('app.name') }}
                    </td>
                </tr>
            </table>
            <!--[if mso]></td></tr></table><![endif]-->
        </td>
    </tr>
</table>
</body>
</html>
