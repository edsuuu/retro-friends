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

        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Playfair+Display:wght@600;700&family=Material+Symbols+Outlined:wght@100..700&display=swap" rel="stylesheet">

        @fonts

        @vite(['resources/css/app.css', 'resources/js/app.js'])
        <!-- @fluxAppearance -->

        @livewireStyles
    </head>
    <body class="flex min-h-screen flex-col bg-background text-on-background {{ $layout === 'auth' ? 'overflow-hidden' : '' }}">
        @if($layout === 'sidebar')
            <x-sidebar />
        @elseif($layout === 'client')
            <x-client.sidebar />
        @elseif(in_array($layout, ['navbar', 'checkout'], true))
            <x-ui.navbar :context="$layout" />
        @elseif($layout === 'public')
            {{-- No navbar for public share page --}}
        @endif

        @if($layout === 'auth')
            <div class="relative h-dvh w-full overflow-hidden">
                <x-ui.navbar :context="$layout" />
                {{ $slot }}
            </div>
        @else
            <div class="min-w-0 flex-1 {{ in_array($layout, ['client', 'sidebar'], true) ? 'md:ml-64' : '' }} {{ $layout === 'client' ? 'pt-14 md:pt-0' : '' }}">
                {{ $slot }}
            </div>
        @endif

        @livewireScripts
        @fluxScripts
    </body>
</html>
