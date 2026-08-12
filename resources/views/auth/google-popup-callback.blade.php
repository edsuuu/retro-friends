<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>{{ __('Autenticando…') }}</title>
        <style>
            body {
                margin: 0;
                display: flex;
                min-height: 100vh;
                align-items: center;
                justify-content: center;
                font-family: Inter, system-ui, sans-serif;
                font-size: 14px;
                color: #4b4453;
                background: #fdf7fb;
            }
        </style>
    </head>
    <body>
        <p>{{ $payload['status'] === 'success' ? __('Autenticado! Você já pode fechar esta janela.') : $payload['message'] }}</p>

        <script>
            (function () {
                var payload = @json($payload);
                var origin = window.location.origin;

                if (window.opener && ! window.opener.closed) {
                    window.opener.postMessage(payload, origin);
                    window.close();

                    return;
                }

                // Popup foi aberto sem opener (ou o opener sumiu): segue o fluxo normal na própria janela.
                window.location.replace(payload.redirect || @json(route('login')));
            })();
        </script>
    </body>
</html>
