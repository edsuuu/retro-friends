<?php

declare(strict_types=1);

return [
    /**
     * Última rede de segurança quando a página não tem foto nem fallback do tipo.
     */
    /**
     * Vitrine da landing. Só conteúdo: o tamanho de cada bloco na grade é decisão do blade.
     */
    'landing_examples' => [
        ['tag' => 'Casal', 'title' => 'Nossa história de amor', 'image' => 'https://images.unsplash.com/photo-1519741497674-611481863552?auto=format&fit=crop&w=1200&q=80'],
        ['tag' => 'Amizade', 'title' => 'Viagem de 10 anos', 'image' => 'https://images.unsplash.com/photo-1529156069898-49953e39b3ac?auto=format&fit=crop&w=1200&q=80'],
        ['tag' => 'Aniversário', 'title' => 'Meus 30 anos', 'image' => 'https://images.unsplash.com/photo-1530103862676-de8c9debad1d?auto=format&fit=crop&w=1200&q=80'],
        ['tag' => 'Casal', 'title' => 'Pedido de casamento', 'image' => 'https://images.unsplash.com/photo-1511285560929-80b456fea0bc?auto=format&fit=crop&w=1200&q=80'],
        ['tag' => 'Retrospectiva', 'title' => 'Meu 2026', 'image' => 'https://images.unsplash.com/photo-1500530855697-b586d89ba3ee?auto=format&fit=crop&w=1200&q=80'],
    ],

    'placeholder_photo' => env(
        'PUBLIC_SITE_PLACEHOLDER_PHOTO',
        'https://images.unsplash.com/photo-1519741497674-611481863552?auto=format&fit=crop&w=1400&q=80',
    ),

    /*
    |--------------------------------------------------------------------------
    | Conteúdo padrão por tipo de página
    |--------------------------------------------------------------------------
    |
    | Cada tipo tem a própria voz: rótulos, mensagem, capítulos da linha do tempo
    | e fotos de apoio. É o que aparece antes de o cliente escrever o dele.
    |
    */

    'copy' => [

        'couple' => [
            'eyebrow' => 'Nossa história',
            'section_title' => 'Nosso caminho',
            'counter_eyebrow' => 'Tempo juntos',
            'gallery_eyebrow' => 'Galeria de afetos',
            'gallery_title' => 'Momentos eternizados',
            'timeline_eyebrow' => 'Linha do tempo',
            'timeline_title' => 'Capítulos do casal',
            'message' => 'Uma página feita para guardar a história de vocês com a presença que ela merece.',
            'people' => 'Os nomes de vocês',
            'timeline' => [
                ['date' => null, 'title' => 'O primeiro encontro', 'body' => 'O dia que começou tudo e ganhou lugar permanente na memória.', 'icon' => 'favorite'],
                ['date' => 'No caminho', 'title' => 'A vida a dois', 'body' => 'Viagens, mudanças, rotinas boas e as pequenas conquistas de quem escolhe ficar.', 'icon' => 'home'],
                ['date' => 'Hoje', 'title' => 'De hoje em diante', 'body' => 'Uma página para revisitar sempre que der vontade de lembrar como chegaram até aqui.', 'icon' => 'all_inclusive'],
            ],
            'photos' => [
                'https://images.unsplash.com/photo-1519741497674-611481863552?auto=format&fit=crop&w=1200&q=80',
                'https://images.unsplash.com/photo-1529634597503-139d3726fed5?auto=format&fit=crop&w=1200&q=80',
                'https://images.unsplash.com/photo-1494774157365-9e04c6720e47?auto=format&fit=crop&w=1200&q=80',
                'https://images.unsplash.com/photo-1522673607200-164d1b6ce486?auto=format&fit=crop&w=1200&q=80',
            ],
        ],

        'friendship' => [
            'eyebrow' => 'A turma',
            'section_title' => 'Nossa amizade',
            'counter_eyebrow' => 'Tempo de amizade',
            'gallery_eyebrow' => 'Álbum da turma',
            'gallery_title' => 'Perrengues e risadas',
            'timeline_eyebrow' => 'Nossa história',
            'timeline_title' => 'Capítulos da turma',
            'message' => 'Fotos, viagens e cenas pequenas que viraram referência entre a gente.',
            'people' => 'Os nomes da turma',
            'timeline' => [
                ['date' => null, 'title' => 'Como a turma se formou', 'body' => 'A escola, o trabalho, o show, o acaso: onde tudo isso começou.', 'icon' => 'group'],
                ['date' => 'Os rolês', 'title' => 'Viagens e perrengues', 'body' => 'As histórias que só quem estava lá entende, e que rendem até hoje.', 'icon' => 'travel_explore'],
                ['date' => 'Hoje', 'title' => 'Amizade que ficou', 'body' => 'Menos encontros, mesma turma. Um lugar para guardar o que foi construído.', 'icon' => 'diversity_3'],
            ],
            'photos' => [
                'https://images.unsplash.com/photo-1529156069898-49953e39b3ac?auto=format&fit=crop&w=1200&q=80',
                'https://images.unsplash.com/photo-1543807535-eceef0bc6599?auto=format&fit=crop&w=1200&q=80',
                'https://images.unsplash.com/photo-1511632765486-a01980e01a18?auto=format&fit=crop&w=1200&q=80',
                'https://images.unsplash.com/photo-1496024840928-4c417adf211d?auto=format&fit=crop&w=1200&q=80',
            ],
        ],

        'birthday' => [
            'eyebrow' => 'Aniversário',
            'section_title' => 'Dia de festa',
            'counter_eyebrow' => 'A contagem',
            'gallery_eyebrow' => 'Álbum do aniversário',
            'gallery_title' => 'Momentos da festa',
            'timeline_eyebrow' => 'A trajetória',
            'timeline_title' => 'Capítulos de vida',
            'message' => 'Um lugar para registrar mensagens, fotos e a energia desse dia.',
            'people' => 'Nome do aniversariante',
            'timeline' => [
                ['date' => null, 'title' => 'O começo de tudo', 'body' => 'O dia que entrou para o calendário de todo mundo que ama essa pessoa.', 'icon' => 'cake'],
                ['date' => 'Ao longo do caminho', 'title' => 'Conquistas', 'body' => 'O que foi construído, aprendido e comemorado até aqui.', 'icon' => 'emoji_events'],
                ['date' => 'Hoje', 'title' => 'A festa', 'body' => 'Mensagens, fotos e o registro de mais um ano para contar histórias.', 'icon' => 'celebration'],
            ],
            'photos' => [
                'https://images.unsplash.com/photo-1530103862676-de8c9debad1d?auto=format&fit=crop&w=1200&q=80',
                'https://images.unsplash.com/photo-1464349095431-e9a21285b5f3?auto=format&fit=crop&w=1200&q=80',
                'https://images.unsplash.com/photo-1513151233558-d860c5398176?auto=format&fit=crop&w=1200&q=80',
                'https://images.unsplash.com/photo-1517457373958-b7bdd4587205?auto=format&fit=crop&w=1200&q=80',
            ],
        ],

        'retrospective' => [
            'eyebrow' => 'Retrospectiva',
            'section_title' => 'O ano em revisão',
            'counter_eyebrow' => 'O período',
            'gallery_eyebrow' => 'O ano em imagens',
            'gallery_title' => 'O que ficou registrado',
            'timeline_eyebrow' => 'Mês a mês',
            'timeline_title' => 'Capítulos do ano',
            'message' => 'Uma linha do tempo para revisitar o que mudou, o que ficou e o que ainda vale carregar.',
            'people' => 'Quem viveu isso',
            'timeline' => [
                ['date' => null, 'title' => 'Como o ano começou', 'body' => 'As expectativas, os planos e o ponto de partida.', 'icon' => 'flag'],
                ['date' => 'No meio do caminho', 'title' => 'O que mudou', 'body' => 'As viradas, os aprendizados e o que saiu diferente do combinado.', 'icon' => 'trending_up'],
                ['date' => 'Fechamento', 'title' => 'O que fica', 'body' => 'O saldo do período e o que vale levar para o próximo capítulo.', 'icon' => 'inventory_2'],
            ],
            'photos' => [
                'https://images.unsplash.com/photo-1500530855697-b586d89ba3ee?auto=format&fit=crop&w=1200&q=80',
                'https://images.unsplash.com/photo-1483354483454-4cd359948304?auto=format&fit=crop&w=1200&q=80',
                'https://images.unsplash.com/photo-1476514525535-07fb3b4ae5f1?auto=format&fit=crop&w=1200&q=80',
                'https://images.unsplash.com/photo-1511285560929-80b456fea0bc?auto=format&fit=crop&w=1200&q=80',
            ],
        ],

    ],

    'templates' => [
        'couple' => ['classico' => 'Clássico', 'editorial' => 'Editorial', 'polaroid' => 'Polaroid'],
        'friendship' => ['classico' => 'Clássico', 'mural' => 'Mural', 'fita' => 'Fita'],
        'birthday' => ['classico' => 'Clássico', 'confete' => 'Confete', 'convite' => 'Convite'],
        'retrospective' => ['classico' => 'Clássico', 'relatorio' => 'Relatório', 'capsula' => 'Cápsula'],
    ],

];
