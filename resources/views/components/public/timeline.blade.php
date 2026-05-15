@props(['site'])

@php
    $date = $site->main_date?->translatedFormat('d \d\e F \d\e Y') ?? 'Data especial';
    $items = [
        ['date' => $date, 'title' => 'O começo', 'body' => 'O dia que marcou o início desta história e ganhou um lugar permanente na memória.', 'icon' => 'favorite'],
        ['date' => 'Momentos compartilhados', 'title' => 'Capítulos importantes', 'body' => 'Fotos, mensagens e pequenos detalhes que contam o caminho percorrido até aqui.', 'icon' => 'auto_stories'],
        ['date' => 'Hoje', 'title' => 'Uma página para compartilhar', 'body' => 'Um endereço público e um QR Code para levar essa lembrança a quem também faz parte dela.', 'icon' => 'qr_code_2'],
    ];
@endphp

<section class="bg-surface py-section-gap">
    <div class="eternize-container">
        <div class="mb-16 text-center">
            <span class="font-label-md text-label-md uppercase tracking-wider text-primary">Linha do tempo</span>
            <h2 class="font-headline-md text-headline-md text-on-surface">Capítulos inesquecíveis</h2>
        </div>

        <div class="memory-timeline-line relative">
            @foreach($items as $item)
                <div class="relative z-10 mb-16 grid gap-gutter md:grid-cols-2 md:items-center">
                    <div class="{{ $loop->odd ? 'md:text-right md:pr-16' : 'md:col-start-2 md:pl-16' }}">
                        <div class="mb-2 font-label-md text-label-md text-primary">{{ $item['date'] }}</div>
                        <h3 class="mb-4 font-headline-sm text-headline-sm text-on-surface">{{ $item['title'] }}</h3>
                        <p class="font-body-md text-body-md text-on-surface-variant">{{ $item['body'] }}</p>
                    </div>
                    <div class="absolute left-1/2 top-4 hidden h-12 w-12 -translate-x-1/2 items-center justify-center rounded-full border-2 border-primary-container bg-white md:flex">
                        <span class="material-symbols-outlined text-primary">{{ $item['icon'] }}</span>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>
