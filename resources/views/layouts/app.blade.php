<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1.0" />

        <script>
            (function () {
                try {
                    var stored = localStorage.getItem('theme');
                    var systemDark = window.matchMedia && window.matchMedia('(prefers-color-scheme: dark)').matches;
                    var useDark = stored === 'dark' || (stored === 'system' && systemDark);
                    document.documentElement.classList.toggle('dark', useDark);
                    document.documentElement.dataset.theme = useDark ? 'dark' : 'light';
                    localStorage.setItem('flux.appearance', useDark ? 'dark' : 'light');
                    document.documentElement.classList.toggle('sidebar-hidden', localStorage.getItem('sidebar') === 'hidden');
                } catch (e) {
                    document.documentElement.classList.remove('dark');
                    document.documentElement.dataset.theme = 'light';
                }
            })();
        </script>

        <title>
            {{ filled($title ?? null) ? $title.' - '.config('app.name', 'Laravel') : config('app.name', 'Laravel') }}
        </title>

        <link rel="icon" href="/favicon.ico" sizes="any">
        <link rel="icon" href="/favicon.svg" type="image/svg+xml">
        <link rel="apple-touch-icon" href="/apple-touch-icon.png">

        @fonts

        @vite(['resources/css/app.css', 'resources/js/app.js'])

        @livewireStyles
    </head>
    <body class="flex min-h-dvh flex-col">
        <a href="#conteudo" class="skip-link">Pular para o conteúdo</a>

        <x-ui.sandbox-banner />

        @if (in_array($layout, ['navbar', 'checkout', 'auth'], true))
            <x-ui.navbar :context="$layout" />
        @endif

        @if ($layout === 'client')
            <x-client.shell>
                <div id="conteudo" tabindex="-1" class="outline-none">{{ $slot }}</div>
            </x-client.shell>
        @else
            <div id="conteudo" tabindex="-1" @class(['min-w-0 flex-1 outline-none', 'flex flex-col' => $layout === 'auth'])>{{ $slot }}</div>
        @endif

        @livewireScripts
        @fluxScripts
    </body>
</html>
